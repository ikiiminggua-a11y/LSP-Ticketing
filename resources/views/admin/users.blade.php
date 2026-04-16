@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Kelola Pengguna</h1>
        <p class="text-gray-600 mt-2">Kelola semua pengguna yang terdaftar dalam sistem</p>
    </div>

    @forelse($users as $user)
        <div class="bg-white rounded-lg shadow-md mb-6 overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $user->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $user->email }}</p>
                        <p class="text-xs text-gray-500 mt-1">Bergabung pada {{ $user->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium
                            @if($user->role === 'admin') bg-purple-100 text-purple-800
                            @else bg-blue-100 text-blue-800
                            @endif">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm mb-4">
                    <div>
                        <p class="text-gray-500">Total Pesanan</p>
                        <p class="font-medium">{{ $user->orders->count() }} pesanan</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Total Transaksi</p>
                        <p class="font-medium">{{ $user->transactions->count() }} transaksi</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Status Akun</p>
                        <p class="font-medium text-green-600">Aktif</p>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-4 border-t">
                    <div class="text-sm text-gray-600">
                        <p>Email terverifikasi: 
                            @if($user->email_verified_at)
                                <span class="text-green-600 font-medium">Ya</span>
                            @else
                                <span class="text-red-600 font-medium">Belum</span>
                            @endif
                        </p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors text-sm">
                            Lihat Detail
                        </a>
                        @if($user->role !== 'admin' && $user->id !== auth()->id())
                            <button class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors text-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada pengguna</h3>
            <p class="text-gray-500 mb-4">Belum ada pengguna yang terdaftar dalam sistem.</p>
        </div>
    @endforelse

    <!-- Pagination -->
    @if($users->hasPages())
        <div class="mt-8">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
