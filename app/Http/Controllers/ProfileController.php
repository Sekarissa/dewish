<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        $orders = Order::with([
            'sellerOrders.store',
            'sellerOrders.items',
            'sellerOrders.payment.proofs',
        ])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $voucherClaims = \App\Models\VoucherClaim::with([
            'voucher.store',
            'voucher.usages' => function ($query) use ($user) {
                $query->where('user_id', $user->id);
            },
        ])
            ->where('user_id', $user->id)
            ->latest('claimed_at')
            ->get();

        return view('account.index', [
            'user' => $user,
            'orders' => $orders,
            'voucherClaims' => $voucherClaims,
        ]);
    }

    public function edit(Request $request)
    {
        return view('account.edit-profile', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($validated['avatar']);

        if ($request->hasFile('avatar')) {
            $newAvatar = $request->file('avatar')->store('avatars', 'public');

            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $validated['avatar'] = $newAvatar;
        }

        $user->update($validated);

        return redirect()
            ->route('account')
            ->with('success', 'Your profile has been updated successfully!');
    }
}
