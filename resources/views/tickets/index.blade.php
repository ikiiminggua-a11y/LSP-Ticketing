@extends('layouts.app')

@section('title', 'Temukan Dunia, Satu Perjalanan pada Satu Waktu')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-600 min-h-[600px] flex items-center">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0,50 Q25,30 50,50 T100,50" stroke="white" stroke-width="0.5" fill="none"/>
            <path d="M0,60 Q25,40 50,60 T100,60" stroke="white" stroke-width="0.5" fill="none"/>
            <path d="M0,40 Q25,20 50,40 T100,40" stroke="white" stroke-width="0.5" fill="none"/>
        </svg>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
        <div class="text-center mb-12">
            <div class="inline-flex items-center bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
                <span class="text-blue-200 text-sm font-medium">✈️ TiketPesawat - Platform Booking Terpercaya</span>
            </div>
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
                Temukan Dunia,<br>
                <span class="text-blue-200">Satu Perjalanan pada Satu Waktu</span>
            </h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto">
                Jelajahi destinasi impian Anda dengan penerbangan terbaik dan harga terjangkau. 
                Pengalaman perjalanan yang tak terlupakan dimulai di sini.
            </p>
        </div>

        <!-- Search Form Modern -->
        <div class="bg-white rounded-2xl shadow-2xl p-6 md:p-8 max-w-4xl mx-auto">
            <form action="{{ route('tickets.search') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                    <div class="relative">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Dari</label>
                        <div class="relative">
                            <span class="absolute left-3 top-3 text-gray-400">📍</span>
                            <input type="text" name="origin" class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Jakarta (CGK)">
                        </div>
                    </div>
                    <div class="relative">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ke</label>
                        <div class="relative">
                            <span class="absolute left-3 top-3 text-gray-400">🎯</span>
                            <input type="text" name="destination" class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Bali (DPS)">
                        </div>
                    </div>
                    <div class="relative">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal</label>
                        <div class="relative">
                            <span class="absolute left-3 top-3 text-gray-400">📅</span>
                            <input type="date" name="departure_date" class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                    </div>
                    <div class="relative">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kelas</label>
                        <div class="relative">
                            <span class="absolute left-3 top-3 text-gray-400">✈️</span>
                            <select name="class_type" class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all appearance-none bg-white">
                                <option value="">Semua Kelas</option>
                                <option value="Ekonomi">Ekonomi</option>
                                <option value="Bisnis">Bisnis</option>
                                <option value="Eksekutif">Eksekutif</option>
                            </select>
                            <span class="absolute right-3 top-3 text-gray-400 pointer-events-none">▼</span>
                        </div>
                    </div>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 rounded-xl font-semibold text-lg hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    🔍 Cari Penerbangan
                </button>
            </form>
        </div>

        <!-- Stats -->
        <div class="flex justify-center gap-8 md:gap-16 mt-12 text-white">
            <div class="text-center">
                <p class="text-3xl md:text-4xl font-bold">50+</p>
                <p class="text-blue-200 text-sm">Maskapai</p>
            </div>
            <div class="text-center">
                <p class="text-3xl md:text-4xl font-bold">1000+</p>
                <p class="text-blue-200 text-sm">Rute</p>
            </div>
            <div class="text-center">
                <p class="text-3xl md:text-4xl font-bold">100K+</p>
                <p class="text-blue-200 text-sm">Pelanggan Puas</p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wide">Kenapa Memilih Kami</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Pengalaman Perjalanan Terbaik</h2>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Kami berkomitmen memberikan layanan terbaik untuk perjalanan Anda</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow text-center group">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-600 transition-colors">
                    <span class="text-3xl">💰</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Harga Terbaik</h3>
                <p class="text-gray-600">Jaminan harga termurah dengan berbagai promo menarik setiap hari</p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow text-center group">
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-green-600 transition-colors">
                    <span class="text-3xl">⚡</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Proses Cepat</h3>
                <p class="text-gray-600">Booking tiket hanya dalam hitungan menit, konfirmasi instan</p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow text-center group">
                <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-purple-600 transition-colors">
                    <span class="text-3xl">🛡️</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Aman & Terpercaya</h3>
                <p class="text-gray-600">Sistem pembayaran aman dengan garansi uang kembali</p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow text-center group">
                <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-orange-600 transition-colors">
                    <span class="text-3xl">🎯</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">24/7 Support</h3>
                <p class="text-gray-600">Customer service siap membantu kapan saja Anda butuhkan</p>
            </div>
        </div>
    </div>
</section>

<!-- Popular Destinations -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12">
            <div>
                <span class="text-blue-600 font-semibold text-sm uppercase tracking-wide">Destinasi Populer</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Jelajahi Tempat Favorit</h2>
            </div>
            <a href="#flights" class="hidden md:flex items-center text-blue-600 font-semibold hover:text-blue-700 transition-colors">
                Lihat Semua <span class="ml-2">→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="group relative overflow-hidden rounded-2xl aspect-[4/5] cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent z-10"></div>
                <div class="absolute inset-0 bg-blue-600 group-hover:scale-110 transition-transform duration-500"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 z-20">
                    <p class="text-white/80 text-sm mb-1">Indonesia</p>
                    <h3 class="text-2xl font-bold text-white">Bali</h3>
                    <p class="text-white/80 text-sm mt-2">Mulai dari Rp 850.000</p>
                </div>
            </div>
            <div class="group relative overflow-hidden rounded-2xl aspect-[4/5] cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent z-10"></div>
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-500 to-teal-600 group-hover:scale-110 transition-transform duration-500"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 z-20">
                    <p class="text-white/80 text-sm mb-1">Indonesia</p>
                    <h3 class="text-2xl font-bold text-white">Jakarta</h3>
                    <p class="text-white/80 text-sm mt-2">Mulai dari Rp 450.000</p>
                </div>
            </div>
            <div class="group relative overflow-hidden rounded-2xl aspect-[4/5] cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent z-10"></div>
                <div class="absolute inset-0 bg-gradient-to-br from-orange-500 to-red-600 group-hover:scale-110 transition-transform duration-500"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 z-20">
                    <p class="text-white/80 text-sm mb-1">Indonesia</p>
                    <h3 class="text-2xl font-bold text-white">Yogyakarta</h3>
                    <p class="text-white/80 text-sm mt-2">Mulai dari Rp 600.000</p>
                </div>
            </div>
            <div class="group relative overflow-hidden rounded-2xl aspect-[4/5] cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent z-10"></div>
                <div class="absolute inset-0 bg-gradient-to-br from-purple-500 to-pink-600 group-hover:scale-110 transition-transform duration-500"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 z-20">
                    <p class="text-white/80 text-sm mb-1">Singapura</p>
                    <h3 class="text-2xl font-bold text-white">Singapura</h3>
                    <p class="text-white/80 text-sm mt-2">Mulai dari Rp 1.200.000</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Available Flights Section -->
<section id="flights" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wide">Penerbangan Tersedia</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Temukan Penerbangan Terbaik</h2>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Pilih dari berbagai penerbangan dengan harga terbaik</p>
        </div>

        <!-- Flight Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($tickets as $ticket)
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
                    <!-- Airline Header -->
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-4">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-2">
                                <span class="text-2xl">✈️</span>
                                <span class="text-white font-semibold">{{ $ticket->airline }}</span>
                            </div>
                            <span class="bg-white/20 text-white text-xs px-3 py-1 rounded-full backdrop-blur-sm">{{ $ticket->class_type }}</span>
                        </div>
                        <p class="text-blue-100 text-sm mt-1">{{ $ticket->flight_number }}</p>
                    </div>
                    
                    <div class="p-6">
                        <!-- Route -->
                        <div class="flex items-center justify-between mb-6">
                            <div class="text-center">
                                <p class="text-2xl font-bold text-gray-900">{{ $ticket->origin }}</p>
                                <p class="text-sm text-gray-500">{{ $ticket->departure_time->format('H:i') }}</p>
                            </div>
                            <div class="flex-1 px-4">
                                <div class="flex items-center">
                                    <div class="flex-1 border-t-2 border-dashed border-gray-300"></div>
                                    <span class="mx-2 text-gray-400">✈️</span>
                                    <div class="flex-1 border-t-2 border-dashed border-gray-300"></div>
                                </div>
                                <p class="text-xs text-center text-gray-400 mt-1">{{ $ticket->departure_time->format('d M') }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-gray-900">{{ $ticket->destination }}</p>
                                <p class="text-sm text-gray-500">{{ $ticket->arrival_time->format('H:i') }}</p>
                            </div>
                        </div>
                        
                        <!-- Price & Action -->
                        <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                            <div>
                                <p class="text-3xl font-bold text-blue-600">{{ format_rupiah($ticket->price) }}</p>
                                <p class="text-sm text-gray-500">{{ $ticket->available_seats }} kursi tersisa</p>
                            </div>
                            <a href="{{ route('tickets.show', $ticket->id) }}" class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition-colors font-semibold shadow-lg hover:shadow-xl">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <div class="text-6xl mb-4">✈️</div>
                    <p class="text-gray-500 text-xl">Tidak ada penerbangan yang tersedia saat ini.</p>
                    <p class="text-gray-400 mt-2">Coba cari dengan kriteria yang berbeda</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($tickets->hasPages())
            <div class="mt-12 flex justify-center">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wide">Testimonial</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Apa Kata Pelanggan Kami</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-gray-50 rounded-2xl p-8 relative">
                <div class="absolute -top-4 left-8">
                    <span class="text-5xl text-blue-600">"</span>
                </div>
                <p class="text-gray-700 mb-6 pt-4">Pelayanan sangat memuaskan! Proses booking cepat dan mudah. Harga juga sangat bersaing. Pasti akan booking lagi!</p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">A</div>
                    <div>
                        <p class="font-semibold text-gray-900">Ahmad Rizky</p>
                        <p class="text-sm text-gray-500">Jakarta</p>
                    </div>
                </div>
                <div class="flex gap-1 mt-4 text-yellow-400">
                    ⭐⭐⭐⭐⭐
                </div>
            </div>
            <div class="bg-gray-50 rounded-2xl p-8 relative">
                <div class="absolute -top-4 left-8">
                    <span class="text-5xl text-blue-600">"</span>
                </div>
                <p class="text-gray-700 mb-6 pt-4">Sangat puas dengan layanan TiketPesawat. Customer service responsif dan membantu saat ada masalah dengan jadwal penerbangan.</p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">S</div>
                    <div>
                        <p class="font-semibold text-gray-900">Siti Nurhaliza</p>
                        <p class="text-sm text-gray-500">Bandung</p>
                    </div>
                </div>
                <div class="flex gap-1 mt-4 text-yellow-400">
                    ⭐⭐⭐⭐⭐
                </div>
            </div>
            <div class="bg-gray-50 rounded-2xl p-8 relative">
                <div class="absolute -top-4 left-8">
                    <span class="text-5xl text-blue-600">"</span>
                </div>
                <p class="text-gray-700 mb-6 pt-4">Fitur lengkap dan mudah digunakan. Saya bisa mendapatkan harga terbaik untuk penerbangan ke Bali. Highly recommended!</p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center text-white font-bold">B</div>
                    <div>
                        <p class="font-semibold text-gray-900">Budi Santoso</p>
                        <p class="text-sm text-gray-500">Surabaya</p>
                    </div>
                </div>
                <div class="flex gap-1 mt-4 text-yellow-400">
                    ⭐⭐⭐⭐⭐
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-blue-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Siap Untuk Perjalanan Anda?</h2>
        <p class="text-xl text-blue-100 mb-8">Dapatkan harga terbaik dan pengalaman booking yang menyenangkan</p>
        <a href="#flights" class="inline-flex items-center bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold text-lg hover:bg-gray-100 transition-colors shadow-lg">
            Jelajahi Penerbangan <span class="ml-2">→</span>
        </a>
    </div>
</section>
@endsection
