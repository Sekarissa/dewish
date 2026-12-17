<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\StoreConversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StoreChatController extends Controller
{
    private function getSellerStore(): Store
    {
        $store = Auth::user()->store;

        abort_if(!$store, 403, 'Toko tidak ditemukan.');

        return $store;
    }

    public function index()
    {
        $store = $this->getSellerStore();
        $user = Auth::user();

        $conversations = StoreConversation::with([
            'customer',
            'latestMessage.sender',
        ])
            ->withCount([
                'messages as unread_count' => function ($query) use ($user) {
                    $query->where('sender_id', '!=', $user->id)
                        ->whereNull('read_at');
                },
            ])
            ->where('store_id', $store->id)
            ->orderByDesc('last_message_at')
            ->paginate(15);

        return view('seller.chats.index', compact('conversations'));
    }

    public function show(StoreConversation $conversation)
    {
        $store = $this->getSellerStore();
        $user = Auth::user();

        // Seller hanya boleh membuka percakapan tokonya sendiri.
        abort_if(
            (int) $conversation->store_id !== (int) $store->id,
            403
        );

        // Tandai pesan dari customer sebagai sudah dibaca.
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversation->load([
            'store',
            'customer',
            'messages.sender',
        ]);

        $conversation->setRelation(
            'messages',
            $conversation->messages->sortBy('created_at')->values()
        );

        return view('seller.chats.show', compact('conversation'));
    }

    public function send(Request $request, StoreConversation $conversation)
    {
        $store = $this->getSellerStore();
        $user = Auth::user();

        // Pastikan percakapan milik toko seller yang sedang login.
        abort_if(
            (int) $conversation->store_id !== (int) $store->id,
            403
        );

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:5000'],
        ]);

        DB::transaction(function () use ($conversation, $user, $validated) {
            $conversation->messages()->create([
                'sender_id' => $user->id,
                'message' => $validated['message'],
            ]);

            $conversation->update([
                'last_message_at' => now(),
            ]);
        });

        return redirect()
            ->route('seller.chats.show', $conversation->id)
            ->with('success', 'Pesan berhasil dikirim.');
    }
}
