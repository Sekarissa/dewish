<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\SellerOrder;
use App\Services\StockReservationService;
use App\Services\VoucherService;
use App\Models\VoucherClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Display checkout page with selected cart items only.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $cart = Cart::firstOrCreate([
            'user_id' => $user->id,
        ]);

        $cart->load([
            'items.product.brand',
            'items.product.store',
            'items.variant',
        ]);

        /*
         * Only allow cart items explicitly selected from cart page.
         */
        $rawIds = explode(',', (string) $request->query('items', ''));

        $selectedIds = collect($rawIds)
            ->filter(fn($id) => ctype_digit($id) && (int) $id > 0)
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values();

        $selectedItems = $cart->items
            ->whereIn('id', $selectedIds)
            ->values();

        $cart->setRelation('items', $selectedItems);

        /*
         * Shipping addresses.
         */
        $addresses = Address::where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->orderByDesc('created_at')
            ->get();

        /*
         * Only retrieve vouchers claimed by this customer.
         */
        $claimedVouchers = VoucherClaim::with('voucher.store')
            ->where('user_id', $user->id)
            ->latest('claimed_at')
            ->get()
            ->pluck('voucher')
            ->filter(function ($voucher) {
                if (!$voucher || !$voucher->isAvailable()) {
                    return false;
                }

                if ($voucher->creator_role === 'admin') {
                    return $voucher->store_id === null;
                }

                return $voucher->creator_role === 'seller'
                    && $voucher->store
                    && $voucher->store->status === 'active';
            })
            ->values();

        $productVouchers = $claimedVouchers
            ->where('type', 'product')
            ->values();

        $shippingVouchers = $claimedVouchers
            ->where('type', 'shipping')
            ->values();

        /*
         * Group selected cart items by store for order summary.
         */
        $itemsByStore = $cart->items->groupBy(
            fn($item) => $item->product->store_id
        );

        return view('checkout.index', compact(
            'cart',
            'addresses',
            'productVouchers',
            'shippingVouchers',
            'itemsByStore'
        ));
    }


    /**
     * Process checkout and create Midtrans Snap transaction.
     */
    public function store(
        Request $request,
        VoucherService $voucherService,
        StockReservationService $stockReservationService
    ) {
        $validated = $request->validate([
            'cart_item_ids' => ['required', 'array', 'min:1'],
            'cart_item_ids.*' => ['required', 'integer', 'distinct'],

            'address_id' => ['required', 'integer'],

            'shipping' => ['required', 'in:regular,express'],

            'product_voucher' => ['nullable', 'string', 'max:100'],
            'shipping_voucher' => ['nullable', 'string', 'max:100'],

            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = Auth::user();

        /*
         * Configure Midtrans.
         */
        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production');
        \Midtrans\Config::$isSanitized = (bool) config('services.midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = (bool) config('services.midtrans.is_3ds');

        $order = DB::transaction(function () use (
            $validated,
            $user,
            $voucherService,
            $stockReservationService
        ) {
            /*
             * 1. Verify shipping address ownership.
             */
            $address = Address::where('user_id', $user->id)
                ->whereKey($validated['address_id'])
                ->first();

            if (!$address) {
                throw ValidationException::withMessages([
                    'address_id' => 'The selected shipping address is invalid.',
                ]);
            }

            /*
             * 2. Lock the user's cart and selected cart items.
             */
            $cart = Cart::where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                throw ValidationException::withMessages([
                    'cart_item_ids' => 'Your shopping bag is empty.',
                ]);
            }

            $cartItems = $cart->items()
                ->whereIn('id', $validated['cart_item_ids'])
                ->with([
                    'product.store',
                    'product.brand',
                    'variant',
                ])
                ->lockForUpdate()
                ->get();

            if (
                $cartItems->count() !==
                count($validated['cart_item_ids'])
            ) {
                throw ValidationException::withMessages([
                    'cart_item_ids' => 'Some selected products are no longer available in your cart.',
                ]);
            }

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart_item_ids' => 'Please select at least one product.',
                ]);
            }

            /*
             * 3. Validate products and calculate current prices.
             */
            $itemsForVoucher = [];
            $itemsByStore = [];
            $subtotal = 0;

            foreach ($cartItems as $cartItem) {
                $product = Product::whereKey($cartItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product || $product->status !== 'active') {
                    throw ValidationException::withMessages([
                        'cart_item_ids' => 'One or more products are no longer available.',
                    ]);
                }

                $store = $product->store;

                if (!$store || $store->status !== 'active') {
                    throw ValidationException::withMessages([
                        'cart_item_ids' => 'One or more stores are currently unavailable.',
                    ]);
                }

                $variant = null;

                if ($cartItem->product_variant_id) {
                    $variant = $product->variants()
                        ->whereKey($cartItem->product_variant_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$variant || !$variant->is_active) {
                        throw ValidationException::withMessages([
                            'cart_item_ids' => 'A selected product variant is no longer available.',
                        ]);
                    }

                    $price = (float) $variant->price;
                } else {
                    $price = (float) $product->price;
                }

                $quantity = (int) $cartItem->quantity;

                if ($quantity < 1) {
                    throw ValidationException::withMessages([
                        'cart_item_ids' => 'Invalid product quantity.',
                    ]);
                }

                $itemSubtotal = $price * $quantity;
                $storeId = (int) $store->id;

                $subtotal += $itemSubtotal;

                $itemData = [
                    'cart_item_id' => $cartItem->id,
                    'product' => $product,
                    'variant' => $variant,
                    'store_id' => $storeId,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $itemSubtotal,
                ];

                $itemsByStore[$storeId][] = $itemData;

                $itemsForVoucher[] = [
                    'store_id' => $storeId,
                    'subtotal' => $itemSubtotal,
                ];
            }

            /*
             * 4. Calculate shipping per store.
             */
            $shippingConfig = config(
                'dewish.shipping.' . $validated['shipping']
            );

            if (!$shippingConfig || !isset($shippingConfig['fee'])) {
                throw ValidationException::withMessages([
                    'shipping' => 'The selected shipping option is unavailable.',
                ]);
            }

            $shippingFee = (float) $shippingConfig['fee'];

            $shippingByStore = [];

            foreach (array_keys($itemsByStore) as $storeId) {
                $shippingByStore[$storeId] = $shippingFee;
            }

            /*
             * 5. Calculate vouchers.
             * At most one product voucher and one shipping voucher.
             */
            $voucherResult = $voucherService->calculate(
                $user,
                $itemsForVoucher,
                $shippingByStore,
                $validated['product_voucher'] ?? null,
                $validated['shipping_voucher'] ?? null,
                true
            );

            $productDiscount = (float) $voucherResult['product_discount'];
            $shippingDiscount = (float) $voucherResult['shipping_discount'];

            $totalDiscount = $productDiscount + $shippingDiscount;

            $shippingTotal = array_sum($shippingByStore);

            $totalAmount = max(
                0,
                $subtotal + $shippingTotal - $totalDiscount
            );

            /*
             * Midtrans does not accept a zero-value transaction.
             */
            if ($totalAmount < 1) {
                throw ValidationException::withMessages([
                    'payment' => 'The total payment must be greater than zero.',
                ]);
            }

            /*
             * 6. Allocate voucher discounts to each store.
             */
            $productBases = [];
            $shippingBases = [];

            foreach ($itemsByStore as $storeId => $storeItems) {
                $productBases[$storeId] = array_sum(
                    array_column($storeItems, 'subtotal')
                );

                $shippingBases[$storeId] = $shippingByStore[$storeId];
            }

            $productVoucher = $voucherResult['product_voucher'] ?? null;
            $shippingVoucher = $voucherResult['shipping_voucher'] ?? null;

            $productDiscountByStore = $this->allocateDiscount(
                $productDiscount,
                $productBases,
                $productVoucher?->store_id
            );

            $shippingDiscountByStore = $this->allocateDiscount(
                $shippingDiscount,
                $shippingBases,
                $shippingVoucher?->store_id
            );

            /*
             * 7. Create main order.
             */
            $order = Order::create([
                'user_id' => $user->id,
                'address_id' => $address->id,

                'order_number' => $this->generateOrderNumber(),

                'subtotal' => $subtotal,
                'shipping_cost' => $shippingTotal,
                'discount' => $totalDiscount,
                'total_amount' => $totalAmount,

                'payment_status' => 'pending',
                'order_status' => 'pending',

                'shipping_address' => $address->full_address
                    . ', ' . $address->district
                    . ', ' . $address->city
                    . ', ' . $address->province
                    . ' ' . $address->postal_code,

                'recipient_name' => $address->recipient_name,
                'recipient_phone' => $address->phone,
                'notes' => $validated['notes'] ?? null,
            ]);

            /*
             * 8. Create seller orders, order items, and payments.
             */
            foreach ($itemsByStore as $storeId => $storeItems) {
                $storeSubtotal = $productBases[$storeId];

                $storeShipping = $shippingByStore[$storeId];

                $storeProductDiscount =
                    $productDiscountByStore[$storeId] ?? 0;

                $storeShippingDiscount =
                    $shippingDiscountByStore[$storeId] ?? 0;

                $storeDiscount =
                    $storeProductDiscount + $storeShippingDiscount;

                $sellerTotal = max(
                    0,
                    $storeSubtotal + $storeShipping - $storeDiscount
                );

                $sellerOrder = SellerOrder::create([
                    'order_id' => $order->id,
                    'store_id' => $storeId,

                    'seller_order_number' => $this->generateSellerOrderNumber(),

                    'subtotal' => $storeSubtotal,
                    'shipping_cost' => $storeShipping,
                    'total_amount' => $sellerTotal,

                    'status' => 'pending',
                ]);

                foreach ($storeItems as $item) {
                    $product = $item['product'];
                    $variant = $item['variant'];

                    OrderItem::create([
                        'seller_order_id' => $sellerOrder->id,

                        'product_id' => $product->id,
                        'product_variant_id' => $variant?->id,

                        'product_name' => $product->name,
                        'variant_name' => $variant?->name,

                        'product_image' => $product->image,

                        'price' => $item['price'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                /*
                 * Create internal payment record for each seller order.
                 * All records belong to one Midtrans Snap transaction.
                 */
                Payment::create([
                    'order_id' => $order->id,
                    'seller_order_id' => $sellerOrder->id,

                    'payment_reference' => $this->generatePaymentReference(),

                    'payment_method' => 'midtrans',
                    'provider' => 'midtrans',

                    'payment_details_snapshot' => null,

                    'amount' => $sellerTotal,
                    'status' => 'pending',

                    'expires_at' => now()->addHours(
                        (int) config('dewish.payment_expiration_hours', 24)
                    ),
                ]);
            }

            /*
             * 9. Record voucher usage.
             */
            if ($productVoucher) {
                $voucherService->recordUsage(
                    $productVoucher,
                    $user,
                    $order,
                    $productDiscount
                );
            }

            if ($shippingVoucher) {
                $voucherService->recordUsage(
                    $shippingVoucher,
                    $user,
                    $order,
                    $shippingDiscount
                );
            }

            /*
             * 10. Reserve stock for 24 hours.
             */
            $stockReservationService->reserveOrder(
                $order,
                (int) config('dewish.reservation_hours', 24)
            );

            /*
             * 11. Create one Midtrans Snap transaction for the parent order.
             */
            $order->load('user');

            $params = [
                'transaction_details' => [
                    'order_id' => $order->order_number,
                    'gross_amount' => (int) round($order->total_amount),
                ],

                'customer_details' => [
                    'first_name' => $order->recipient_name,
                    'email' => $order->user->email,
                    'phone' => $order->recipient_phone,
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);

            /*
             * Save the same Snap token to all internal payment records.
             */
            $payments = Payment::where('order_id', $order->id)->get();

            foreach ($payments as $payment) {
                $gatewayResponse = $payment->gateway_response ?? [];
                $gatewayResponse['snap_token'] = $snapToken;

                $payment->update([
                    'gateway_response' => $gatewayResponse,
                ]);
            }

            /*
             * 12. Remove only purchased items from cart.
             */
            $cart->items()
                ->whereIn('id', $validated['cart_item_ids'])
                ->delete();

            return $order;
        }, 3);

        /*
         * Show Midtrans payment page.
         */
        $payment = Payment::where('order_id', $order->id)
            ->firstOrFail();

        $gatewayResponse = $payment->gateway_response ?? [];
        $snapToken = $gatewayResponse['snap_token'] ?? null;

        if (!$snapToken) {
            throw ValidationException::withMessages([
                'payment' => 'Unable to create the payment session. Please try again.',
            ]);
        }

        return view('checkout.payment', compact(
            'order',
            'snapToken'
        ));
    }


    /**
     * Resume an existing Midtrans Snap transaction.
     */
    public function resumePayment(string $orderNumber)
    {
        $order = Order::with([
            'sellerOrders.payment',
        ])
            ->where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        /*
         * Do not allow payment to be opened again if already paid.
         */
        if ($order->payment_status === 'paid') {
            return redirect()
                ->route('checkout.success', $order->order_number)
                ->with('success', 'Your payment has already been completed.');
        }

        /*
         * Only pending parent orders can resume payment.
         */
        if ($order->payment_status !== 'pending') {
            return back()->with(
                'error',
                'This order is no longer available for payment.'
            );
        }

        /*
         * Find an existing pending payment record.
         * All seller payment records share the same Snap transaction.
         */
        $payment = Payment::where('order_id', $order->id)
            ->where('status', 'pending')
            ->orderBy('id')
            ->first();

        if (!$payment) {
            return back()->with(
                'error',
                'No pending payment transaction was found.'
            );
        }

        /*
         * Check the 24-hour payment deadline.
         */
        if ($payment->expires_at && $payment->expires_at->isPast()) {
            return back()->with(
                'error',
                'Your payment period has expired.'
            );
        }

        /*
         * Reuse the existing Snap token.
         * Do not create another Midtrans transaction.
         */
        $gatewayResponse = $payment->gateway_response ?? [];
        $snapToken = $gatewayResponse['snap_token'] ?? null;

        if (!$snapToken) {
            return back()->with(
                'error',
                'The payment session could not be found. Please contact support.'
            );
        }

        return view('checkout.payment', compact(
            'order',
            'snapToken'
        ));
    }


    /**
     * Display order success page.
     */
    public function success(string $orderNumber)
    {
        $order = Order::with([
            'sellerOrders.store',
            'sellerOrders.items',
            'sellerOrders.payment',
        ])
            ->where('user_id', Auth::id())
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('checkout.success', compact('order'));
    }


    /**
     * Allocate a discount proportionally across eligible stores.
     */
    private function allocateDiscount(
        float $discount,
        array $bases,
        ?int $eligibleStoreId = null
    ): array {
        $allocations = [];

        foreach ($bases as $storeId => $base) {
            $allocations[$storeId] = 0;
        }

        $eligibleBases = [];

        foreach ($bases as $storeId => $base) {
            if (
                $eligibleStoreId !== null &&
                (int) $storeId !== (int) $eligibleStoreId
            ) {
                continue;
            }

            if ($base > 0) {
                $eligibleBases[$storeId] = (float) $base;
            }
        }

        $eligibleTotal = array_sum($eligibleBases);

        if ($discount <= 0 || $eligibleTotal <= 0) {
            return $allocations;
        }

        $remaining = min($discount, $eligibleTotal);
        $lastStoreId = array_key_last($eligibleBases);

        foreach ($eligibleBases as $storeId => $base) {
            if ($storeId === $lastStoreId) {
                $amount = $remaining;
            } else {
                $amount = round(
                    $discount * ($base / $eligibleTotal),
                    2
                );

                $amount = min($amount, $base, $remaining);
            }

            $allocations[$storeId] = round($amount, 2);
            $remaining = round($remaining - $amount, 2);
        }

        return $allocations;
    }


    /**
     * Generate unique order number.
     */
    private function generateOrderNumber(): string
    {
        do {
            $number = 'DW-' . now()->format('Ymd') . '-' .
                strtoupper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }


    /**
     * Generate unique seller order number.
     */
    private function generateSellerOrderNumber(): string
    {
        do {
            $number = 'DWS-' . now()->format('Ymd') . '-' .
                strtoupper(Str::random(6));
        } while (SellerOrder::where('seller_order_number', $number)->exists());

        return $number;
    }


    /**
     * Generate unique payment reference.
     */
    private function generatePaymentReference(): string
    {
        do {
            $reference = 'DWP-' . strtoupper(Str::random(12));
        } while (Payment::where('payment_reference', $reference)->exists());

        return $reference;
    }
}
