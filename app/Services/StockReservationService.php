<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SellerOrder;
use App\Models\StockReservation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockReservationService
{
    /**
     * Reservasi stok untuk semua item dalam parent order.
     * Default masa reservasi: 24 jam.
     *
     * Harus dipanggil saat order sedang dibuat.
     */
    public function reserveOrder(
        Order $order,
        int $hours = 24
    ): Collection {
        return DB::transaction(function () use ($order, $hours) {
            $sellerOrderIds = SellerOrder::query()
                ->where('order_id', $order->id)
                ->pluck('id');

            $items = OrderItem::query()
                ->whereIn('seller_order_id', $sellerOrderIds)
                ->orderBy('id')
                ->get();

            if ($items->isEmpty()) {
                $this->fail('Keranjang pesanan tidak memiliki item.');
            }

            $reservations = collect();

            foreach ($items as $item) {
                $reservations->push(
                    $this->reserveItem($item, $hours)
                );
            }

            return $reservations;
        }, 3);
    }

    /**
     * Reservasi satu item dengan penguncian baris produk.
     */
    private function reserveItem(
        OrderItem $item,
        int $hours
    ): StockReservation {
        if ($item->quantity < 1) {
            $this->fail('Jumlah produk tidak valid.');
        }

        // Kunci produk utama agar semua transaksi produk ini antre.
        $product = Product::query()
            ->whereKey($item->product_id)
            ->lockForUpdate()
            ->first();

        if (!$product) {
            $this->fail(
                "Produk {$item->product_name} tidak ditemukan."
            );
        }

        if ($item->product_variant_id) {
            $variant = ProductVariant::query()
                ->whereKey($item->product_variant_id)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            if (!$variant || !$variant->is_active) {
                $this->fail(
                    "Varian {$item->variant_name} tidak tersedia."
                );
            }

            $stock = (int) $variant->stock;

            $reserved = StockReservation::query()
                ->where('product_variant_id', $variant->id)
                ->where('status', 'reserved')
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                })
                ->sum('quantity');
        } else {
            $stock = (int) $product->stock;

            $reserved = StockReservation::query()
                ->where('product_id', $product->id)
                ->whereNull('product_variant_id')
                ->where('status', 'reserved')
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                })
                ->sum('quantity');
        }

        $available = $stock - (int) $reserved;

        if ($available < $item->quantity) {
            $this->fail(
                "Stok {$item->product_name} tidak mencukupi. "
                . "Tersedia: {$available}."
            );
        }

        return StockReservation::create([
            'order_item_id' => $item->id,
            'product_id' => $product->id,
            'product_variant_id' => $item->product_variant_id,
            'quantity' => $item->quantity,
            'status' => 'reserved',
            'expires_at' => now()->addHours($hours),
        ]);
    }

    /**
     * Konsumsi reservasi saat pembayaran berhasil diverifikasi.
     * Stok fisik baru dikurangi di tahap ini.
     */
    public function consumeOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $sellerOrderIds = SellerOrder::query()
                ->where('order_id', $order->id)
                ->pluck('id');

            $itemIds = OrderItem::query()
                ->whereIn('seller_order_id', $sellerOrderIds)
                ->pluck('id');

            $reservations = StockReservation::query()
                ->whereIn('order_item_id', $itemIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($reservations->count() !== $itemIds->count()) {
                $this->fail(
                    'Reservasi stok pesanan tidak lengkap.'
                );
            }

            foreach ($reservations as $reservation) {
                if ($reservation->status === 'consumed') {
                    continue;
                }

                if (
                    $reservation->status !== 'reserved'
                    || (
                        $reservation->expires_at
                        && $reservation->expires_at->isPast()
                    )
                ) {
                    $this->fail(
                        'Reservasi stok sudah tidak berlaku. '
                        . 'Pesanan perlu diperiksa.'
                    );
                }

                // Kunci produk sebelum mengubah stok.
                $product = Product::query()
                    ->whereKey($reservation->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    $this->fail(
                        'Produk pesanan tidak ditemukan.'
                    );
                }

                if ($reservation->product_variant_id) {
                    $variant = ProductVariant::query()
                        ->whereKey($reservation->product_variant_id)
                        ->where('product_id', $product->id)
                        ->lockForUpdate()
                        ->first();

                    if (!$variant || $variant->stock < $reservation->quantity) {
                        $this->fail(
                            'Stok varian tidak mencukupi saat pembayaran.'
                        );
                    }

                    $variant->decrement(
                        'stock',
                        $reservation->quantity
                    );
                } else {
                    if ($product->stock < $reservation->quantity) {
                        $this->fail(
                            'Stok produk tidak mencukupi saat pembayaran.'
                        );
                    }

                    $product->decrement(
                        'stock',
                        $reservation->quantity
                    );
                }

                $product->increment(
                    'sold_count',
                    $reservation->quantity
                );

                $reservation->update([
                    'status' => 'consumed',
                    'consumed_at' => now(),
                ]);
            }
        }, 3);
    }

    /**
     * Lepas reservasi saat order dibatalkan.
     * Riwayat reservasi tetap disimpan.
     */
    public function releaseOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $sellerOrderIds = SellerOrder::query()
                ->where('order_id', $order->id)
                ->pluck('id');

            $itemIds = OrderItem::query()
                ->whereIn('seller_order_id', $sellerOrderIds)
                ->pluck('id');

            StockReservation::query()
                ->whereIn('order_item_id', $itemIds)
                ->where('status', 'reserved')
                ->lockForUpdate()
                ->get()
                ->each(function ($reservation) {
                    $reservation->update([
                        'status' => 'released',
                        'released_at' => now(),
                    ]);
                });
        }, 3);
    }

    /**
     * Melepas reservasi yang sudah kedaluwarsa.
     * Dapat dipanggil oleh scheduled command.
     */
    public function releaseExpiredReservations(): int
    {
        return DB::transaction(function () {
            $reservations = StockReservation::query()
                ->where('status', 'reserved')
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now())
                ->orderBy('id')
                ->lockForUpdate()
                ->limit(500)
                ->get();

            foreach ($reservations as $reservation) {
                $reservation->update([
                    'status' => 'released',
                    'released_at' => now(),
                ]);
            }

            return $reservations->count();
        }, 3);
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages([
            'stock' => $message,
        ]);
    }
}
