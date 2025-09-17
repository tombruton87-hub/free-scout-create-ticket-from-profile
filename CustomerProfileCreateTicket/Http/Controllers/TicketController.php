<?php

namespace Modules\CustomerProfileCreateTicket\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Tickets\Models\Ticket;
use Modules\Users\Models\User;

class TicketController extends Controller
{
    public function create($userId)
    {
        $user = User::findOrFail($userId);

        $ticket = Ticket::create([
            'user_id' => $user->id,
            'subject' => 'Phone Conversation',
            'channel' => 'phone',
            'status' => 'open',
        ]);

        return redirect()->route('tickets.show', $ticket->id)
                         ->with('success', 'Phone ticket created for ' . $user->name);
    }
}
