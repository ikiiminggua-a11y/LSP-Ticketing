@extends('layouts.app')

@section('title', 'Pesan Tiket - ' . $ticket->flight_number)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6">
            <h1 class="text-2xl font-bold">Formulir Pemesanan Tiket</h1>
            <p class="text-blue-100 mt-1">{{ $ticket->airline }} - {{ $ticket->flight_number }}</p>
        </div>

        <!-- Flight Summary -->
        <div class="p-6 border-b">
            <h2 class="text-lg font-semibold mb-4">Informasi Penerbangan</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Rute</p>
                    <p class="font-medium">{{ $ticket->origin }} → {{ $ticket->destination }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Keberangkatan</p>
                    <p class="font-medium">{{ $ticket->departure_time->format('d M Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Kelas</p>
                    <p class="font-medium">{{ $ticket->class_type }}</p>
                </div>
            </div>
        </div>

        <!-- Booking Form -->
        <div class="p-6">
            <form action="{{ route('orders.store') }}" method="POST">
                @csrf
                <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                
                <!-- Data Diri Pemesan -->
                <div class="mb-6 bg-gray-50 rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold mb-4 flex items-center">
                        <span class="text-2xl mr-2">👤</span> Data Diri Pemesan
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="full_name" class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Lengkap <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="full_name" id="full_name" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Masukkan nama lengkap sesuai KTP" required
                                value="{{ old('full_name', Auth::user()->name ?? '') }}">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                Nomor Telepon <span class="text-red-600">*</span>
                            </label>
                            <input type="tel" name="phone" id="phone" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Contoh: 08123456789" required
                                value="{{ old('phone') }}">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                Email <span class="text-red-600">*</span>
                            </label>
                            <input type="email" name="email" id="email" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="email@example.com" required
                                value="{{ old('email', Auth::user()->email ?? '') }}">
                        </div>
                        <div>
                            <label for="id_number" class="block text-sm font-medium text-gray-700 mb-1">
                                Nomor KTP/NIK <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="id_number" id="id_number" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent font-mono"
                                placeholder="16 digit nomor KTP" maxlength="16" required
                                value="{{ old('id_number') }}">
                        </div>
                    </div>
                </div>

                <!-- Informasi Bank untuk Transfer -->
                <div class="mb-6 bg-blue-50 rounded-lg p-6 border border-blue-200">
                    <h3 class="text-lg font-semibold mb-4 flex items-center text-blue-900">
                        <span class="text-2xl mr-2">🏦</span> Informasi Bank Anda
                    </h3>
                    <p class="text-sm text-blue-700 mb-4">
                        Pilih bank yang akan Anda gunakan untuk transfer pembayaran:
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Bank <span class="text-red-600">*</span>
                            </label>
                            <select name="bank_name" id="bank_name" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                <option value="">-- Pilih Bank --</option>
                                <option value="BCA" {{ old('bank_name') == 'BCA' ? 'selected' : '' }}>Bank Central Asia (BCA)</option>
                                <option value="BNI" {{ old('bank_name') == 'BNI' ? 'selected' : '' }}>Bank Negara Indonesia (BNI)</option>
                                <option value="BRI" {{ old('bank_name') == 'BRI' ? 'selected' : '' }}>Bank Rakyat Indonesia (BRI)</option>
                                <option value="Mandiri" {{ old('bank_name') == 'Mandiri' ? 'selected' : '' }}>Bank Mandiri</option>
                                <option value="CIMB" {{ old('bank_name') == 'CIMB' ? 'selected' : '' }}>CIMB Niaga</option>
                                <option value="BSI" {{ old('bank_name') == 'BSI' ? 'selected' : '' }}>Bank Syariah Indonesia (BSI)</option>
                                <option value="Permata" {{ old('bank_name') == 'Permata' ? 'selected' : '' }}>Bank Permata</option>
                                <option value="Danamon" {{ old('bank_name') == 'Danamon' ? 'selected' : '' }}>Bank Danamon</option>
                                <option value="Lainnya" {{ old('bank_name') == 'Lainnya' ? 'selected' : '' }}>Bank Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label for="account_name" class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Pemilik Rekening <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="account_name" id="account_name" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Nama sesuai di buku tabungan/rekening" required
                                value="{{ old('account_name') }}">
                        </div>
                    </div>
                    <p class="text-xs text-blue-600 mt-3">
                        Informasi bank ini akan digunakan untuk verifikasi pembayaran Anda.
                    </p>
                </div>

                <!-- Jumlah Tiket -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-4">Detail Pemesanan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Tiket <span class="text-red-600">*</span></label>
                            <select name="quantity" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                @for($i = 1; $i <= min(10, $ticket->available_seats); $i++)
                                    <option value="{{ $i }}">{{ $i }} {{ $i == 1 ? 'tiket' : 'tiket' }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Total Harga</label>
                            <div class="text-2xl font-bold text-blue-600" id="total-price">
                                {{ format_rupiah($ticket->price) }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Price Breakdown -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="text-lg font-semibold mb-3">Rincian Harga</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span>Harga per tiket:</span>
                            <span>{{ format_rupiah($ticket->price) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Jumlah tiket:</span>
                            <span id="ticket-count">1</span>
                        </div>
                        <div class="border-t pt-2 flex justify-between font-semibold text-lg">
                            <span>Total:</span>
                            <span id="total-final">{{ format_rupiah($ticket->price) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="mb-6">
                    <label class="flex items-start">
                        <input type="checkbox" class="mt-1 mr-2" required>
                        <span class="text-sm text-gray-600">
                            Saya menyetujui syarat dan ketentuan yang berlaku. Data yang saya isi sudah benar dan dapat dipertanggungjawabkan.
                        </span>
                    </label>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-between">
                    <a href="{{ route('tickets.show', $ticket->id) }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-md hover:bg-gray-400 transition-colors font-medium">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition-colors font-medium">
                        Lanjutkan ke Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantitySelect = document.querySelector('select[name="quantity"]');
    const totalPriceElement = document.getElementById('total-price');
    const ticketCountElement = document.getElementById('ticket-count');
    const totalFinalElement = document.getElementById('total-final');
    const ticketPrice = {{ $ticket->price }};

    // Format Rupiah function
    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    if (quantitySelect) {
        quantitySelect.addEventListener('change', function() {
            const quantity = parseInt(this.value);
            const total = ticketPrice * quantity;
            
            totalPriceElement.textContent = formatRupiah(total);
            ticketCountElement.textContent = quantity;
            totalFinalElement.textContent = formatRupiah(total);
        });
    }
});
</script>
@endsection
