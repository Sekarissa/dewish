<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Store;
use App\Models\StorePaymentMethod;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StorePaymentMethodController extends Controller
{
    public function __construct(
        private AuditLogService $auditLog
    ) {}

    private function getStore(): ?Store
    {
        return Store::where(
            'user_id',
            request()->user()?->getAuthIdentifier()
        )->first();
    }

    private function ownedMethod(Store $store, StorePaymentMethod $paymentMethod): StorePaymentMethod
    {
        return $store->paymentMethods()
            ->whereKey($paymentMethod->id)
            ->firstOrFail();
    }

    public function index()
    {
        $store = $this->getStore();

        if (!$store) {
            return redirect()
                ->route('seller.dashboard')
                ->with('error', 'Toko belum tersedia.');
        }

        $paymentMethods = $store->paymentMethods()
            ->latest()
            ->get();

        return view('seller.payment-methods.index', compact(
            'store',
            'paymentMethods'
        ));
    }

    public function store(Request $request)
    {
        $store = $this->getStore();

        abort_if(!$store, 403);

        $validated = $request->validate([
            'method_type' => [
                'required',
                Rule::in(['bank_transfer', 'qris']),
            ],
            'label' => ['nullable', 'string', 'max:100'],
            'provider' => [
                Rule::requiredIf($request->method_type === 'bank_transfer'),
                'nullable',
                'string',
                'max:100',
            ],
            'account_name' => [
                Rule::requiredIf($request->method_type === 'bank_transfer'),
                'nullable',
                'string',
                'max:150',
            ],
            'account_number' => [
                Rule::requiredIf($request->method_type === 'bank_transfer'),
                'nullable',
                'string',
                'max:100',
            ],
            'qr_image' => [
                Rule::requiredIf($request->method_type === 'qris'),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $data = [
            'store_id' => $store->id,
            'method_type' => $validated['method_type'],
            'label' => $validated['label'] ?? null,
            'is_active' => true,
        ];

        if ($validated['method_type'] === 'bank_transfer') {
            $data['provider'] = $validated['provider'];
            $data['account_name'] = $validated['account_name'];
            $data['account_number'] = $validated['account_number'];
            $data['qr_image'] = null;
        } else {
            $data['provider'] = null;
            $data['account_name'] = null;
            $data['account_number'] = null;
            $data['qr_image'] = $request->file('qr_image')
                ->store('store-payment-methods', 'local');
        }

        $paymentMethod = $store->paymentMethods()->create($data);

        $this->auditLog->record(
            'payment.method_created',
            $paymentMethod,
            'Seller menambahkan metode pembayaran.',
            [],
            $paymentMethod->only([
                'method_type',
                'provider',
                'account_name',
                'account_number',
                'label',
                'is_active',
            ])
        );

        return redirect()
            ->route('seller.payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function update(Request $request, StorePaymentMethod $paymentMethod)
    {
        $store = $this->getStore();

        abort_if(!$store, 403);

        $paymentMethod = $this->ownedMethod($store, $paymentMethod);

        $validated = $request->validate([
            'method_type' => [
                'required',
                Rule::in(['bank_transfer', 'qris']),
            ],
            'label' => ['nullable', 'string', 'max:100'],
            'provider' => [
                Rule::requiredIf($request->method_type === 'bank_transfer'),
                'nullable',
                'string',
                'max:100',
            ],
            'account_name' => [
                Rule::requiredIf($request->method_type === 'bank_transfer'),
                'nullable',
                'string',
                'max:150',
            ],
            'account_number' => [
                Rule::requiredIf($request->method_type === 'bank_transfer'),
                'nullable',
                'string',
                'max:100',
            ],
            'qr_image' => [
                Rule::requiredIf(
                    $request->method_type === 'qris'
                        && !$paymentMethod->qr_image
                ),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $oldValues = $paymentMethod->only([
            'method_type',
            'provider',
            'account_name',
            'account_number',
            'qr_image',
            'label',
            'is_active',
        ]);

        $oldQrImage = $paymentMethod->qr_image;

        $data = [
            'method_type' => $validated['method_type'],
            'label' => $validated['label'] ?? null,
        ];

        if ($validated['method_type'] === 'bank_transfer') {
            $data['provider'] = $validated['provider'];
            $data['account_name'] = $validated['account_name'];
            $data['account_number'] = $validated['account_number'];
            $data['qr_image'] = null;
        } else {
            $data['provider'] = null;
            $data['account_name'] = null;
            $data['account_number'] = null;

            if ($request->hasFile('qr_image')) {
                $data['qr_image'] = $request->file('qr_image')
                    ->store('store-payment-methods', 'local');
            }
        }

        $paymentMethod->update($data);

        // Hapus file lama setelah data berhasil diperbarui.
        // Hapus file lama hanya jika tidak dipakai pesanan mana pun,
        // supaya QRIS di pesanan lama tetap bisa tampil.
        if (
            $oldQrImage
            && $oldQrImage !== $paymentMethod->qr_image
        ) {
            $this->deleteQrImageIfUnused($oldQrImage);
        }

        $this->auditLog->record(
            'payment.method_updated',
            $paymentMethod,
            'Seller memperbarui metode pembayaran.',
            $oldValues,
            $paymentMethod->only([
                'method_type',
                'provider',
                'account_name',
                'account_number',
                'qr_image',
                'label',
                'is_active',
            ])
        );

        return redirect()
            ->route('seller.payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function toggle(StorePaymentMethod $paymentMethod)
    {
        $store = $this->getStore();

        abort_if(!$store, 403);

        $paymentMethod = $this->ownedMethod($store, $paymentMethod);

        $oldStatus = $paymentMethod->is_active;

        $paymentMethod->update([
            'is_active' => !$oldStatus,
        ]);

        $this->auditLog->record(
            'payment.method_status_changed',
            $paymentMethod,
            'Seller mengubah status metode pembayaran.',
            ['is_active' => $oldStatus],
            ['is_active' => $paymentMethod->is_active]
        );

        return redirect()
            ->route('seller.payment-methods.index')
            ->with('success', 'Status metode pembayaran berhasil diubah.');
    }

    public function destroy(StorePaymentMethod $paymentMethod)
    {
        $store = $this->getStore();

        abort_if(!$store, 403);

        $paymentMethod = $this->ownedMethod($store, $paymentMethod);

        $oldValues = $paymentMethod->only([
            'method_type',
            'provider',
            'account_name',
            'account_number',
            'label',
            'is_active',
        ]);

        $qrImage = $paymentMethod->qr_image;

        $this->auditLog->record(
            'payment.method_deleted',
            $paymentMethod,
            'Seller menghapus metode pembayaran.',
            $oldValues,
            []
        );

        $paymentMethod->delete();

        if ($qrImage) {
            $this->deleteQrImageIfUnused($qrImage);
        }

        return redirect()
            ->route('seller.payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil dihapus.');
    }

    /**
     * QRIS lama masih direferensikan oleh snapshot pembayaran,
     * jadi file hanya dihapus kalau sudah tidak dipakai.
     */
    private function deleteQrImageIfUnused(string $path): void
    {
        $stillUsed = Payment::where('payment_details_snapshot->qr_image', $path)
            ->exists();

        if (!$stillUsed) {
            Storage::disk('local')->delete($path);
        }
    }

    public function showQrImage(StorePaymentMethod $paymentMethod)
    {
        $store = $this->getStore();

        abort_if(!$store, 403);

        $paymentMethod = $this->ownedMethod($store, $paymentMethod);

        abort_if(
            !$paymentMethod->qr_image
                || !Storage::disk('local')->exists($paymentMethod->qr_image),
            404
        );

        return response()->file(
            Storage::disk('local')->path($paymentMethod->qr_image)
        );
    }
}
