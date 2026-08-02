<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VELOCITY - Premium Footwear E-Commerce')</title>
    <meta name="description" content="VELOCITY - Kinetic Luxury Footwear Platform. Experience ultimate speed, style, and high-performance sneakers.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0A0A0A] text-gray-100 antialiased min-h-screen flex flex-col justify-between selection:bg-[#FF6A00] selection:text-white" x-data="{ mobileMenu: false, cartOpen: false, searchOpen: false }">

    <!-- Announcement Bar -->
    <div class="bg-gradient-to-r from-[#FF6A00] to-[#FF9000] text-black text-xs font-extrabold py-2 px-4 text-center tracking-wider uppercase flex items-center justify-center gap-3">
        <span>⚡ KINETIC LAUNCH SALE: GUNAKAN VOUCHER <strong class="underline decoration-black">VELOCITY10</strong> UNTUK DISKON 10%</span>
        <span class="hidden md:inline-block">• BEBAS ONGKIR SE-INDONESIA</span>
    </div>

    <!-- Sticky Navigation Bar -->
    <header class="sticky top-0 z-40 w-full bg-kinetic-glass border-b border-white/10 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-2xl bg-[#FF6A00] flex items-center justify-center font-black text-black text-xl shadow-[0_0_20px_rgba(255,106,0,0.5)] group-hover:scale-105 transition-transform">
                        V
                    </div>
                    <div class="flex flex-col">
                        <span class="text-2xl font-black tracking-tighter text-white group-hover:text-[#FF6A00] transition-colors">VELOCITY<span class="text-[#FF6A00]">.</span></span>
                        <span class="text-[9px] tracking-[0.25em] font-semibold text-gray-400 uppercase -mt-1">Kinetic Luxury</span>
                    </div>
                </a>

                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center space-x-8 font-semibold text-sm">
                    <a href="{{ route('home') }}" class="hover:text-[#FF6A00] transition-colors {{ request()->routeIs('home') ? 'text-[#FF6A00]' : 'text-gray-300' }}">Beranda</a>
                    <a href="{{ route('products.index') }}" class="hover:text-[#FF6A00] transition-colors {{ request()->routeIs('products.*') ? 'text-[#FF6A00]' : 'text-gray-300' }}">Katalog Sepatu</a>
                    <a href="{{ route('products.index', ['category' => 'running-speed']) }}" class="text-gray-400 hover:text-white transition-colors">Running</a>
                    <a href="{{ route('products.index', ['category' => 'basketball-kinetic']) }}" class="text-gray-400 hover:text-white transition-colors">Basketball</a>
                    <a href="{{ route('products.index', ['category' => 'limited-edition-apex']) }}" class="text-[#FF6A00] font-bold hover:underline flex items-center gap-1">
                        <span>Apex Limited</span>
                        <span class="bg-[#FF6A00]/20 text-[#FF6A00] text-[10px] px-1.5 py-0.5 rounded-full border border-[#FF6A00]/30">HOT</span>
                    </a>
                </nav>

                <!-- Actions (Search, Cart, Profile) -->
                <div class="flex items-center space-x-4">

                    <!-- Search Trigger -->
                    <button @click="searchOpen = true" class="p-2.5 text-gray-300 hover:text-[#FF6A00] hover:bg-white/5 rounded-xl transition-all" title="Cari Sepatu">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </button>

                    <!-- Cart Drawer Button -->
                    @php
                        $cartCount = array_sum(array_map(fn ($item) => $item['quantity'] ?? 0, session('cart', [])));
                    @endphp
                    <a href="{{ route('cart.index') }}" class="relative p-2.5 text-gray-300 hover:text-[#FF6A00] hover:bg-white/5 rounded-xl transition-all flex items-center gap-2" title="Keranjang Belanja">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                        @if($cartCount > 0)
                            <span id="cart-count-badge" class="absolute -top-1 -right-1 bg-[#FF6A00] text-black font-black text-xs w-5 h-5 rounded-full flex items-center justify-center shadow-[0_0_10px_rgba(255,106,0,0.8)]">
                                {{ $cartCount }}
                            </span>
                        @else
                            <span id="cart-count-badge" class="absolute -top-1 -right-1 bg-[#FF6A00] text-black font-black text-xs w-5 h-5 rounded-full flex items-center justify-center shadow-[0_0_10px_rgba(255,106,0,0.8)] hidden">
                                0
                            </span>
                        @endif
                    </a>

                    <!-- User Account Dropdown -->
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-2 p-1.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 transition-all">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#FF6A00] to-yellow-400 text-black font-bold flex items-center justify-center text-sm">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden md:inline-block font-semibold text-xs text-gray-200 max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400"></i>
                            </button>

                            <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-3 w-56 bg-[#121214] border border-white/10 rounded-2xl shadow-2xl p-2 z-50">
                                <div class="px-3 py-2 border-b border-white/10 mb-1">
                                    <p class="text-xs font-bold text-white">{{ auth()->user()->name }}</p>
                                    <p class="text-[11px] text-gray-400 truncate">{{ auth()->user()->email }}</p>
                                    <span class="mt-1 inline-block text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-[#FF6A00]/20 text-[#FF6A00]">
                                        {{ auth()->user()->role }}
                                    </span>
                                </div>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-gray-200 hover:text-[#FF6A00] hover:bg-white/5 rounded-xl transition-all">
                                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#FF6A00]"></i> Admin Dashboard
                                    </a>
                                @endif
                                <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-gray-200 hover:text-[#FF6A00] hover:bg-white/5 rounded-xl transition-all">
                                    <i data-lucide="user" class="w-4 h-4 text-blue-400"></i> Dashboard Akun
                                </a>
                                <a href="{{ route('customer.profile') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-gray-200 hover:text-[#FF6A00] hover:bg-white/5 rounded-xl transition-all">
                                    <i data-lucide="map-pinned" class="w-4 h-4 text-amber-400"></i> Alamat & Profil
                                </a>
                                <a href="{{ route('customer.orders') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-gray-200 hover:text-[#FF6A00] hover:bg-white/5 rounded-xl transition-all">
                                    <i data-lucide="package" class="w-4 h-4 text-green-400"></i> Pesanan Saya
                                </a>
                                <div class="border-t border-white/10 my-1"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-rose-400 hover:bg-rose-500/10 rounded-xl transition-all">
                                        <i data-lucide="log-out" class="w-4 h-4"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-2 text-xs font-extrabold uppercase text-white bg-white/10 hover:bg-white/20 border border-white/15 px-4 py-2.5 rounded-xl transition-all">
                            <i data-lucide="log-in" class="w-4 h-4 text-[#FF6A00]"></i> Masuk
                        </a>
                    @endauth

                    <!-- Mobile Hamburger -->
                    <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 text-gray-300 hover:text-white">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div x-show="mobileMenu" x-transition class="md:hidden bg-[#121214] border-b border-white/10 px-4 pt-3 pb-6 space-y-3">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-xl text-base font-semibold text-gray-200 hover:bg-white/5">Beranda</a>
            <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded-xl text-base font-semibold text-gray-200 hover:bg-white/5">Katalog Sepatu</a>
            <a href="{{ route('products.index', ['category' => 'running-speed']) }}" class="block px-3 py-2 rounded-xl text-sm font-medium text-gray-400 hover:text-white">Running</a>
            <a href="{{ route('products.index', ['category' => 'basketball-kinetic']) }}" class="block px-3 py-2 rounded-xl text-sm font-medium text-gray-400 hover:text-white">Basketball</a>
        </div>
    </header>

    <!-- Global Alert Banners -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-green-500/20 border border-green-500/50 text-green-300 px-4 py-3 rounded-2xl flex items-center justify-between text-sm font-semibold shadow-lg">
                <div class="flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-green-400"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-white">&times;</button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-rose-500/20 border border-rose-500/50 text-rose-300 px-4 py-3 rounded-2xl flex items-center justify-between text-sm font-semibold shadow-lg">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-400"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-white">&times;</button>
            </div>
        </div>
    @endif

    <!-- Main Content Body -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Quick Live Search Modal -->
    <div x-show="searchOpen" x-transition class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-start justify-center pt-20 px-4" style="display: none;">
        <div @click.away="searchOpen = false" class="bg-[#121214] border border-white/10 rounded-3xl w-full max-w-2xl overflow-hidden shadow-2xl p-6">
            <div class="flex items-center justify-between border-b border-white/10 pb-4 mb-4">
                <h3 class="font-extrabold text-lg text-white flex items-center gap-2">
                    <i data-lucide="search" class="w-5 h-5 text-[#FF6A00]"></i> Cari Sepatu Velocity
                </h3>
                <button @click="searchOpen = false" class="p-2 text-gray-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form action="{{ route('products.index') }}" method="GET" class="flex gap-3">
                <input type="text" name="q" placeholder="Contoh: Nike Air Max, Carbon 4D..." class="flex-1 bg-white/5 border border-white/15 rounded-2xl px-5 py-3.5 text-white placeholder-gray-500 focus:outline-none focus:border-[#FF6A00] transition-colors">
                <button type="submit" class="kinetic-btn">Cari</button>
            </form>
            <div class="mt-4 flex items-center gap-2 text-xs text-gray-400">
                <span class="font-bold">Populer:</span>
                <a href="{{ route('products.index', ['q' => 'Nike']) }}" class="hover:text-[#FF6A00] bg-white/5 px-2.5 py-1 rounded-lg">Nike Air Max</a>
                <a href="{{ route('products.index', ['q' => 'Adidas']) }}" class="hover:text-[#FF6A00] bg-white/5 px-2.5 py-1 rounded-lg">Adidas 4D</a>
                <a href="{{ route('products.index', ['q' => 'Jordan']) }}" class="hover:text-[#FF6A00] bg-white/5 px-2.5 py-1 rounded-lg">Jordan High</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-[#050505] border-t border-white/10 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">

                <!-- Col 1: Brand Info -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#FF6A00] text-black font-black flex items-center justify-center text-lg">V</div>
                        <span class="text-xl font-black text-white tracking-tighter">VELOCITY<span class="text-[#FF6A00]">.</span></span>
                    </div>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        Platform e-commerce sepatu olahraga & lifestyle kinetic luxury nomor 1 di Indonesia. Menggabungkan kecepatan, fungsionalitas tingkat tinggi, dan desain visual futuristik.
                    </p>
                    <div class="flex space-x-3 text-gray-400 pt-2">
                        <a href="#" class="w-9 h-9 rounded-xl bg-white/5 flex items-center justify-center hover:bg-[#FF6A00] hover:text-black transition-all"><i data-lucide="instagram" class="w-4 h-4"></i></a>
                        <a href="#" class="w-9 h-9 rounded-xl bg-white/5 flex items-center justify-center hover:bg-[#FF6A00] hover:text-black transition-all"><i data-lucide="youtube" class="w-4 h-4"></i></a>
                        <a href="#" class="w-9 h-9 rounded-xl bg-white/5 flex items-center justify-center hover:bg-[#FF6A00] hover:text-black transition-all"><i data-lucide="twitter" class="w-4 h-4"></i></a>
                    </div>
                </div>

                <!-- Col 2: Navigations -->
                <div>
                    <h4 class="text-xs font-black uppercase text-white tracking-widest mb-4">Navigasi Utama</h4>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-[#FF6A00] transition-colors">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-[#FF6A00] transition-colors">Katalog Semua Sepatu</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'running-speed']) }}" class="hover:text-[#FF6A00] transition-colors">Running & Speed</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'limited-edition-apex']) }}" class="hover:text-[#FF6A00] transition-colors">Apex Limited Edition</a></li>
                    </ul>
                </div>

                <!-- Col 3: Customer Service -->
                <div>
                    <h4 class="text-xs font-black uppercase text-white tracking-widest mb-4">Layanan Pelanggan</h4>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li><a href="#" class="hover:text-[#FF6A00] transition-colors">Cek Resi & Status Pesanan</a></li>
                        <li><a href="#" class="hover:text-[#FF6A00] transition-colors">Kebijakan Pengembalian 30 Hari</a></li>
                        <li><a href="#" class="hover:text-[#FF6A00] transition-colors">Garansi Keaslian 100%</a></li>
                        <li><a href="#" class="hover:text-[#FF6A00] transition-colors">Panduan Ukuran Sepatu (Size Chart)</a></li>
                    </ul>
                </div>

                <!-- Col 4: Payment Partners & Newsletter -->
                <div>
                    <h4 class="text-xs font-black uppercase text-white tracking-widest mb-4">Metode Pembayaran</h4>
                    <p class="text-xs text-gray-400 mb-3">Terintegrasi Midtrans Snap API (Instant Verification):</p>
                    <div class="flex flex-wrap gap-2 text-xs font-bold text-gray-300">
                        <span class="bg-white/10 px-2.5 py-1 rounded-lg">QRIS</span>
                        <span class="bg-white/10 px-2.5 py-1 rounded-lg">BCA VA</span>
                        <span class="bg-white/10 px-2.5 py-1 rounded-lg">Mandiri</span>
                        <span class="bg-white/10 px-2.5 py-1 rounded-lg">GoPay</span>
                        <span class="bg-white/10 px-2.5 py-1 rounded-lg">ShopeePay</span>
                    </div>
                </div>

            </div>

            <div class="border-t border-white/10 mt-12 pt-8 flex flex-col md:flex-row items-center justify-between text-xs text-gray-500 gap-4">
                <p>&copy; {{ date('Y') }} VELOCITY Inc. Engineered with Kinetic Luxury Aesthetic.</p>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-gray-300">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-gray-300">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
