<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SupportTicketController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->getAuthIdentifier();

        $tickets = SupportTicket::query()
            ->where('user_id', $userId)
            ->withCount('messages')
            ->orderByRaw('last_message_at IS NULL ASC')
            ->orderByDesc('last_message_at')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('support.index', compact('tickets'));
    }

    public function create()
    {
        return view('support.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => [
                'required',
                'in:order,payment,product,store,account,refund,other',
            ],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $userId = $request->user()->getAuthIdentifier();

        $ticket = DB::transaction(function () use ($validated, $userId) {
            $ticket = SupportTicket::create([
                'user_id' => $userId,
                'ticket_number' => 'DWCS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'category' => $validated['category'],
                'subject' => $validated['subject'],
                'status' => 'open',
                'last_message_at' => now(),
            ]);

            $ticket->messages()->create([
                'user_id' => $userId,
                'sender_role' => 'customer',
                'message' => $validated['message'],
            ]);

            return $ticket;
        });

        return redirect()
            ->route('support.show', $ticket)
            ->with('success', 'Tiket Customer Service berhasil dikirim.');
    }

    public function show(Request $request, SupportTicket $ticket)
    {
        $this->authorizeTicket($request, $ticket);

        $ticket->load('messages.user');

        return view('support.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $this->authorizeTicket($request, $ticket);

        if (in_array($ticket->getAttribute('status'), ['resolved', 'closed'], true)) {
            return back()->with(
                'error',
                'Tiket ini sudah ditutup dan tidak menerima balasan baru.'
            );
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:5000'],
        ]);

        $userId = $request->user()->getAuthIdentifier();

        DB::transaction(function () use ($ticket, $validated, $userId) {
            $ticket->messages()->create([
                'user_id' => $userId,
                'sender_role' => 'customer',
                'message' => $validated['message'],
            ]);

            $ticket->update([
                'status' => 'open',
                'last_message_at' => now(),
            ]);
        });

        return back()->with('success', 'Balasan berhasil dikirim.');
    }

    private function authorizeTicket(Request $request, SupportTicket $ticket): void
    {
        $ticketUserId = $ticket->getAttribute('user_id');
        $currentUserId = $request->user()->getAuthIdentifier();

        abort_unless(
            (string) $ticketUserId === (string) $currentUserId,
            403
        );
    }
}
