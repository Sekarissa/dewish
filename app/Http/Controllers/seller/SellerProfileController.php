<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SellerProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        $profile = $user->sellerProfile()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => $user->name,
                'contact_email' => $user->email,
                'phone' => $user->phone,
            ]
        );

        $store = $user->store;

        $storeType = strtolower(
            str_replace([' ', '-'], '_', trim($store->store_type ?? ''))
        );

        $isOfficialStore = in_array(
            $storeType,
            ['official', 'official_store'],
            true
        );

        return view('seller.profile.edit', compact(
            'profile',
            'store',
            'isOfficialStore'
        ));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $profile = $user->sellerProfile()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => $user->name,
                'contact_email' => $user->email,
                'phone' => $user->phone,
            ]
        );

        $store = $user->store;

        $storeType = strtolower(
            str_replace([' ', '-'], '_', trim($store->store_type ?? ''))
        );

        $isOfficialStore = in_array(
            $storeType,
            ['official', 'official_store'],
            true
        );

        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'max:255',
            ],
            'contact_email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('seller_profiles', 'contact_email')
                    ->ignore($profile->id),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],
            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'banner' => $isOfficialStore
                ? [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ]
                : ['prohibited'],
        ]);

        // Upload avatar profil seller
        unset($validated['avatar']);

        if ($request->hasFile('avatar')) {
            $oldAvatar = $profile->avatar;

            $validated['avatar'] = $request->file('avatar')
                ->store('seller-avatars', 'public');

            if ($oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }
        }

        // Upload banner khusus Official Store
        if ($request->hasFile('banner') && $store && $isOfficialStore) {
            $oldBanner = $store->banner;

            $newBanner = $request->file('banner')
                ->store('store-banners', 'public');

            $store->update([
                'banner' => $newBanner,
            ]);

            if ($oldBanner) {
                Storage::disk('public')->delete($oldBanner);
            }
        }

        // Banner tidak disimpan ke seller_profiles
        unset($validated['banner']);

        // Update data profil seller
        $profile->update($validated);

        return redirect()
            ->route('seller.profile.edit')
            ->with('success', 'Seller profile updated successfully!');
    }
}