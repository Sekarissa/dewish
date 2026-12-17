<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupportTicketController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTicket::query()
            ->with('user')
            ->withCount('messages');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($request->input('status'), [
            'open',
            'in_progress',
            'resolved',
            'closed',
        ], true)) {
            $query->where('status', $request->input('status'));
        }

        if (in_array($request->input('category'), [
            'order',
            'payment',
            'product',
            'store',
            'account',
            'refund',
            'other',
        ], true)) {
            $query->where('category', $request->input('category'));
        }

        $tickets = $query
            ->orderByRaw('last_message_at IS NULL ASC')
            ->orderByDesc('last_message_at')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => SupportTicket::count(),
            'open' => SupportTicket::where('status', 'open')->count(),
            'in_progress' => SupportTicket::where('status', 'in_progress')->count(),
            'resolved' => SupportTicket::where('status', 'resolved')->count(),
        ];

        return view('admin.reports.index', compact('tickets', 'stats'));
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load([
            'user',
            'messages.user',
        ]);

        return view('admin.reports.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:5000'],
        ]);

        $adminId = $request->user()->getAuthIdentifier();

        DB::transaction(function () use ($ticket, $validated, $adminId) {
            $ticket->messages()->create([
                'user_id' => $adminId,
                'sender_role' => 'admin',
                'message' => $validated['message'],
            ]);

            $ticket->update([
                'status' => 'in_progress',
                'last_message_at' => now(),
            ]);
        });

        return back()->with('success', 'Balasan berhasil dikirim ke customer.');
    }

    public function updateStatus(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:open,in_progress,resolved,closed',
            ],
        ]);

        $ticket->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Status tiket berhasil diperbarui.');
    }
}
