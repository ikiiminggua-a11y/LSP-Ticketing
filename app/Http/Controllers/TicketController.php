<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('available_seats', '>', 0)
            ->orderBy('departure_time')
            ->paginate(12);
        
        return view('tickets.index', compact('tickets'));
    }

    public function search(Request $request)
    {
        $query = Ticket::query();

        if ($request->filled('origin')) {
            $query->where('origin', 'like', '%' . $request->origin . '%');
        }

        if ($request->filled('destination')) {
            $query->where('destination', 'like', '%' . $request->destination . '%');
        }

        if ($request->filled('departure_date')) {
            $query->whereDate('departure_time', $request->departure_date);
        }

        if ($request->filled('class_type')) {
            $query->where('class_type', $request->class_type);
        }

        $tickets = $query->where('available_seats', '>', 0)
            ->orderBy('departure_time')
            ->paginate(12);

        return view('tickets.search', compact('tickets'));
    }

    public function show($id)
    {
        $ticket = Ticket::findOrFail($id);
        return view('tickets.show', compact('ticket'));
    }
}
