<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\SellerOrder;
use App\Services\StockReservationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class MidtransController extends Controller
{
    public function notification(
        Request $request,
        StockReservationService $stockReservationService
    ) {
        $notification = $request->all();

        $orderId = $notification['order_id'] ?? null;
        $statusCode = $notification['status_code'] ?? null;
        $grossAmount = $notification['gross_amount'] ?? null;
        $signature = $notification['signature_key'] ?? null;

        if (!$orderId || !$statusCode || $grossAmount === null || !$signature) {
            return response()->json([
                'message' => 'Invalid notification data.',
            ], 400);
        }

        // Verify Midtrans signature.
        $serverSignature = hash(
            'sha512',
            $orderId .
                $statusCode .
                $grossAmount .
                config('services.midtrans.signature_key')
        );

        if (!hash_equals($serverSignature, $signature)) {
            Log::warning('Invalid Midtrans notification signature.', [
                'order_id' => $orderId,
            ]);

            return response()->json([
                'message' => 'Invalid signature.',
            ], 403);
        }

        $order = Order::where('order_number', $orderId)->first();

        if (!$order) {
            return response()->json([
                'message' => 'Order not found.',
            ], 404);
        }

        // Verify transaction amount.
        $expectedGrossAmount = (int) round((float) $order->total_amount);

        if (abs((float) $grossAmount - $expectedGrossAmount) > 0.01) {
            Log::warning('Midtrans amount mismatch.', [
                'order_id' => $orderId,
                'expected' => $order->total_amount,
                'received' => $grossAmount,
            ]);

            return response()->json([
                'message' => 'Transaction amount mismatch.',
            ], 400);
        }

        $transactionStatus = $notification['transaction_status'] ?? null;
        $fraudStatus = $notification['fraud_status'] ?? null;

        $isPaid = $transactionStatus === 'settlement'
            || (
                $transactionStatus === 'capture'
                && $fraudStatus === 'accept'
            );

        $paymentStatus = match ($transactionStatus) {
            'expire' => 'expired',
            'cancel', 'deny', 'failure' => 'failed',
            'refund', 'partial_refund' => 'refunded',
            default => 'pending',
        };

        try {
            DB::transaction(function () use (
                $order,
                $notification,
                $isPaid,
                $paymentStatus,
                $stockReservationService
            ) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $payments = Payment::where('order_id', $lockedOrder->id)
                    ->lockForUpdate()
                    ->get();

                if ($payments->isEmpty()) {
                    throw new \RuntimeException(
                        'No payment records found for this order.'
                    );
                }

                // Prevent duplicate payment processing.
                if ($lockedOrder->payment_status === 'paid') {
                    return;
                }

                if ($isPaid) {
                    // Consume reserved stock only after verified payment.
                    $stockReservationService->consumeOrder($lockedOrder);

                    foreach ($payments as $payment) {
                        $gatewayResponse = $payment->gateway_response ?? [];

                        $gatewayResponse['midtrans_notification'] = $notification;

                        $payment->update([
                            'status' => 'paid',
                            'transaction_id' => $notification['transaction_id'] ?? null,
                            'gateway_response' => $gatewayResponse,
                            'paid_at' => now(),
                            'verified_at' => now(),
                            'failure_reason' => null,
                        ]);
                    }

                    SellerOrder::where('order_id', $lockedOrder->id)
                        ->where('status', 'pending')
                        ->update([
                            'status' => 'processing',
                        ]);

                    $lockedOrder->update([
                        'payment_status' => 'paid',
                        'order_status' => 'processing',
                        'paid_at' => now(),
                    ]);

                    return;
                }

                // Save pending / failed / expired notification.
                foreach ($payments as $payment) {
                    $gatewayResponse = $payment->gateway_response ?? [];

                    $gatewayResponse['midtrans_notification'] = $notification;

                    $payment->update([
                        'status' => $paymentStatus,
                        'transaction_id' => $notification['transaction_id'] ?? null,
                        'gateway_response' => $gatewayResponse,
                    ]);
                }

                if (in_array($paymentStatus, ['expired', 'failed'], true)) {
                    $lockedOrder->update([
                        'payment_status' => $paymentStatus,
                    ]);
                }
            }, 3);
        } catch (\Throwable $e) {
            Log::error('Midtrans notification processing failed.', [
                'order_id' => $orderId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Notification processing failed.',
            ], 500);
        }

        return response()->json([
            'message' => 'Notification processed successfully.',
        ]);
    }

    public function syncStatus(
        string $orderNumber,
        StockReservationService $stockReservationService
    ) {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', request()->user()->getAuthIdentifier())
            ->firstOrFail();

        if ($order->payment_status === 'paid') {
            return back()->with('success', 'Pembayaran sudah terverifikasi.');
        }

        $serverKey = config('services.midtrans.server_key');

        if (!$serverKey) {
            return back()->with('error', 'Konfigurasi Midtrans belum tersedia.');
        }

        $baseUrl = config('services.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->timeout(20)
                ->get($baseUrl . '/v2/' . $order->order_number . '/status');

            if (!$response->successful()) {
                Log::warning('Midtrans status check failed.', [
                    'order_id' => $order->order_number,
                    'http_status' => $response->status(),
                    'response' => $response->json(),
                ]);

                return back()->with(
                    'error',
                    'Gagal mengambil status pembayaran dari Midtrans.'
                );
            }

            $data = $response->json();

            if (($data['order_id'] ?? null) !== $order->order_number) {
                return back()->with('error', 'Order ID dari Midtrans tidak cocok.');
            }

            $request = Request::create(
                '/midtrans/notification',
                'POST',
                $data
            );

            $result = $this->notification(
                $request,
                $stockReservationService
            );

            if ($result->getStatusCode() !== 200) {
                return back()->with(
                    'error',
                    'Status Midtrans diterima, tetapi gagal diproses DEWISH.'
                );
            }

            return back()->with(
                'success',
                'Status pembayaran berhasil diperiksa dan diperbarui.'
            );
        } catch (\Throwable $e) {
            Log::error('Midtrans status synchronization failed.', [
                'order_id' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Tidak dapat menghubungi Midtrans. Silakan coba lagi.'
            );
        }
    }
}
