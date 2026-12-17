<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentProof;
use App\Models\SellerOrder;
use App\Models\Store;
use App\Services\AuditLogService;
use App\Services\StockReservationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Models\StorePaymentMethod;

class PaymentController extends Controller
{
    /**
     * Customer: show all payments belonging to an order.
     */
    public function customerIndex()
    {
        $orders = Order::with([
            'sellerOrders.store',
            'sellerOrders.payment.proofs',
        ])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('payment.customer.index', compact('orders'));
    }

    /**
     * Customer: show payment details.
     */
    public function customerShow(string $reference)
    {
        $payment = Payment::with([
            'order',
            'sellerOrder.store',
            'sellerOrder.items',
            'proofs',
        ])
            ->where('payment_reference', $reference)
            ->whereHas('order', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->firstOrFail();

        return view('payment.customer.show', compact('payment'));
    }
    /**
     * Customer: display QRIS image for their own payment.
     */
    public function customerQrImage(int $paymentId)
    {
        $payment = Payment::whereKey($paymentId)
            ->whereHas('order', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->firstOrFail();

        $snapshot = $payment->payment_details_snapshot ?? [];

        abort_unless(
            ($snapshot['method_type'] ?? null) === 'qris',
            404
        );

        $qrImage = $snapshot['qr_image'] ?? null;

        // Gunakan QRIS snapshot jika file masih tersedia.
        if (!$qrImage || !Storage::disk('local')->exists($qrImage)) {

            // Jika file snapshot sudah tidak ada,
            // ambil QRIS terbaru milik toko tersebut.
            $storePaymentMethod = StorePaymentMethod::where(
                'store_id',
                $snapshot['store_id'] ?? null
            )
                ->whereNotNull('qr_image')
                ->latest('id')
                ->first();

            abort_unless($storePaymentMethod, 404);

            $qrImage = $storePaymentMethod->qr_image;
        }

        abort_unless(
            Storage::disk('local')->exists($qrImage),
            404
        );

        return response()->file(
            Storage::disk('local')->path($qrImage),
            [
                'Cache-Control' => 'private, no-store',
            ]
        );
    }
    /**
     * Customer: upload or re-upload payment proof.
     */
    public function uploadProof(
        Request $request,
        string $reference,
        AuditLogService $auditLog
    ) {
        $request->validate([
            'proof_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $payment = Payment::with('order')
            ->where('payment_reference', $reference)
            ->whereHas('order', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->firstOrFail();

        if ($payment->status === 'paid') {
            throw ValidationException::withMessages([
                'proof_image' => 'This payment has already been verified.',
            ]);
        }

        if (
            $payment->expires_at &&
            $payment->expires_at->isPast()
        ) {
            throw ValidationException::withMessages([
                'proof_image' => 'The payment period has expired.',
            ]);
        }

        if (!in_array($payment->status, ['pending', 'rejected'], true)) {
            throw ValidationException::withMessages([
                'proof_image' => 'This payment cannot receive another proof right now.',
            ]);
        }

        DB::transaction(function () use (
            $request,
            $payment,
            $auditLog
        ) {
            $payment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($payment->status, ['pending', 'rejected'], true)) {
                throw ValidationException::withMessages([
                    'proof_image' => 'This payment cannot receive another proof right now.',
                ]);
            }

            if ($payment->expires_at && $payment->expires_at->isPast()) {
                throw ValidationException::withMessages([
                    'proof_image' => 'The payment period has expired.',
                ]);
            }

            $path = $request->file('proof_image')
                ->store('payment-proofs', 'public');

            $proof = PaymentProof::create([
                'payment_id' => $payment->id,
                'image' => $path,
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            $oldStatus = $payment->status;

            $payment->update([
                'status' => 'waiting_verification',
                'proof_image' => $path,
                'failure_reason' => null,
                'verified_by' => null,
                'verified_at' => null,
                'paid_at' => null,
            ]);

            $auditLog->record(
                'payment.proof_uploaded',
                $payment,
                'Customer uploaded payment proof.',
                ['status' => $oldStatus],
                [
                    'status' => 'waiting_verification',
                    'proof_id' => $proof->id,
                ]
            );
        });

        return redirect()
            ->route('account')
            ->with('payment_success', 'Payment proof uploaded successfully.');
    }

    /**
     * Seller: list payments for their own store.
     */
    public function sellerIndex()
    {
        $store = Store::where('user_id', Auth::id())
            ->firstOrFail();

        $payments = Payment::with([
            'order.user',
            'sellerOrder.items',
            'proofs',
        ])
            ->whereHas('sellerOrder', function ($query) use ($store) {
                $query->where('store_id', $store->id);
            })
            ->latest()
            ->get();

        return view('seller.payments.index', compact(
            'store',
            'payments'
        ));
    }

    /**
     * Seller: view payment and proof.
     */
    public function sellerShow(int $paymentId)
    {
        $store = Store::where('user_id', Auth::id())
            ->firstOrFail();

        $payment = Payment::with([
            'order.user',
            'sellerOrder.store',
            'sellerOrder.items',
            'proofs',
        ])
            ->whereKey($paymentId)
            ->whereHas('sellerOrder', function ($query) use ($store) {
                $query->where('store_id', $store->id);
            })
            ->firstOrFail();

        return view('seller.payments.show', compact('payment'));
    }

    /**
     * Seller: approve payment proof.
     */
    public function approve(
        int $paymentId,
        AuditLogService $auditLog,
        StockReservationService $stockReservationService
    ) {
        $store = Store::where('user_id', Auth::id())
            ->firstOrFail();

        DB::transaction(function () use (
            $paymentId,
            $store,
            $auditLog,
            $stockReservationService
        ) {
            $payment = Payment::whereKey($paymentId)
                ->whereHas('sellerOrder', function ($query) use ($store) {
                    $query->where('store_id', $store->id);
                })
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status !== 'waiting_verification') {
                throw ValidationException::withMessages([
                    'payment' => 'This payment is not awaiting verification.',
                ]);
            }

            $proof = PaymentProof::where('payment_id', $payment->id)
                ->where('status', 'pending')
                ->latest('submitted_at')
                ->lockForUpdate()
                ->first();

            if (!$proof) {
                throw ValidationException::withMessages([
                    'payment' => 'No pending payment proof was found.',
                ]);
            }

            $oldStatus = $payment->status;

            $proof->update([
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            $payment->update([
                'status' => 'paid',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'paid_at' => now(),
                'failure_reason' => null,
            ]);

            $sellerOrder = SellerOrder::whereKey($payment->seller_order_id)
                ->lockForUpdate()
                ->firstOrFail();

            $order = Order::whereKey($payment->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            $auditLog->record(
                'payment.approved',
                $payment,
                'Seller approved customer payment proof.',
                ['status' => $oldStatus],
                [
                    'status' => 'paid',
                    'proof_id' => $proof->id,
                    'seller_order_id' => $sellerOrder->id,
                ]
            );

            /*
             * Consume reserved stock only after every store payment
             * belonging to this order has been approved.
             */
            $allPaymentsPaid = Payment::where('order_id', $order->id)
                ->where('status', '!=', 'paid')
                ->doesntExist();

            if ($allPaymentsPaid) {
                $stockReservationService->consumeOrder($order);

                SellerOrder::where('order_id', $order->id)
                    ->where('status', 'pending')
                    ->update(['status' => 'processing']);

                $order->update([
                    'payment_status' => 'paid',
                    'order_status' => 'processing',
                    'paid_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('seller.payments.index')
            ->with('success', 'Payment approved successfully.');
    }

    /**
     * Seller: reject payment proof.
     */
    public function reject(
        Request $request,
        int $paymentId,
        AuditLogService $auditLog
    ) {
        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        $store = Store::where('user_id', Auth::id())
            ->firstOrFail();

        DB::transaction(function () use (
            $paymentId,
            $store,
            $validated,
            $auditLog
        ) {
            $payment = Payment::whereKey($paymentId)
                ->whereHas('sellerOrder', function ($query) use ($store) {
                    $query->where('store_id', $store->id);
                })
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status !== 'waiting_verification') {
                throw ValidationException::withMessages([
                    'payment' => 'This payment is not awaiting verification.',
                ]);
            }

            $proof = PaymentProof::where('payment_id', $payment->id)
                ->where('status', 'pending')
                ->latest('submitted_at')
                ->lockForUpdate()
                ->first();

            if (!$proof) {
                throw ValidationException::withMessages([
                    'payment' => 'No pending payment proof was found.',
                ]);
            }

            $oldStatus = $payment->status;

            $proof->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            $payment->update([
                'status' => 'rejected',
                'failure_reason' => $validated['rejection_reason'],
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);

            $auditLog->record(
                'payment.rejected',
                $payment,
                'Seller rejected customer payment proof.',
                ['status' => $oldStatus],
                [
                    'status' => 'rejected',
                    'proof_id' => $proof->id,
                    'reason' => $validated['rejection_reason'],
                ]
            );
        });

        return redirect()
            ->route('seller.payments.show', $paymentId)
            ->with('success', 'Payment proof rejected. Customer can upload a new proof.');
    }
}
