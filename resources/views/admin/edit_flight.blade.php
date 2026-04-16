@extends('layouts.app')

@section('title', 'Edit Penerbangan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Penerbangan</h1>
        <p class="text-gray-600 mt-2">Perbarui data penerbangan {{ $ticket->flight_number }}</p>
    </div>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6">
            <h2 class="text-xl font-bold">Formulir Edit Penerbangan</h2>
            <p class="text-blue-100 mt-1">Perbarui data penerbangan yang ada</p>
        </div>

        <div class="p-6">
            <form action="{{ route('admin.tickets.update', $ticket->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kode Penerbangan -->
                    <div>
                        <label for="flight_number" class="block text-sm font-medium text-gray-700 mb-1">Kode Penerbangan *</label>
                        <input type="text" id="flight_number" name="flight_number" required
                               value="{{ old('flight_number', $ticket->flight_number) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: GA123">
                        @error('flight_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Maskapai -->
                    <div>
                        <label for="airline" class="block text-sm font-medium text-gray-700 mb-1">Maskapai *</label>
                        <select id="airline" name="airline" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Maskapai</option>
                            <option value="Garuda Indonesia" {{ old('airline', $ticket->airline) == 'Garuda Indonesia' ? 'selected' : '' }}>Garuda Indonesia</option>
                            <option value="Citilink" {{ old('airline', $ticket->airline) == 'Citilink' ? 'selected' : '' }}>Citilink</option>
                            <option value="Batik Air" {{ old('airline', $ticket->airline) == 'Batik Air' ? 'selected' : '' }}>Batik Air</option>
                            <option value="Lion Air" {{ old('airline', $ticket->airline) == 'Lion Air' ? 'selected' : '' }}>Lion Air</option>
                            <option value="Sriwijaya Air" {{ old('airline', $ticket->airline) == 'Sriwijaya Air' ? 'selected' : '' }}>Sriwijaya Air</option>
                            <option value="Wings Air" {{ old('airline', $ticket->airline) == 'Wings Air' ? 'selected' : '' }}>Wings Air</option>
                            <option value="AirAsia Indonesia" {{ old('airline', $ticket->airline) == 'AirAsia Indonesia' ? 'selected' : '' }}>AirAsia Indonesia</option>
                            <option value="Singapore Airlines" {{ old('airline', $ticket->airline) == 'Singapore Airlines' ? 'selected' : '' }}>Singapore Airlines</option>
                            <option value="Emirates" {{ old('airline', $ticket->airline) == 'Emirates' ? 'selected' : '' }}>Emirates</option>
                            <option value="Qatar Airways" {{ old('airline', $ticket->airline) == 'Qatar Airways' ? 'selected' : '' }}>Qatar Airways</option>
                        </select>
                        @error('airline')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kota Asal -->
                    <div>
                        <label for="origin" class="block text-sm font-medium text-gray-700 mb-1">Kota Asal *</label>
                        <input type="text" id="origin" name="origin" required
                               value="{{ old('origin', $ticket->origin) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: Jakarta (CGK)">
                        @error('origin')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kota Tujuan -->
                    <div>
                        <label for="destination" class="block text-sm font-medium text-gray-700 mb-1">Kota Tujuan *</label>
                        <input type="text" id="destination" name="destination" required
                               value="{{ old('destination', $ticket->destination) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: Bali (DPS)">
                        @error('destination')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Waktu Berangkat -->
                    <div>
                        <label for="departure_time" class="block text-sm font-medium text-gray-700 mb-1">Waktu Berangkat *</label>
                        <input type="datetime-local" id="departure_time" name="departure_time" required
                               value="{{ old('departure_time', $ticket->departure_time->format('Y-m-d\TH:i')) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('departure_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Waktu Tiba -->
                    <div>
                        <label for="arrival_time" class="block text-sm font-medium text-gray-700 mb-1">Waktu Tiba *</label>
                        <input type="datetime-local" id="arrival_time" name="arrival_time" required
                               value="{{ old('arrival_time', $ticket->arrival_time->format('Y-m-d\TH:i')) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('arrival_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Harga -->
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) *</label>
                        <input type="number" id="price" name="price" required min="0" step="1000"
                               value="{{ old('price', $ticket->price) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: 1500000">
                        @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kelas -->
                    <div>
                        <label for="class_type" class="block text-sm font-medium text-gray-700 mb-1">Kelas *</label>
                        <select id="class_type" name="class_type" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Kelas</option>
                            <option value="Ekonomi" {{ old('class_type', $ticket->class_type) == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                            <option value="Bisnis" {{ old('class_type', $ticket->class_type) == 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                            <option value="Eksekutif" {{ old('class_type', $ticket->class_type) == 'Eksekutif' ? 'selected' : '' }}>Eksekutif</option>
                        </select>
                        @error('class_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jumlah Kursi Tersedia -->
                    <div class="md:col-span-2">
                        <label for="available_seats" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Kursi Tersedia *</label>
                        <input type="number" id="available_seats" name="available_seats" required min="1" max="500"
                               value="{{ old('available_seats', $ticket->available_seats) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: 180">
                        @error('available_seats')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-between mt-8 pt-6 border-t">
                    <a href="{{ route('admin.tickets') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-md hover:bg-gray-400 transition-colors font-medium">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition-colors font-medium">
                        Update Penerbangan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const departureInput = document.getElementById('departure_time');
    const arrivalInput = document.getElementById('arrival_time');
    
    // Update arrival minimum time when departure changes
    if (departureInput && arrivalInput) {
        departureInput.addEventListener('change', function() {
            arrivalInput.min = this.value;
            if (arrivalInput.value && arrivalInput.value <= this.value) {
                // Set arrival to 2 hours after departure
                const departure = new Date(this.value);
                departure.setHours(departure.getHours() + 2);
                arrivalInput.value = departure.toISOString().slice(0, 16);
            }
        });
    }
});
</script>
@endsection
