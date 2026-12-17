<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerApplication;
use App\Models\Store;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SellerApplicationController extends Controller
{
    /**
     * Menampilkan seluruh pengajuan seller.
     */
    public function index(Request $request)
    {
        $query = SellerApplication::with(['user', 'reviewer'])->latest();

        if (
            $request->filled('status') &&
            in_array($request->status, ['pending', 'approved', 'rejected'])
        ) {
            $query->where('status', $request->status);
        }

        $applications = $query->paginate(10)->withQueryString();

        return view('admin.seller-applications.index', compact('applications'));
    }

    /**
     * Menyetujui pengajuan seller baru atau upgrade Official Store.
     */
    public function approve(SellerApplication $application)
    {
        if ($application->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah pernah diproses.');
        }

        $user = $application->user;

        if (!$user) {
            return back()->with('error', 'Data pengguna pengajuan tidak ditemukan.');
        }

        $isUpgrade = $application->application_type === 'official_upgrade';

        // Pengajuan upgrade harus memiliki toko yang sudah terdaftar.
        if ($isUpgrade) {
            $existingStore = Store::where('user_id', $user->id)->first();

            if (!$existingStore) {
                return back()->with('error', 'Toko untuk pengajuan upgrade tidak ditemukan.');
            }

            if ($existingStore->store_type === 'official') {
                return back()->with('error', 'Toko ini sudah berstatus Official Store.');
            }
        }

        DB::transaction(function () use ($application, $user, $isUpgrade) {

            $store = Store::where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (!$store) {
                // Membuat toko hanya untuk pendaftaran seller baru.
                $store = Store::create([
                    'user_id' => $user->id,
                    'name' => $application->store_name,
                    'slug' => Str::slug($application->store_name) . '-' . $user->id,
                    'description' => $application->description,
                    'store_type' => $application->store_type,
                    'status' => 'active',
                ]);
            } else {
                // Untuk upgrade, pertahankan seluruh identitas toko lama.
                // Hanya ubah jenis toko.
                $store->update([
                    'store_type' => $application->store_type,
                ]);
            }

            // Buat atau perbarui brand jika pengajuan Official Store.
            if ($application->store_type === 'official') {
                Brand::updateOrCreate(
                    ['store_id' => $store->id],
                    [
                        'name' => $application->brand_name,
                        'slug' => Str::slug($application->brand_name),
                    ]
                );
            }

            // Pastikan akun memiliki role seller.
            $user->update([
                'role' => 'seller',
            ]);

            // Catat hasil pemeriksaan admin.
            $application->update([
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);
        });

        return back()->with(
            'success',
            $isUpgrade
                ? 'Pengajuan upgrade berhasil disetujui. Toko sekarang berstatus Official Store.'
                : 'Pengajuan seller berhasil disetujui. Toko telah dibuat.'
        );
    }

    /**
     * Menolak pengajuan seller atau upgrade Official Store.
     */
    public function reject(Request $request, SellerApplication $application)
    {
        if ($application->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah pernah diproses.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ]);

        $application->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return back()->with(
            'success',
            'Pengajuan berhasil ditolak.'
        );
    }

    /**
     * Mengunduh dokumen pengajuan Official Store.
     */
    public function document(SellerApplication $application, string $document)
    {
        $allowedDocuments = [
            'bpom' => $application->bpom_document,
            'copyright' => $application->copyright_document,
            'business-permit' => $application->business_permit_document,
        ];

        abort_unless(array_key_exists($document, $allowedDocuments), 404);

        $path = $allowedDocuments[$document];

        abort_unless(
            $path && Storage::disk('local')->exists($path),
            404
        );

        return response()->download(
            Storage::disk('local')->path($path)
        );
    }
}
