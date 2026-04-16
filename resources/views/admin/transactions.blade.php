@extends('layouts.app')

@section('title', 'Kelola Transaksi')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Kelola Transaksi</h1>
        <p class="text-gray-600 mt-2">Kelola semua transaksi pembayaran dalam sistem</p>
    </div>

    @forelse($transactions as $transaction)
        <div class="bg-white rounded-lg shadow-md mb-6 overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $transaction->user->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $transaction->user->email }}</p>
                        <p class="text-xs text-gray-500 mt-1">ID Transaksi: {{ $transaction->transaction_id }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium
                            @if($transaction->status === 'completed') bg-green-100 text-green-800
                            @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($transaction->status) }}
                        </span>
                        <p class="text-lg font-bold text-blue-600 mt-2">{{ format_rupiah($transaction->amount) }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm mb-4">
                    <div>
                        <p class="text-gray-500">Metode Pembayaran</p>
                        <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Pesanan</p>
                        <p class="font-medium">#{{ $transaction->order_id }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Tanggal Transaksi</p>
                        <p class="font-medium">{{ $transaction->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Penerbangan</p>
                        <p class="font-medium">{{ $transaction->order->ticket->airline }} {{ $transaction->order->ticket->flight_number }}</p>
                    </div>
                </div>

                <!-- Data Customer dari Order -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                    <h5 class="font-semibold text-green-900 mb-2 text-sm">👤 Data Customer</h5>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
                        <div>
                            <p class="text-gray-500 text-xs">Nama Lengkap:</p>
                            <p class="font-medium text-gray-900">{{ $transaction->order->full_name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">Telepon:</p>
                            <p class="font-medium text-gray-900">{{ $transaction->order->phone ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">Email:</p>
                            <p class="font-medium text-gray-900">{{ $transaction->order->email ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">NIK/KTP:</p>
                            <p class="font-medium text-gray-900 font-mono">{{ $transaction->order->id_number ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">Bank Asal:</p>
                            <p class="font-medium text-gray-900">{{ $transaction->order->bank_name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">Nama di Rekening:</p>
                            <p class="font-medium text-gray-900">{{ $transaction->order->account_name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    
                    <!-- Kursi yang Dipilih -->
                    <div class="mt-3 pt-3 border-t border-green-200">
                        <p class="text-gray-500 text-xs mb-2">💺 Nomor Kursi:</p>
                        <div class="flex flex-wrap gap-1">
                            @if($transaction->order->seats && is_array($transaction->order->seats))
                                @foreach($transaction->order->seats as $seat)
                                    <span class="bg-green-600 text-white px-2 py-1 rounded text-xs font-semibold">{{ $seat }}</span>
                                @endforeach
                            @else
                                <span class="text-gray-400 text-xs">-</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Payment Proof Section - Wajib untuk Semua Metode -->
                @if($transaction->payment_proof)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-900 font-medium mb-1">📎 Bukti Pembayaran Tersedia</p>
                            <p class="text-blue-600 text-sm">Metode: {{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}</p>
                        </div>
                        <a href="{{ asset('storage/' . $transaction->payment_proof) }}" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors text-sm">
                            🔍 Lihat Bukti
                        </a>
                    </div>
                </div>
                @else
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-red-900 font-medium mb-1">❌ Bukti Pembayaran Tidak Ada</p>
                            <p class="text-red-600 text-sm">User belum mengupload bukti pembayaran</p>
                        </div>
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs">Invalid</span>
                    </div>
                </div>
                @endif

                <div class="flex justify-between items-center pt-4 border-t">
                    <div class="text-sm text-gray-600">
                        <p>Rute: {{ $transaction->order->ticket->origin }} &rarr; {{ $transaction->order->ticket->destination }}</p>
                        <p class="text-xs mt-1">Keberangkatan: {{ $transaction->order->ticket->departure_time->format('d M Y H:i') }}</p>
                    </div>
                    <div class="flex space-x-2">
                        @if($transaction->status === 'pending')
                            @if($transaction->payment_proof)
                                <form action="{{ route('admin.transactions.confirm', $transaction->id) }}" method="POST" class="inline" onsubmit="return confirm('✅ Konfirmasi transaksi ini? Pastikan bukti pembayaran sudah valid.')">
                                    @csrf
                                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors text-sm font-semibold">
                                        ✅ Konfirmasi Pembayaran
                                    </button>
                                </form>
                            @else
                                <button disabled class="bg-red-300 text-red-600 px-4 py-2 rounded-md text-sm cursor-not-allowed" title="User belum upload bukti pembayaran - Transaksi tidak valid">
                                    ❌ Bukti Tidak Ada
                                </button>
                            @endif
                        @endif
                        @if($transaction->status !== 'cancelled')
                            <form action="{{ route('admin.transactions.cancel', $transaction->id) }}" method="POST" class="inline" onsubmit="return confirm('❌ Batalkan transaksi ini?')">
                                @csrf
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors text-sm">
                                    ❌ Batalkan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-12">
            <div class="text-gray-400 mb-4">
                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada transaksi</h3>
            <p class="text-gray-500 mb-4">Belum ada transaksi pembayaran yang dilakukan.</p>
        </div>
    @endforelse

    <!-- Pagination -->
    @if($transactions->hasPages())
        <div class="mt-8">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection
