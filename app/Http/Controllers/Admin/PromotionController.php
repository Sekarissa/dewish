<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PromotionController extends Controller
{
    private const MAX_CAMPAIGNS = 5;

    public function index(Request $request)
    {
        $query = Campaign::query();

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (in_array($request->input('status'), ['scheduled', 'live', 'ended'], true)) {
            $today = now()->toDateString();

            if ($request->input('status') === 'scheduled') {
                $query->whereDate('start_date', '>', $today);
            } elseif ($request->input('status') === 'live') {
                $query->whereDate('start_date', '<=', $today)
                    ->whereDate('end_date', '>=', $today);
            } else {
                $query->whereDate('end_date', '<', $today);
            }
        }

        $campaigns = $query
            ->orderByDesc('start_date')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $campaignCount = Campaign::count();
        $remainingSlots = max(0, self::MAX_CAMPAIGNS - $campaignCount);

        return view('admin.promotions.index', compact(
            'campaigns',
            'campaignCount',
            'remainingSlots'
        ));
    }

    public function create()
    {
        if (Campaign::count() >= self::MAX_CAMPAIGNS) {
            return redirect()
                ->route('admin.promotions.index')
                ->with('error', 'Maksimal 5 campaign sudah tercapai. Hapus campaign lama untuk membuat yang baru.');
        }

        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Nama campaign wajib diisi.',
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'banner.image' => 'Banner harus berupa gambar.',
            'banner.max' => 'Ukuran banner maksimal 5 MB.',
        ]);

        $bannerPath = null;

        DB::transaction(function () use ($validated, $request, &$bannerPath) {
            if (Campaign::count() >= self::MAX_CAMPAIGNS) {
                throw ValidationException::withMessages([
                    'campaign' => 'Maksimal 5 campaign tersimpan. Hapus campaign lama terlebih dahulu.',
                ]);
            }

            if ($request->hasFile('banner')) {
                $bannerPath = $request->file('banner')->store('campaigns', 'public');
            }

            Campaign::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'banner' => $bannerPath,
            ]);
        });

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Campaign berhasil dibuat.');
    }

    public function edit(Campaign $campaign)
    {
        return view('admin.promotions.edit', compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_banner' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama campaign wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'banner.image' => 'Banner harus berupa gambar.',
            'banner.max' => 'Ukuran banner maksimal 5 MB.',
        ]);

        $oldBanner = $campaign->getAttribute('banner');
        $newBanner = $oldBanner;

        if ($request->hasFile('banner')) {
            $newBanner = $request->file('banner')->store('campaigns', 'public');
        } elseif ($request->boolean('remove_banner')) {
            $newBanner = null;
        }

        $campaign->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'banner' => $newBanner,
        ]);

        if ($newBanner !== $oldBanner && $oldBanner) {
            Storage::disk('public')->delete($oldBanner);
        }

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Campaign berhasil diperbarui.');
    }

    public function destroy(Campaign $campaign)
    {
        $banner = $campaign->getAttribute('banner');

        $campaign->delete();

        if ($banner) {
            Storage::disk('public')->delete($banner);
        }

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Campaign berhasil dihapus. Slot campaign sekarang tersedia.');
    }
}
