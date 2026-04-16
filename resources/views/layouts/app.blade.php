<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pemesanan Tiket Pesawat')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-md text-gray-800 shadow-sm fixed w-full z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <span class="text-2xl">✈️</span>
                        <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">TiketPesawat</span>
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Beranda</a>
                    <a href="{{ route('tickets.index') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Penerbangan</a>
                    
                    @guest
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-5 py-2 rounded-full font-medium hover:bg-blue-700 transition-colors shadow-md hover:shadow-lg">
                            Daftar
                        </a>
                    @else
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Dashboard Admin</a>
                        @else
                            <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Pesanan Saya</a>
                            <a href="{{ route('transactions.index') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Transaksi</a>
                        @endif
                        <div class="flex items-center space-x-3">
                            <span class="text-gray-600 font-medium">{{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-gray-100 text-gray-600 px-4 py-2 rounded-full font-medium hover:bg-red-50 hover:text-red-600 transition-colors">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @endguest
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button type="button" class="text-gray-600 hover:text-blue-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Spacer for fixed navbar -->
    <div class="h-16"></div>

    <!-- Flash Messages -->
    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 mx-auto max-w-7xl mt-4 rounded-r">
            <div class="flex items-center">
                <span class="mr-2">⚠️</span>
                {{ session('error') }}
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 mx-auto max-w-7xl mt-4 rounded-r">
            <div class="flex items-center">
                <span class="mr-2">✅</span>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <!-- Modern Footer -->
    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand -->
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="text-2xl">✈️</span>
                        <span class="text-xl font-bold">TiketPesawat</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Platform pemesanan tiket pesawat terpercaya di Indonesia. Temukan penerbangan terbaik dengan harga terjangkau.
                    </p>
                    <div class="flex space-x-4 mt-6">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                            <span class="text-sm">FB</span>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-400 transition-colors">
                            <span class="text-sm">TW</span>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-600 transition-colors">
                            <span class="text-sm">IG</span>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Menu Cepat</h3>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('tickets.index') }}" class="hover:text-white transition-colors">Cari Tiket</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Promo</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Destinasi Populer</a></li>
                    </ul>
                </div>
                
                <!-- Support -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Bantuan</h3>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Cara Booking</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Newsletter</h3>
                    <p class="text-gray-400 text-sm mb-4">Dapatkan promo dan penawaran terbaik langsung di inbox Anda.</p>
                    <form class="flex gap-2">
                        <input type="email" placeholder="Email Anda" class="flex-1 bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            Kirim
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Bottom Bar -->
            <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">&copy; 2026 TiketPesawat. Semua hak dilindungi.</p>
                <div class="flex items-center space-x-4 mt-4 md:mt-0 text-gray-400 text-sm">
                    <span>🇮🇩 Bahasa Indonesia</span>
                    <span>Rupiah (IDR)</span>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
