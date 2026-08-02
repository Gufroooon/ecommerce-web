<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'VELOCITY Admin Control Panel')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#070709] text-gray-100 antialiased min-h-screen flex" x-data="{ sidebarOpen: true }">

    <!-- Admin Sidebar -->
    <aside class="w-64 bg-[#101114] border-r border-white/10 flex flex-col justify-between shrink-0 transition-all duration-300">
        <div>
            <!-- Admin Brand Logo -->
            <div class="h-20 px-6 flex items-center gap-3 border-b border-white/10">
                <div class="w-9 h-9 rounded-xl bg-[#FF6A00] text-black font-black flex items-center justify-center text-lg shadow-[0_0_15px_rgba(255,106,0,0.5)]">
                    V
                </div>
                <div>
                    <h1 class="font-black text-white text-lg tracking-tight">VELOCITY<span class="text-[#FF6A00]">.</span></h1>
                    <span class="text-[10px] font-extrabold uppercase bg-[#FF6A00]/20 text-[#FF6A00] px-2 py-0.5 rounded-full">SaaS Admin</span>
                </div>
            </div>

            <!-- Navigation Items -->
            <nav class="p-4 space-y-1 text-xs font-semibold">
                <div class="text-[10px] uppercase font-black tracking-widest text-gray-500 px-3 py-2">Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-[#FF6A00] text-black font-extrabold shadow-lg shadow-[#FF6A00]/30' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard Analytics
                </a>
                <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all {{ request()->routeIs('admin.users') ? 'bg-[#FF6A00] text-black font-extrabold shadow-lg shadow-[#FF6A00]/30' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i data-lucide="users" class="w-4 h-4"></i> Data Akun User
                </a>

                <div class="text-[10px] uppercase font-black tracking-widest text-gray-500 px-3 py-2 pt-4">Katalog & Stok</div>
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all {{ request()->routeIs('admin.products.*') ? 'bg-[#FF6A00] text-black font-extrabold shadow-lg shadow-[#FF6A00]/30' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i data-lucide="box" class="w-4 h-4"></i> Kelola Sepatu
                </a>
                <a href="{{ route('admin.products.create') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all text-gray-400 hover:bg-white/5 hover:text-white">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah Sepatu Baru
                </a>

                <div class="text-[10px] uppercase font-black tracking-widest text-gray-500 px-3 py-2 pt-4">Transaksi & Promosi</div>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all {{ request()->routeIs('admin.orders.*') ? 'bg-[#FF6A00] text-black font-extrabold shadow-lg shadow-[#FF6A00]/30' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i data-lucide="shopping-cart" class="w-4 h-4"></i> Pesanan & Resi
                </a>
                <a href="{{ route('admin.vouchers.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all {{ request()->routeIs('admin.vouchers.*') ? 'bg-[#FF6A00] text-black font-extrabold shadow-lg shadow-[#FF6A00]/30' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i data-lucide="ticket" class="w-4 h-4"></i> Promo & Voucher
                </a>
            </nav>
        </div>

        <!-- Admin Profile Footer -->
        <div class="p-4 border-t border-white/10 bg-white/5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#FF6A00] text-black font-black flex items-center justify-center text-sm">
                        A
                    </div>
                    <div class="text-xs">
                        <p class="font-bold text-white leading-tight">Admin Velocity</p>
                        <a href="{{ route('home') }}" class="text-[10px] text-[#FF6A00] hover:underline">Lihat Toko Front</a>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="p-2 text-gray-400 hover:text-rose-400 rounded-lg hover:bg-rose-500/10">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="h-20 bg-[#101114] border-b border-white/10 px-8 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <h2 class="text-lg font-extrabold text-white">@yield('page_title', 'Dashboard Panel')</h2>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="kinetic-btn-outline text-xs py-2 px-4">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Lihat Tampilan Utama
                </a>
            </div>
        </header>

        <!-- Flash messages -->
        <div class="px-8 pt-6">
            @if(session('success'))
                <div class="bg-green-500/20 border border-green-500/50 text-green-300 px-4 py-3 rounded-2xl flex items-center justify-between text-sm font-semibold mb-4">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-rose-500/20 border border-rose-500/50 text-rose-300 px-4 py-3 rounded-2xl flex items-center justify-between text-sm font-semibold mb-4">
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif
        </div>

        <main class="p-8 flex-1 overflow-y-auto">
            @yield('content')
        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
