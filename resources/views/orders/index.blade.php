@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Pesanan Saya</h1>

    @forelse($orders as $order)
        <div class="bg-white rounded-lg shadow-md mb-6 overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $order->ticket->airline }}</h3>
                        <p class="text-sm text-gray-600">Penerbangan {{ $order->ticket->flight_number }}</p>
                        <p class="text-xs text-gray-500 mt-1">Referensi Pemesanan: {{ $order->booking_reference }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium
                            @if($order->status === 'confirmed') bg-green-100 text-green-800
                            @elseif($order->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                        <p class="text-lg font-bold text-blue-600">{{ format_rupiah($order->total_price) }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-sm text-gray-500">Rute</p>
                        <p class="font-medium">{{ $order->ticket->origin }} → {{ $order->ticket->destination }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Keberangkatan</p>
                        <p class="font-medium">{{ $order->ticket->departure_time->format('M j, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Kelas</p>
                        <p class="font-medium">{{ $order->ticket->class_type }}</p>
                    </div>
                </div>

                <div class="flex justify-between items-center mt-4 pt-4 border-t">
                    <div class="text-sm text-gray-600">
                        <p>{{ $order->quantity }} tiket • {{ format_rupiah($order->ticket->price) }} per tiket</p>
                        <p class="text-xs mt-1">Dipesan pada {{ $order->created_at->format('d M Y') }}</p>
                    </div>
                    <div class="space-x-2">
                        @if($order->status === 'pending')
                            <a href="{{ route('orders.payment', $order->id) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700 transition-colors text-sm">
                                Lengkapi Pembayaran
                            </a>
                        @endif
                        @if($order->status === 'confirmed')
                            <a href="{{ route('orders.confirmation', $order->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors text-sm">
                                Lihat Konfirmasi
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-12">
            <div class="text-gray-400 mb-4">
                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada pesanan</h3>
            <p class="text-gray-500 mb-4">Anda belum membuat pemesanan tiket pesawat.</p>
            <a href="{{ route('tickets.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
                Lihat Penerbangan
            </a>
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
