@extends('layouts.app')

@section('title', $ticket->flight_number . ' - Detail Penerbangan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Flight Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-2xl font-bold mb-2">{{ $ticket->airline }}</h1>
                    <p class="text-blue-100">Penerbangan {{ $ticket->flight_number }}</p>
                </div>
                <span class="bg-white text-blue-600 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $ticket->class_type }} Kelas
                </span>
            </div>
        </div>

        <!-- Flight Details -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <!-- Route -->
                <div>
                    <h2 class="text-lg font-semibold mb-4 text-gray-900">Informasi Rute</h2>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-blue-600 font-bold">A</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Keberangkatan</p>
                                <p class="font-semibold">{{ $ticket->origin }}</p>
                                <p class="text-sm text-gray-600">{{ $ticket->departure_time->format('l, F j, Y') }}</p>
                                <p class="text-lg font-medium">{{ $ticket->departure_time->format('H:i') }}</p>
                            </div>
                        </div>
                        
                        <div class="border-l-2 border-dashed border-gray-300 ml-6 h-8"></div>
                        
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <span class="text-green-600 font-bold">B</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Kedatangan</p>
                                <p class="font-semibold">{{ $ticket->destination }}</p>
                                <p class="text-sm text-gray-600">{{ $ticket->arrival_time->format('l, F j, Y') }}</p>
                                <p class="text-lg font-medium">{{ $ticket->arrival_time->format('H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Price & Availability -->
                <div>
                    <h2 class="text-lg font-semibold mb-4 text-gray-900">Harga & Ketersediaan</h2>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="mb-4">
                            <p class="text-sm text-gray-500 mb-1">Harga per tiket</p>
                            <p class="text-3xl font-bold text-blue-600">{{ format_rupiah($ticket->price) }}</p>
                        </div>
                        <div class="mb-4">
                            <p class="text-sm text-gray-500 mb-1">Kursi tersedia</p>
                            <p class="text-xl font-semibold {{ $ticket->available_seats <= 5 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $ticket->available_seats }} kursi
                            </p>
                            @if($ticket->available_seats <= 5)
                                <p class="text-xs text-red-600 mt-1">Hanya tersisa {{ $ticket->available_seats }} kursi!</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            @auth
                @if($ticket->available_seats > 0)
                    @if($errors->any())
                        <div class="px-6 pb-4">
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <div class="flex items-start">
                                    <span class="text-xl mr-3">❌</span>
                                    <div>
                                        <h4 class="font-semibold text-red-900">Terjadi Kesalahan!</h4>
                                        <ul class="text-sm text-red-800 mt-1 list-disc list-inside">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    <form action="{{ route('orders.store') }}" method="POST" class="border-t pt-6 px-6">
                        @csrf
                        <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                        
                        <!-- Data Diri Pemesan -->
                        <div class="mb-6 bg-gray-50 rounded-lg p-6 border border-gray-200">
                            <h3 class="text-lg font-semibold mb-4 flex items-center text-gray-900">
                                <span class="text-2xl mr-2">👤</span> Data Diri Anda
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="full_name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nama Lengkap <span class="text-red-600">*</span>
                                    </label>
                                    <input type="text" name="full_name" id="full_name" 
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="Nama sesuai KTP" required
                                        value="{{ old('full_name', Auth::user()->name ?? '') }}">
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nomor Telepon <span class="text-red-600">*</span>
                                    </label>
                                    <input type="tel" name="phone" id="phone" 
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="08123456789" required
                                        value="{{ old('phone') }}">
                                </div>
                                <div class="md:col-span-2">
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                        Email <span class="text-red-600">*</span>
                                    </label>
                                    <input type="email" name="email" id="email" 
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="email@example.com" required
                                        value="{{ old('email', Auth::user()->email ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <!-- Hidden quantity (always 1) -->
                        <input type="hidden" name="quantity" id="quantity" value="1">

                        <!-- Pemilihan Kursi -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold mb-4 flex items-center text-gray-900">
                                <span class="text-2xl mr-2">💺</span> Pilih Nomor Kursi
                            </h3>
                            
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                                <p class="text-sm text-yellow-800">
                                    <span class="font-bold">Pilihan kursi:</span> 1A, 1B, 2A, 2B, 3A, 3B, dst (Maks {{ min(10, $ticket->available_seats) }} kursi)
                                </p>
                            </div>

                            <div class="grid grid-cols-4 md:grid-cols-6 gap-2" id="seat-container">
                                @php
                                    $rows = min(10, ceil($ticket->available_seats / 4));
                                    $seatsPerRow = 4;
                                    $seatLetters = ['A', 'B', 'C', 'D'];
                                @endphp
                                @for($row = 1; $row <= $rows; $row++)
                                    @foreach($seatLetters as $letter)
                                        @php
                                            $seatNumber = $row . $letter;
                                            $isOccupied = rand(0, 3) === 0; // Simulasi kursi terisi (random)
                                        @endphp
                                        @if(($row - 1) * 4 + array_search($letter, $seatLetters) < $ticket->available_seats)
                                            <label class="relative cursor-pointer {{ $isOccupied ? 'opacity-50 cursor-not-allowed' : '' }}">
                                                <input type="checkbox" name="seats[]" value="{{ $seatNumber }}" 
                                                    class="peer sr-only" {{ $isOccupied ? 'disabled' : '' }}>
                                                <div class="w-full py-3 text-center border-2 rounded-lg transition-all
                                                    {{ $isOccupied ? 'bg-gray-200 border-gray-300 text-gray-400' : 'bg-white border-gray-300 hover:border-blue-400 peer-checked:bg-blue-600 peer-checked:border-blue-600 peer-checked:text-white' }}">
                                                    {{ $seatNumber }}
                                                </div>
                                                @if($isOccupied)
                                                    <div class="absolute inset-0 flex items-center justify-center">
                                                        <span class="text-red-500 text-xs font-bold">X</span>
                                                    </div>
                                                @endif
                                            </label>
                                        @endif
                                    @endforeach
                                @endfor
                            </div>
                            <p class="text-sm text-gray-600 mt-3">
                                <span id="selected-seats">0</span> kursi dipilih (Maksimal <strong>1 kursi</strong>)
                            </p>
                        </div>
                        
                        <!-- Total Harga -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold mb-3">Total Pembayaran</h3>
                            <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700">1 Tiket</span>
                                    <div class="text-2xl font-bold text-blue-600" id="total-price">
                                        {{ format_rupiah($ticket->price) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-blue-600 text-white px-6 py-4 rounded-lg hover:bg-blue-700 transition-colors font-semibold text-lg">
                            Lanjutkan ke Pembayaran
                        </button>
                    </form>
                @else
                    <div class="border-t pt-6">
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <p class="text-red-800 font-medium">Penerbangan ini sudah penuh</p>
                            <p class="text-red-600 text-sm mt-1">Tidak ada kursi tersedia untuk penerbangan ini.</p>
                        </div>
                    </div>
                @endif
            @else
                <div class="border-t pt-6">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <p class="text-blue-800 font-medium mb-2">Silakan masuk untuk memesan penerbangan ini</p>
                        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors text-sm">
                            Masuk untuk Melanjutkan
                        </a>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const seatCheckboxes = document.querySelectorAll('input[name="seats[]"]');
    const selectedSeatsElement = document.getElementById('selected-seats');

    function updateSelectedSeats() {
        const selected = document.querySelectorAll('input[name="seats[]"]:checked');
        selectedSeatsElement.textContent = selected.length;
    }

    // Event listener untuk checkbox kursi - hanya izinkan 1 kursi
    seatCheckboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            // Uncheck semua kursi lain jika memilih kursi baru
            if (this.checked) {
                seatCheckboxes.forEach(function(other) {
                    if (other !== checkbox) {
                        other.checked = false;
                    }
                });
            }
            updateSelectedSeats();
        });
    });

    // Validasi sebelum submit
    document.querySelector('form').addEventListener('submit', function(e) {
        const selected = document.querySelectorAll('input[name="seats[]"]:checked');
        
        if (selected.length === 0) {
            e.preventDefault();
            alert('Silakan pilih 1 nomor kursi');
            return false;
        }
        
        if (selected.length > 1) {
            e.preventDefault();
            alert('Anda hanya boleh memilih 1 kursi');
            return false;
        }
    });
});
</script>
@endsection
