<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Order;
use App\Models\Transaction;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_tickets' => Ticket::count(),
            'total_orders' => Order::count(),
            'total_transactions' => Transaction::count(),
            'total_revenue' => Transaction::where('status', 'completed')->sum('amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'confirmed_orders' => Order::where('status', 'confirmed')->count(),
        ];

        $recentOrders = Order::with(['user', 'ticket'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentTransactions = Transaction::with(['user', 'order'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentTransactions'));
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function tickets()
    {
        $tickets = Ticket::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.tickets', compact('tickets'));
    }

    public function createTicket()
    {
        return view('admin.add_flight');
    }

    public function storeTicket(Request $request)
    {
        $request->validate([
            'flight_number' => 'required|string|max:10|unique:tickets,flight_number',
            'airline' => 'required|string|max:100',
            'origin' => 'required|string|max:100',
            'destination' => 'required|string|max:100',
            'departure_time' => 'required|date|after:now',
            'arrival_time' => 'required|date|after:departure_time',
            'price' => 'required|numeric|min:0',
            'class_type' => 'required|string|in:Ekonomi,Bisnis,Eksekutif',
            'available_seats' => 'required|integer|min:1|max:500',
        ]);

        Ticket::create([
            'flight_number' => $request->flight_number,
            'airline' => $request->airline,
            'origin' => $request->origin,
            'destination' => $request->destination,
            'departure_time' => $request->departure_time,
            'arrival_time' => $request->arrival_time,
            'price' => $request->price,
            'class_type' => $request->class_type,
            'available_seats' => $request->available_seats,
        ]);

        return redirect()->route('admin.tickets')->with('success', 'Penerbangan berhasil ditambahkan!');
    }

    public function editTicket($id)
    {
        $ticket = Ticket::findOrFail($id);
        return view('admin.edit_flight', compact('ticket'));
    }

    public function updateTicket(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        $request->validate([
            'flight_number' => 'required|string|max:10|unique:tickets,flight_number,' . $id,
            'airline' => 'required|string|max:100',
            'origin' => 'required|string|max:100',
            'destination' => 'required|string|max:100',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'price' => 'required|numeric|min:0',
            'class_type' => 'required|string|in:Ekonomi,Bisnis,Eksekutif',
            'available_seats' => 'required|integer|min:1|max:500',
        ]);

        $ticket->update([
            'flight_number' => $request->flight_number,
            'airline' => $request->airline,
            'origin' => $request->origin,
            'destination' => $request->destination,
            'departure_time' => $request->departure_time,
            'arrival_time' => $request->arrival_time,
            'price' => $request->price,
            'class_type' => $request->class_type,
            'available_seats' => $request->available_seats,
        ]);

        return redirect()->route('admin.tickets')->with('success', 'Penerbangan berhasil diperbarui!');
    }

    public function deleteTicket($id)
    {
        $ticket = Ticket::findOrFail($id);
        
        // Cek apakah ada pesanan yang terkait dengan tiket ini
        if ($ticket->orders()->count() > 0) {
            return redirect()->route('admin.tickets')->with('error', 'Tidak dapat menghapus penerbangan yang memiliki pesanan!');
        }

        $ticket->delete();
        return redirect()->route('admin.tickets')->with('success', 'Penerbangan berhasil dihapus!');
    }

    public function orders()
    {
        $orders = Order::with(['user', 'ticket'])->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.orders', compact('orders'));
    }

    public function transactions()
    {
        $transactions = Transaction::with(['user', 'order'])->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.transactions', compact('transactions'));
    }

    public function confirmTransaction($id)
    {
        $transaction = Transaction::findOrFail($id);
        
        $transaction->update(['status' => 'completed']);
        
        // Update status order menjadi confirmed
        $transaction->order->update(['status' => 'confirmed']);
        
        return redirect()->route('admin.transactions')->with('success', 'Transaksi berhasil dikonfirmasi!');
    }

    public function cancelTransaction($id)
    {
        $transaction = Transaction::findOrFail($id);
        
        $transaction->update(['status' => 'cancelled']);
        
        // Update status order menjadi cancelled
        $transaction->order->update(['status' => 'cancelled']);
        
        return redirect()->route('admin.transactions')->with('success', 'Transaksi berhasil dibatalkan!');
    }

    public function confirmOrder($id)
    {
        $order = Order::findOrFail($id);
        
        $order->update(['status' => 'confirmed']);
        
        return redirect()->route('admin.orders')->with('success', 'Pesanan berhasil dikonfirmasi!');
    }

    public function cancelOrder($id)
    {
        $order = Order::findOrFail($id);
        
        $order->update(['status' => 'cancelled']);
        
        return redirect()->route('admin.orders')->with('success', 'Pesanan berhasil dibatalkan!');
    }
}
