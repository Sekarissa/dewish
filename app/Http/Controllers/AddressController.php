<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $addresses = Address::where('user_id', Auth::id())
            ->orderByDesc('is_default')
            ->orderByDesc('created_at')
            ->get();

        // JavaScript meminta JSON.
        if ($request->expectsJson()) {
            return response()->json([
                'addresses' => $addresses->map(
                    fn($address) => $this->formatAddress($address)
                )->values(),
            ]);
        }

        // Browser biasa membuka halaman Blade.
        return view('account.addresses.index', compact('addresses'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateAddress($request);

        $address = DB::transaction(function () use ($validated) {
            $userId = Auth::id();

            $isFirst = !Address::where('user_id', $userId)->exists();
            $makeDefault = $isFirst || ($validated['is_default'] ?? false);

            if ($makeDefault) {
                Address::where('user_id', $userId)
                    ->update(['is_default' => false]);
            }

            return Address::create([
                'user_id' => $userId,
                'label' => $validated['label'],
                'recipient_name' => $validated['recipient'],
                'phone' => $validated['phone'],
                'province' => $validated['province'],
                'city' => $validated['city'],
                'district' => $validated['district'],
                'postal_code' => $validated['postal'],
                'full_address' => $validated['detail'],
                'notes' => $validated['notes'] ?? null,
                'is_default' => $makeDefault,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'New address saved successfully.',
                'address' => $this->formatAddress($address),
            ], 201);
        }

        return redirect()
            ->route('account.addresses.index')
            ->with('success', 'New address saved successfully.');
    }

    public function update(Request $request, int $id)
    {
        $validated = $this->validateAddress($request);

        $address = DB::transaction(function () use ($validated, $id) {
            $address = Address::where('user_id', Auth::id())
                ->lockForUpdate()
                ->findOrFail($id);

            $makeDefault = $address->is_default
                || ($validated['is_default'] ?? false);

            if ($makeDefault) {
                Address::where('user_id', Auth::id())
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }

            $address->update([
                'label' => $validated['label'],
                'recipient_name' => $validated['recipient'],
                'phone' => $validated['phone'],
                'province' => $validated['province'],
                'city' => $validated['city'],
                'district' => $validated['district'],
                'postal_code' => $validated['postal'],
                'full_address' => $validated['detail'],
                'notes' => $validated['notes'] ?? null,
                'is_default' => $makeDefault,
            ]);

            return $address->fresh();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Address updated successfully.',
                'address' => $this->formatAddress($address),
            ]);
        }

        return redirect()
            ->route('account.addresses.index')
            ->with('success', 'Address updated successfully.');
    }

    public function destroy(Request $request, int $id)
    {
        DB::transaction(function () use ($id) {
            $address = Address::where('user_id', Auth::id())
                ->lockForUpdate()
                ->findOrFail($id);

            $wasDefault = $address->is_default;

            $address->delete();

            if ($wasDefault) {
                $nextAddress = Address::where('user_id', Auth::id())
                    ->latest()
                    ->first();

                if ($nextAddress) {
                    $nextAddress->update(['is_default' => true]);
                }
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Address deleted successfully.',
            ]);
        }

        return redirect()
            ->route('account.addresses.index')
            ->with('success', 'Address deleted successfully.');
    }

    private function validateAddress(Request $request): array
    {
        return $request->validate([
            'label' => 'required|string|max:100',
            'recipient' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'postal' => 'required|string|max:20',
            'detail' => 'required|string|max:1000',
            'notes' => 'nullable|string|max:500',
            'is_default' => 'sometimes|boolean',
        ]);
    }

    private function formatAddress(Address $address): array
    {
        return [
            // String agar cocok dengan ID dari localStorage.
            'id' => (string) $address->id,
            'label' => $address->label,
            'recipient' => $address->recipient_name,
            'phone' => $address->phone,
            'province' => $address->province,
            'city' => $address->city,
            'district' => $address->district,
            'postal' => $address->postal_code,
            'detail' => $address->full_address,
            'notes' => $address->notes,
            'isDefault' => (bool) $address->is_default,
        ];
    }
}
