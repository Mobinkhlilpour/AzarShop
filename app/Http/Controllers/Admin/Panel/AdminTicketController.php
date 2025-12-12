<?php

namespace App\Http\Controllers\Admin\Panel;

use App\Http\Controllers\Public\Controller;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminTicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::latest()->get();
        return view('Admin.Tickets.index_ticket', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->messages()
            ->where('sender', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $user = $ticket->user;
        $ticket->load(['messages']);
        return view('Admin.Tickets.show_ticket', compact('ticket' , 'user' ));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $request->validate(['message'=>'required|string|min:2']);
        $ticket->messages()->create([
            'sender'=>'admin',
            'message'=>$request->message
        ]);
        $ticket->update(['status'=>'pending']);
        return back();
    }

    public function changeStatus(Request $request, Ticket $ticket)
    {
        $request->validate(['status'=>'required|in:new,pending,closed']);
        $ticket->update(['status'=>$request->status]);
        return back();
    }

    public function fetchMessages(Ticket $ticket)
    {
        $messages = $ticket->messages()->orderBy('created_at')->get();
        return response()->json($messages);
    }


}
