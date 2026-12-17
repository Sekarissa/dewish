<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    public function index(Request $request)
    {
        $query = Voucher::with(['creator', 'store'])
            ->withCount('usages');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhereHas('store', fn ($store) =>
                        $store->where('name', 'like', "%{$search}%")
                    );
            });
        }

        if (in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('is_active', $request->status === 'active');
        }

        if (in_array($request->type, ['product', 'shipping'], true)) {
            $query->where('type', $request->type);
        }

        $vouchers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        return view('admin.vouchers.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        Voucher::create([
            ...$data,
            'created_by' => $request->user()->id,
            'creator_role' => 'admin',
            'store_id' => null,
            'usage_count' => 0,
        ]);

        return redirect()
            ->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil dibuat.');
    }

    public function edit(Voucher $voucher)
    {
        return view('admin.vouchers.edit', compact('voucher'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $data = $this->validatedData($request, $voucher);

        // Identitas pembuat dan cakupan voucher tidak boleh berubah.
        unset($data['created_by'], $data['creator_role'], $data['store_id']);

        $voucher->update($data);

        return redirect()
            ->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil diperbarui.');
    }

    public function destroy(Voucher $voucher)
    {
        if ($voucher->usages()->exists()) {
            return back()->with(
                'error',
                'Voucher sudah pernah digunakan. Nonaktifkan voucher ini agar riwayat pemakaian tetap aman.'
            );
        }

        $voucher->delete();

        return redirect()
            ->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Voucher $voucher = null): array
    {
        $type = $request->input('type');

        $discountTypes = match ($type) {
            'product' => ['percent', 'fixed'],
            'shipping' => ['free_shipping', 'shipping_percent', 'shipping_fixed'],
            default => [],
        };

        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('vouchers', 'code')->ignore($voucher?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['product', 'shipping'])],
            'discount_type' => ['required', Rule::in($discountTypes)],
            'discount_value' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($type, $request) {
                    if ($type === 'product' && $request->discount_type === 'percent' && $value > 100) {
                        $fail('Persentase diskon maksimal 100%.');
                    }

                    if ($type === 'shipping' && $request->discount_type === 'shipping_percent' && $value > 100) {
                        $fail('Persentase diskon ongkir maksimal 100%.');
                    }

                    if ($request->discount_type === 'free_shipping' && (float) $value !== 0.0) {
                        $fail('Free shipping tidak membutuhkan nilai diskon.');
                    }
                },
            ],
            'minimum_purchase' => ['nullable', 'numeric', 'min:0'],
            'maximum_discount' => ['nullable', 'numeric', 'min:0'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'per_user_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'code.unique' => 'Kode voucher sudah digunakan.',
            'ends_at.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal mulai.',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'minimum_purchase' => $request->input('minimum_purchase') ?: 0,
            'discount_value' => $request->discount_type === 'free_shipping'
                ? 0
                : $request->input('discount_value'),
        ];
    }
}
