@extends('layouts.app')

@section('title', 'Pemesanan Dikonfirmasi - ' . $order->booking_reference)

@section('content')
<div class="max-w-4xl mx-auto">
    @if($order->status === 'pending_payment')
    <!-- Pending Payment Message -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="h-12 w-12 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h1 class="text-2xl font-bold text-yellow-900">⏳ Menunggu Konfirmasi Admin</h1>
                <p class="text-yellow-700 mt-1">Pembayaran Anda sedang diverifikasi oleh admin. Mohon tunggu konfirmasi.</p>
            </div>
        </div>
    </div>
    @else
    <!-- Success Message -->
    <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="h-12 w-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h1 class="text-2xl font-bold text-green-900">Pemesanan Dikonfirmasi!</h1>
                <p class="text-green-700 mt-1">Penerbangan Anda telah berhasil dipesan dan pembayaran terverifikasi.</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Booking Details -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6">
            <h2 class="text-xl font-bold">Detail Pemesanan</h2>
            <p class="text-blue-100 mt-1">Referensi: {{ $order->booking_reference }}</p>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Flight Information -->
                <div>
                    <h3 class="font-semibold mb-3 text-gray-900">Informasi Penerbangan</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Maskapai:</span>
                            <span class="font-medium">{{ $order->ticket->airline }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Nomor Penerbangan:</span>
                            <span class="font-medium">{{ $order->ticket->flight_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Rute:</span>
                            <span class="font-medium">{{ $order->ticket->origin }} → {{ $order->ticket->destination }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Keberangkatan:</span>
                            <span class="font-medium">{{ $order->ticket->departure_time->format('M j, Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Kedatangan:</span>
                            <span class="font-medium">{{ $order->ticket->arrival_time->format('M j, Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Kelas:</span>
                            <span class="font-medium">{{ $order->ticket->class_type }}</span>
                        </div>
                    </div>
                </div>

                <!-- Booking Information -->
                <div>
                    <h3 class="font-semibold mb-3 text-gray-900">Informasi Pemesanan</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Referensi Pemesanan:</span>
                            <span class="font-medium">{{ $order->booking_reference }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Jumlah Tiket:</span>
                            <span class="font-medium">{{ $order->quantity }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Harga per Tiket:</span>
                            <span class="font-medium">{{ format_rupiah($order->ticket->price) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Total:</span>
                            <span class="font-semibold text-lg">{{ format_rupiah($order->total_price) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Status:</span>
                            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium
                                @if($order->status === 'confirmed') bg-green-100 text-green-800
                                @elseif($order->status === 'pending_payment') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                @if($order->status === 'pending_payment')
                                    ⏳ Menunggu Konfirmasi Admin
                                @else
                                    {{ ucfirst($order->status) }}
                                @endif
                            </span>
                        </div>
                        @if($order->transaction)
                        <div class="flex justify-between">
                            <span class="text-gray-500">ID Transaksi:</span>
                            <span class="font-medium">{{ $order->transaction->transaction_id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Metode Pembayaran:</span>
                            <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $order->transaction->payment_method)) }}</span>
                        </div>
                        
                        <!-- Data Customer (Pengirim) dari Order -->
                        <div class="mt-3 pt-3 border-t border-gray-100 bg-gray-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-500 uppercase font-semibold mb-2">Data Pemesan</p>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Nama:</span>
                                <span class="font-medium">{{ $order->full_name ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between mt-1">
                                <span class="text-gray-500">Telepon:</span>
                                <span class="font-medium">{{ $order->phone ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between mt-1">
                                <span class="text-gray-500">Bank:</span>
                                <span class="font-medium">{{ $order->bank_name ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between mt-1">
                                <span class="text-gray-500">A/N Rekening:</span>
                                <span class="font-medium">{{ $order->account_name ?? 'N/A' }}</span>
                            </div>
                        </div>

                        <!-- Kursi yang Dipilih -->
                        <div class="mt-3 pt-3 border-t border-gray-100 bg-green-50 p-3 rounded-lg">
                            <p class="text-xs text-green-600 uppercase font-semibold mb-2">Nomor Kursi</p>
                            <div class="flex flex-wrap gap-1">
                                @if($order->seats && is_array($order->seats))
                                    @foreach($order->seats as $seat)
                                        <span class="bg-green-600 text-white px-2 py-1 rounded text-sm font-semibold">{{ $seat }}</span>
                                    @endforeach
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </div>
                        </div>

                        <!-- Rekening Tujuan -->
                        <div class="mt-3 pt-3 border-t border-gray-100 bg-blue-50 p-3 rounded-lg">
                            <p class="text-xs text-blue-600 uppercase font-semibold mb-2">Rekening Tujuan</p>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Bank:</span>
                                <span class="font-medium">Bank Central Asia (BCA)</span>
                            </div>
                            <div class="flex justify-between mt-1">
                                <span class="text-gray-500">A/N:</span>
                                <span class="font-medium">Achmad Rizqi</span>
                            </div>
                        </div>

                        @if($order->transaction->payment_proof)
                        <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-100">
                            <span class="text-gray-500">Bukti Pembayaran:</span>
                            <a href="{{ asset('storage/' . $order->transaction->payment_proof) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                📎 Lihat Bukti
                            </a>
                        </div>
                        @endif
                        @endif
                    </div>
                </div>
            </div>

            <!-- Important Information -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <h4 class="font-medium text-yellow-900 mb-2">Informasi Penting</h4>
                <ul class="text-sm text-yellow-800 space-y-1">
                    <li>• Silakan datang ke bandara minimal 2 jam sebelum keberangkatan</li>
                    <li>• Bawa identitas yang valid dan konfirmasi pemesanan ini</li>
                    <li>• Check-in dibuka 24 jam sebelum keberangkatan</li>
                    <li>• Hubungi maskapai langsung untuk permintaan khusus</li>
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between">
                <a href="{{ route('orders.download', $order->id) }}" class="bg-gray-600 text-white px-6 py-3 rounded-md hover:bg-gray-700 transition-colors font-medium flex items-center gap-2">
                    🖨️ Cetak / Download Konfirmasi JPG
                </a>
                <a href="{{ route('orders.index') }}" class="bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition-colors font-medium">
                    Lihat Pesanan Saya
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
