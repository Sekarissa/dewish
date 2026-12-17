<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\StoreConversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StoreChatController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $conversations = StoreConversation::with([
            'store',
            'latestMessage.sender',
        ])
            ->withCount([
                'messages as unread_count' => function ($query) use ($user) {
                    $query->where('sender_id', '!=', $user->id)
                        ->whereNull('read_at');
                },
            ])
            ->where('customer_id', $user->id)
            ->orderByDesc('last_message_at')
            ->paginate(15);

        return view('chats.index', compact('conversations'));
    }

    public function start(string $storeSlug)
    {
        $user = Auth::user();

        $store = Store::where('slug', $storeSlug)
            ->where('status', 'active')
            ->firstOrFail();

        // Seller tidak boleh memulai chat dengan tokonya sendiri.
        abort_if(
            (int) $store->user_id === (int) $user->id,
            403
        );

        // Gunakan percakapan yang sudah ada jika tersedia.
        $conversation = StoreConversation::firstOrCreate([
            'store_id' => $store->id,
            'customer_id' => $user->id,
        ]);

        return redirect()->route('chats.show', $conversation->id);
    }

    public function show(StoreConversation $conversation)
    {
        $user = Auth::user();

        // Customer hanya boleh membuka percakapannya sendiri.
        abort_if(
            (int) $conversation->customer_id !== (int) $user->id,
            403
        );

        // Tandai pesan dari seller sebagai sudah dibaca.
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversation->load([
            'store',
            'messages.sender',
        ]);

        $conversation->setRelation(
            'messages',
            $conversation->messages->sortBy('created_at')->values()
        );

        return view('chats.show', compact('conversation'));
    }

    public function send(Request $request, StoreConversation $conversation)
    {
        $user = Auth::user();

        abort_if(
            (int) $conversation->customer_id !== (int) $user->id,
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
            ->route('chats.show', $conversation->id)
            ->with('success', 'Pesan berhasil dikirim.');
    }
}
