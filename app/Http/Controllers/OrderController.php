<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create($ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);
        return view('orders.create', compact('ticket'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'quantity' => 'required|integer|min:1|max:1',
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'seats' => 'required|array|min:1|max:1',
            'seats.*' => 'string',
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi!',
            'phone.required' => 'Nomor telepon wajib diisi!',
            'email.required' => 'Email wajib diisi!',
            'seats.required' => 'Pilih 1 nomor kursi!',
            'seats.max' => 'Anda hanya boleh memilih 1 kursi!',
        ]);

        $ticket = Ticket::findOrFail($request->ticket_id);

        if ($ticket->available_seats < $request->quantity) {
            return back()->with('error', 'Kursi tidak tersedia cukup.');
        }

        $totalPrice = $ticket->price * $request->quantity;

        $order = Order::create([
            'user_id' => Auth::id(),
            'ticket_id' => $request->ticket_id,
            'quantity' => 1,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'booking_reference' => 'BK' . strtoupper(Str::random(8)),
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'seats' => $request->seats,
        ]);

        $ticket->decrement('available_seats', $request->quantity);

        return redirect()->route('orders.payment', $order->id);
    }

    public function payment($orderId)
    {
        $order = Order::with('ticket')->findOrFail($orderId);
        
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('orders.payment', compact('order'));
    }

    public function processPayment(Request $request, $orderId)
    {
        $request->validate([
            'payment_method' => 'required|in:bank_transfer',
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
        ], [
            'payment_proof.required' => 'WAJIB upload bukti transfer bank!',
            'payment_proof.image' => 'File harus berupa gambar (PNG, JPG, GIF).',
            'payment_proof.mimes' => 'Format file harus PNG, JPG, atau GIF.',
            'payment_proof.max' => 'Ukuran file maksimal 10MB.',
        ]);

        $order = Order::findOrFail($orderId);
        
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Handle file upload
        $paymentProofPath = null;
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = 'proof_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $paymentProofPath = $file->storeAs('payment_proofs', $filename, 'public');
        }

        // All payment methods require admin confirmation after uploading proof
        $status = 'pending';

        $transaction = Transaction::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'amount' => $order->total_price,
            'payment_method' => $request->payment_method,
            'payment_proof' => $paymentProofPath,
            'status' => $status,
            'transaction_id' => 'TXN' . strtoupper(Str::random(10)),
        ]);

        // All orders start as pending_payment until admin confirms
        $order->update(['status' => 'pending_payment']);

        return redirect()->route('orders.confirmation', $order->id);
    }

    public function confirmation($orderId)
    {
        $order = Order::with(['ticket', 'transaction'])->findOrFail($orderId);
        
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('orders.confirmation', compact('order'));
    }

    public function downloadConfirmation($orderId)
    {
        $order = Order::with(['ticket', 'transaction', 'user'])->findOrFail($orderId);
        
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Create image using GD library
        $width = 800;
        $height = 1000;
        $image = imagecreatetruecolor($width, $height);
        
        // Colors
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        $blue = imagecolorallocate($image, 37, 99, 235);
        $gray = imagecolorallocate($image, 107, 114, 128);
        
        // Fill background
        imagefill($image, 0, 0, $white);
        
        // Add border
        imagerectangle($image, 20, 20, $width - 20, $height - 20, $blue);
        
        // Title
        imagestring($image, 5, 280, 60, 'KONFIRMASI PEMESANAN', $blue);
        imagestring($image, 3, 340, 90, 'Tiket Pesawat', $gray);
        
        // Booking Reference
        imagestring($image, 4, 50, 140, 'Referensi Pemesanan:', $black);
        imagestring($image, 3, 50, 170, $order->booking_reference, $blue);
        
        // Customer Info
        imagestring($image, 4, 50, 220, 'Informasi Penumpang:', $black);
        imagestring($image, 3, 50, 250, 'Nama: ' . substr($order->user->name, 0, 30), $gray);
        imagestring($image, 3, 50, 280, 'Email: ' . substr($order->user->email, 0, 30), $gray);
        
        // Flight Details
        imagestring($image, 4, 50, 340, 'Detail Penerbangan:', $black);
        imagestring($image, 3, 50, 370, substr('Maskapai: ' . $order->ticket->airline, 0, 40), $gray);
        imagestring($image, 3, 50, 400, substr('Penerbangan: ' . $order->ticket->flight_number, 0, 40), $gray);
        imagestring($image, 3, 50, 430, substr('Rute: ' . $order->ticket->origin . ' -> ' . $order->ticket->destination, 0, 40), $gray);
        imagestring($image, 3, 50, 460, substr('Keberangkatan: ' . $order->ticket->departure_time->format('d M Y H:i'), 0, 40), $gray);
        imagestring($image, 3, 50, 490, substr('Kedatangan: ' . $order->ticket->arrival_time->format('d M Y H:i'), 0, 40), $gray);
        imagestring($image, 3, 50, 520, 'Kelas: ' . $order->ticket->class_type, $gray);
        
        // Booking Details
        imagestring($image, 4, 50, 580, 'Detail Pemesanan:', $black);
        imagestring($image, 3, 50, 610, 'Jumlah Tiket: ' . $order->quantity, $gray);
        imagestring($image, 3, 50, 640, 'Harga per Tiket: ' . format_rupiah($order->ticket->price), $gray);
        imagestring($image, 3, 50, 670, 'Total Harga: ' . format_rupiah($order->total_price), $gray);
        
        // Payment Info
        imagestring($image, 4, 50, 730, 'Informasi Pembayaran:', $black);
        imagestring($image, 3, 50, 760, 'Metode: ' . ucfirst($order->transaction->payment_method), $gray);
        imagestring($image, 3, 50, 790, 'Status: ' . ucfirst($order->transaction->status), $gray);
        imagestring($image, 3, 50, 820, 'ID Transaksi: ' . substr($order->transaction->transaction_id, 0, 30), $gray);
        
        // Footer
        imagestring($image, 3, 200, 930, 'Terima kasih telah memesan tiket di TiketPesawat', $gray);
        
        // Output image
        header('Content-Type: image/jpeg');
        header('Content-Disposition: attachment; filename="konfirmasi_' . $order->booking_reference . '.jpg"');
        
        imagejpeg($image, null, 90);
        imagedestroy($image);
        
        exit;
    }

    public function index()
    {
        $orders = Order::with('ticket')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }
}
