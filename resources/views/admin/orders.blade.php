@extends('layouts.app')

@section('title', 'Kelola Pesanan')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Kelola Pesanan</h1>
        <p class="text-gray-600 mt-2">Kelola semua pesanan tiket dalam sistem</p>
    </div>

    @forelse($orders as $order)
        <div class="bg-white rounded-lg shadow-md mb-6 overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $order->user->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $order->user->email }}</p>
                        <p class="text-xs text-gray-500 mt-1">Referensi: {{ $order->booking_reference }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium
                            @if($order->status === 'confirmed') bg-green-100 text-green-800
                            @elseif($order->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                        <p class="text-lg font-bold text-blue-600 mt-2">{{ format_rupiah($order->total_price) }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm mb-4">
                    <div>
                        <p class="text-gray-500">Maskapai</p>
                        <p class="font-medium">{{ $order->ticket->airline }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Penerbangan</p>
                        <p class="font-medium">{{ $order->ticket->flight_number }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Rute</p>
                        <p class="font-medium">{{ $order->ticket->origin }} &rarr; {{ $order->ticket->destination }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Keberangkatan</p>
                        <p class="font-medium">{{ $order->ticket->departure_time->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm mb-4">
                    <div>
                        <p class="text-gray-500">Jumlah Tiket</p>
                        <p class="font-medium">{{ $order->quantity }} tiket</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Harga per Tiket</p>
                        <p class="font-medium">{{ format_rupiah($order->ticket->price) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Tanggal Pesan</p>
                        <p class="font-medium">{{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-4 border-t">
                    <div class="text-sm text-gray-600">
                        <p>Pembayaran: 
                            @if($order->transaction)
                                <span class="text-green-600 font-medium">{{ $order->transaction->status }}</span>
                            @else
                                <span class="text-yellow-600 font-medium">Belum dibayar</span>
                            @endif
                        </p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors text-sm">
                            Lihat Detail
                        </a>
                        @if($order->status === 'pending')
                            <form action="{{ route('admin.orders.confirm', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Konfirmasi pesanan ini?')">
                                @csrf
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors text-sm">
                                    Konfirmasi
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan pesanan ini?')">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors text-sm">
                                Batalkan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-12">
            <div class="text-gray-400 mb-4">
                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada pesanan</h3>
            <p class="text-gray-500 mb-4">Belum ada pesanan tiket yang dibuat.</p>
        </div>
    @endforelse

    <!-- Pagination -->
    @if($orders->hasPages())
        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
