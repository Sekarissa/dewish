<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Store;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherUsage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\VoucherClaim;

class VoucherService
{
    /**
     * Memvalidasi dan menghitung voucher.
     *
     * $items:
     * [
     *   ['store_id' => 1, 'subtotal' => 100000],
     *   ['store_id' => 2, 'subtotal' => 50000],
     * ]
     *
     * $shippingByStore:
     * [
     *   1 => 15000,
     *   2 => 15000,
     * ]
     */
    public function calculate(
        User $user,
        array $items,
        array $shippingByStore,
        ?string $productCode = null,
        ?string $shippingCode = null,
        bool $lock = false
    ): array {
        $productVoucher = $this->findVoucher(
            $productCode,
            'product',
            $user,
            $lock
        );

        $shippingVoucher = $this->findVoucher(
            $shippingCode,
            'shipping',
            $user,
            $lock
        );

        $productDiscount = 0;
        $shippingDiscount = 0;

        if ($productVoucher) {
            $eligibleSubtotal = $this->eligibleSubtotal(
                $productVoucher,
                $items
            );

            $this->validateMinimumPurchase(
                $productVoucher,
                $eligibleSubtotal
            );

            $productDiscount = $this->calculateDiscount(
                $productVoucher,
                $eligibleSubtotal
            );
        }

        if ($shippingVoucher) {
            $eligibleSubtotal = $this->eligibleSubtotal(
                $shippingVoucher,
                $items
            );

            $eligibleShipping = $this->eligibleShipping(
                $shippingVoucher,
                $shippingByStore
            );

            $this->validateMinimumPurchase(
                $shippingVoucher,
                $eligibleSubtotal
            );

            $shippingDiscount = $this->calculateDiscount(
                $shippingVoucher,
                $eligibleShipping
            );
        }

        $subtotal = collect($items)->sum('subtotal');
        $shippingTotal = collect($shippingByStore)->sum();

        return [
            'product_voucher' => $productVoucher,
            'shipping_voucher' => $shippingVoucher,
            'subtotal' => round($subtotal, 2),
            'shipping_total' => round($shippingTotal, 2),
            'product_discount' => round($productDiscount, 2),
            'shipping_discount' => round($shippingDiscount, 2),
            'total_discount' => round(
                $productDiscount + $shippingDiscount,
                2
            ),
            'total' => max(
                0,
                round(
                    $subtotal
                        + $shippingTotal
                        - $productDiscount
                        - $shippingDiscount,
                    2
                )
            ),
        ];
    }

    /**
     * Cari voucher dan validasi kategori, status,
     * periode, kuota, pemilik, serta batas pemakaian.
     */
    private function findVoucher(
        ?string $code,
        string $expectedType,
        User $user,
        bool $lock
    ): ?Voucher {
        if (!$code) {
            return null;
        }

        $query = Voucher::query()
            ->whereRaw('UPPER(code) = ?', [strtoupper(trim($code))]);

        if ($lock) {
            $query->lockForUpdate();
        }

        $voucher = $query->first();

        if (!$voucher) {
            $this->fail('voucher', 'Kode voucher tidak ditemukan.');
        }

        if ($voucher->type !== $expectedType) {
            $this->fail(
                'voucher',
                $expectedType === 'product'
                    ? 'Kode tersebut bukan voucher produk.'
                    : 'Kode tersebut bukan voucher ongkir.'
            );
        }

        if (!$voucher->isAvailable()) {
            $this->fail(
                'voucher',
                'Voucher tidak aktif, belum berlaku, sudah kedaluwarsa, atau kuotanya habis.'
            );
        }

        $this->validateOwnership($voucher, $user);

        // Voucher wajib sudah diklaim oleh customer sebelum digunakan.
        $hasClaimed = VoucherClaim::query()
            ->where('voucher_id', $voucher->id)
            ->where('user_id', $user->id)
            ->exists();

        if (!$hasClaimed) {
            $this->fail(
                'voucher',
                'Klaim voucher ini terlebih dahulu melalui halaman Deals.'
            );
        }

        if ($voucher->per_user_limit !== null) {
            $used = VoucherUsage::query()
                ->where('voucher_id', $voucher->id)
                ->where('user_id', $user->id)
                ->count();

            if ($used >= $voucher->per_user_limit) {
                $this->fail(
                    'voucher',
                    'Batas penggunaan voucher untuk akun lo sudah tercapai.'
                );
            }
        }

        return $voucher;
    }

    /**
     * Admin boleh membuat voucher global.
     * Voucher seller hanya berlaku untuk tokonya sendiri.
     */
    private function validateOwnership(
        Voucher $voucher,
        User $user
    ): void {
        if ($voucher->creator_role === 'admin') {
            if ($voucher->store_id !== null) {
                $this->fail(
                    'voucher',
                    'Voucher admin memiliki pengaturan toko yang tidak valid.'
                );
            }

            return;
        }

        if ($voucher->creator_role === 'seller') {
            if (!$voucher->store_id) {
                $this->fail(
                    'voucher',
                    'Voucher seller tidak memiliki toko.'
                );
            }

            $store = Store::query()
                ->whereKey($voucher->store_id)
                ->where('user_id', $voucher->created_by)
                ->first();

            if (!$store) {
                $this->fail(
                    'voucher',
                    'Pemilik voucher atau toko tidak valid.'
                );
            }

            return;
        }

        $this->fail('voucher', 'Pembuat voucher tidak valid.');
    }

    /**
     * Hitung subtotal produk yang memenuhi cakupan voucher.
     */
    private function eligibleSubtotal(
        Voucher $voucher,
        array $items
    ): float {
        return round(
            collect($items)
                ->filter(function ($item) use ($voucher) {
                    return $voucher->store_id === null
                        || (int) $item['store_id'] === (int) $voucher->store_id;
                })
                ->sum('subtotal'),
            2
        );
    }

    /**
     * Hitung ongkir toko yang memenuhi cakupan voucher.
     */
    private function eligibleShipping(
        Voucher $voucher,
        array $shippingByStore
    ): float {
        return round(
            collect($shippingByStore)
                ->filter(function ($amount, $storeId) use ($voucher) {
                    return $voucher->store_id === null
                        || (int) $storeId === (int) $voucher->store_id;
                })
                ->sum(),
            2
        );
    }

    private function validateMinimumPurchase(
        Voucher $voucher,
        float $eligibleSubtotal
    ): void {
        if ($eligibleSubtotal < (float) $voucher->minimum_purchase) {
            $this->fail(
                'voucher',
                'Minimum belanja voucher ini adalah Rp'
                    . number_format(
                        (float) $voucher->minimum_purchase,
                        0,
                        ',',
                        '.'
                    )
                    . '.'
            );
        }
    }

    /**
     * Hitung potongan berdasarkan jenis voucher.
     */
    private function calculateDiscount(
        Voucher $voucher,
        float $eligibleAmount
    ): float {
        $value = (float) $voucher->discount_value;

        switch ($voucher->discount_type) {
            case 'percent':
            case 'shipping_percent':
                $discount = $eligibleAmount * ($value / 100);
                break;

            case 'fixed':
            case 'shipping_fixed':
                $discount = $value;
                break;

            case 'free_shipping':
                $discount = $eligibleAmount;
                break;

            default:
                $this->fail(
                    'voucher',
                    'Jenis diskon voucher belum didukung.'
                );
        }

        if ($voucher->maximum_discount !== null) {
            $discount = min(
                $discount,
                (float) $voucher->maximum_discount
            );
        }

        return round(
            min($discount, $eligibleAmount),
            2
        );
    }

    /**
     * Catat penggunaan voucher setelah order berhasil dibuat.
     * Panggil di dalam DB::transaction().
     */
    public function recordUsage(
        Voucher $voucher,
        User $user,
        Order $order,
        float $discountAmount
    ): VoucherUsage {
        $lockedVoucher = Voucher::query()
            ->whereKey($voucher->id)
            ->lockForUpdate()
            ->firstOrFail();

        if (!$lockedVoucher->isAvailable()) {
            $this->fail(
                'voucher',
                'Kuota voucher sudah habis.'
            );
        }

        if ($lockedVoucher->per_user_limit !== null) {
            $used = VoucherUsage::query()
                ->where('voucher_id', $lockedVoucher->id)
                ->where('user_id', $user->id)
                ->count();

            if ($used >= $lockedVoucher->per_user_limit) {
                $this->fail(
                    'voucher',
                    'Batas penggunaan voucher sudah tercapai.'
                );
            }
        }

        $usage = VoucherUsage::create([
            'voucher_id' => $lockedVoucher->id,
            'user_id' => $user->id,
            'order_id' => $order->id,
            'discount_amount' => round($discountAmount, 2),
            'redeemed_at' => now(),
        ]);

        $lockedVoucher->increment('usage_count');

        return $usage;
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([
            $field => $message,
        ]);
    }
}
