<?php

namespace App\Http\Controllers;

use App\Models\SellerApplication;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerApplicationController extends Controller
{
    /**
     * Menampilkan halaman pengajuan seller baru.
     */
    public function create()
    {
        $user = Auth::user();

        if (Store::where('user_id', $user->id)->exists()) {
            return redirect()
                ->route('home')
                ->with('info', 'Akun lo sudah memiliki toko DEWISH.');
        }

        $application = SellerApplication::where('user_id', $user->id)
            ->where('application_type', 'seller_registration')
            ->latest()
            ->first();

        return view('seller.apply', compact('application'));
    }

    /**
     * Menyimpan pengajuan seller baru.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if (Store::where('user_id', $user->id)->exists()) {
            return redirect()
                ->route('home')
                ->with('error', 'Akun lo sudah memiliki toko DEWISH.');
        }

        $existingApplication = SellerApplication::where('user_id', $user->id)
            ->where('application_type', 'seller_registration')
            ->latest()
            ->first();

        if (
            $existingApplication &&
            in_array($existingApplication->status, ['pending', 'approved'])
        ) {
            return back()->with('error', 'Pengajuan lo sedang diproses atau sudah disetujui.');
        }

        $rules = [
            'store_type' => ['required', 'in:reseller,official'],
            'store_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];

        if ($request->input('store_type') === 'official') {
            $rules = array_merge($rules, $this->officialStoreRules());
        }

        $validated = $request->validate($rules);

        $data = [
            'user_id' => $user->id,
            'application_type' => 'seller_registration',
            'store_type' => $validated['store_type'],
            'store_name' => $validated['store_name'],
            'description' => $validated['description'] ?? null,
            'status' => 'pending',
            'reviewed_by' => null,
            'reviewed_at' => null,
            'rejection_reason' => null,
        ];

        if ($validated['store_type'] === 'official') {
            $data = array_merge($data, $this->officialStoreData($request, $user->id));
        } else {
            $data = array_merge($data, $this->emptyOfficialStoreData());
        }

        if ($existingApplication && $existingApplication->status === 'rejected') {
            $existingApplication->update($data);
        } else {
            SellerApplication::create($data);
        }

        return redirect()
            ->route('seller.apply')
            ->with('success', 'Pengajuan seller berhasil dikirim. Tunggu proses verifikasi dari DEWISH.');
    }

    /**
     * Menampilkan halaman upgrade Reseller menjadi Official Store.
     */
    public function createUpgrade()
    {
        $user = Auth::user();

        $store = Store::where('user_id', $user->id)->first();

        if (!$store) {
            return redirect()
                ->route('seller.apply')
                ->with('info', 'Lo perlu memiliki toko terlebih dahulu.');
        }

        if ($store->store_type === 'official') {
            return redirect()
                ->route('seller.dashboard')
                ->with('info', 'Toko lo sudah berstatus Official Store.');
        }

        $application = SellerApplication::where('user_id', $user->id)
            ->where('application_type', 'official_upgrade')
            ->latest()
            ->first();

        return view('seller.official-upgrade', compact('store', 'application'));
    }

    /**
     * Menyimpan pengajuan upgrade Official Store.
     */
    public function storeUpgrade(Request $request)
    {
        $user = Auth::user();

        $store = Store::where('user_id', $user->id)->first();

        if (!$store) {
            return redirect()
                ->route('seller.apply')
                ->with('error', 'Toko tidak ditemukan.');
        }

        if ($store->store_type === 'official') {
            return redirect()
                ->route('seller.dashboard')
                ->with('info', 'Toko lo sudah berstatus Official Store.');
        }

        $existingApplication = SellerApplication::where('user_id', $user->id)
            ->where('application_type', 'official_upgrade')
            ->latest()
            ->first();

        if (
            $existingApplication &&
            in_array($existingApplication->status, ['pending', 'approved'])
        ) {
            return back()->with('error', 'Pengajuan upgrade lo sedang diproses atau sudah disetujui.');
        }

        $validated = $request->validate($this->officialStoreRules());

        $data = [
            'user_id' => $user->id,
            'application_type' => 'official_upgrade',
            'store_type' => 'official',
            'store_name' => $store->name,
            'description' => $store->description,
            'status' => 'pending',
            'reviewed_by' => null,
            'reviewed_at' => null,
            'rejection_reason' => null,
        ];

        $data = array_merge(
            $data,
            $this->officialStoreData($request, $user->id)
        );

        if ($existingApplication && $existingApplication->status === 'rejected') {
            $existingApplication->update($data);
        } else {
            SellerApplication::create($data);
        }

        return redirect()
            ->route('seller.official-upgrade')
            ->with('success', 'Pengajuan upgrade Official Store berhasil dikirim. Tunggu proses verifikasi DEWISH.');
    }

    /**
     * Aturan validasi dokumen dan identitas Official Store.
     */
    private function officialStoreRules(): array
    {
        return [
            'brand_name' => ['required', 'string', 'max:255'],
            'office_address' => ['required', 'string', 'max:2000'],
            'factory_address' => ['required', 'string', 'max:2000'],
            'ceo_name' => ['required', 'string', 'max:255'],
            'office_phone' => ['required', 'string', 'max:30'],
            'office_email' => ['required', 'email', 'max:255'],

            'bpom_document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'copyright_document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'business_permit_document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    /**
     * Menyimpan data Official Store dan dokumennya.
     */
    private function officialStoreData(Request $request, int $userId): array
    {
        return [
            'brand_name' => $request->input('brand_name'),
            'office_address' => $request->input('office_address'),
            'factory_address' => $request->input('factory_address'),
            'ceo_name' => $request->input('ceo_name'),
            'office_phone' => $request->input('office_phone'),
            'office_email' => $request->input('office_email'),

            'bpom_document' => $request->file('bpom_document')
                ->store('seller-applications/' . $userId, 'local'),

            'copyright_document' => $request->file('copyright_document')
                ->store('seller-applications/' . $userId, 'local'),

            'business_permit_document' => $request->file('business_permit_document')
                ->store('seller-applications/' . $userId, 'local'),
        ];
    }

    /**
     * Mengosongkan data Official Store untuk pendaftaran Reseller.
     */
    private function emptyOfficialStoreData(): array
    {
        return [
            'brand_name' => null,
            'office_address' => null,
            'factory_address' => null,
            'ceo_name' => null,
            'office_phone' => null,
            'office_email' => null,
            'bpom_document' => null,
            'copyright_document' => null,
            'business_permit_document' => null,
        ];
    }
}
