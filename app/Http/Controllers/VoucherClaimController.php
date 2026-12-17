<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoucherClaimController extends Controller
{
    public function store(Request $request, Voucher $voucher): RedirectResponse
    {
        $user = $request->user();

        $result = DB::transaction(function () use ($voucher, $user) {
            $lockedVoucher = Voucher::whereKey($voucher->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$lockedVoucher->isAvailable()) {
                return 'unavailable';
            }

            $alreadyClaimed = $lockedVoucher->claims()
                ->where('user_id', $user->id)
                ->exists();

            if ($alreadyClaimed) {
                return 'claimed';
            }

            $lockedVoucher->claims()->create([
                'user_id' => $user->id,
                'claimed_at' => now(),
            ]);

            return 'success';
        });

        if ($result === 'unavailable') {
            return back()->with('error', 'Voucher sudah tidak tersedia.');
        }

        if ($result === 'claimed') {
            return back()->with('info', 'Voucher ini sudah kamu klaim.');
        }

        return back()->with('success', 'Voucher berhasil diklaim!');
    }
}
