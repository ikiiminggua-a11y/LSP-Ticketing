@extends('layouts.app')

@section('title', 'Kelola Penerbangan')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Kelola Penerbangan</h1>
            <p class="text-gray-600 mt-2">Kelola semua jadwal penerbangan dalam sistem</p>
        </div>
        <a href="{{ route('admin.tickets.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition-colors font-medium">
            + Tambah Penerbangan
        </a>
    </div>

    @forelse($tickets as $ticket)
        <div class="bg-white rounded-lg shadow-md mb-6 overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $ticket->airline }}</h3>
                        <p class="text-sm text-gray-600">Penerbangan {{ $ticket->flight_number }}</p>
                        <p class="text-xs text-gray-500 mt-1">Dibuat pada {{ $ticket->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                            {{ $ticket->class_type }}
                        </span>
                        <p class="text-lg font-bold text-blue-600 mt-2">{{ format_rupiah($ticket->price) }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm mb-4">
                    <div>
                        <p class="text-gray-500">Rute</p>
                        <p class="font-medium">{{ $ticket->origin }} &rarr; {{ $ticket->destination }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Keberangkatan</p>
                        <p class="font-medium">{{ $ticket->departure_time->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Kedatangan</p>
                        <p class="font-medium">{{ $ticket->arrival_time->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Kursi Tersedia</p>
                        <p class="font-medium {{ $ticket->available_seats <= 10 ? 'text-red-600' : 'text-green-600' }}">
                            {{ $ticket->available_seats }} kursi
                        </p>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-4 border-t">
                    <div class="text-sm text-gray-600">
                        <p>Status: 
                            @if($ticket->available_seats > 0)
                                <span class="text-green-600 font-medium">Tersedia</span>
                            @else
                                <span class="text-red-600 font-medium">Penuh</span>
                            @endif
                        </p>
                        <p class="text-xs mt-1">Total pesanan: {{ $ticket->orders->count() }}</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.tickets.edit', $ticket->id) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700 transition-colors text-sm">
                            Edit
                        </a>
                        @if($ticket->orders->count() == 0)
                            <form action="{{ route('admin.tickets.delete', $ticket->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus penerbangan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors text-sm">
                                    Hapus
                                </button>
                            </form>
                        @else
                            <button disabled class="bg-gray-400 text-gray-300 px-4 py-2 rounded-md text-sm cursor-not-allowed" title="Tidak dapat menghapus penerbangan yang memiliki pesanan">
                                Hapus
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-12">
            <div class="text-gray-400 mb-4">
                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada penerbangan</h3>
            <p class="text-gray-500 mb-4">Belum ada jadwal penerbangan yang ditambahkan ke sistem.</p>
            <a href="{{ route('admin.tickets.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
                Tambah Penerbangan Pertama
            </a>
        </div>
    @endforelse

    <!-- Pagination -->
    @if($tickets->hasPages())
        <div class="mt-8">
            {{ $tickets->links() }}
        </div>
    @endif
</div>
@endsection
