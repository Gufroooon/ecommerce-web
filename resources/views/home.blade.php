@extends('layouts.app')

@section('title', 'VELOCITY - Kinetic Luxury Footwear E-Commerce')

@section('content')
    <!-- Hero Section -->
    <section class="relative overflow-hidden pt-12 pb-24 border-b border-white/10">
        <!-- Ambient Glowing Backdrops -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-[#FF6A00]/20 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute top-1/2 -right-40 w-[500px] h-[500px] bg-yellow-500/10 rounded-full blur-[180px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Left Content -->
                <div class="lg:col-span-7 space-y-6 text-left">
                    <div class="inline-flex items-center gap-2 bg-[#FF6A00]/10 border border-[#FF6A00]/30 px-3.5 py-1.5 rounded-full text-xs font-extrabold text-[#FF6A00] tracking-wider uppercase">
                        <span class="w-2 h-2 rounded-full bg-[#FF6A00] animate-ping"></span>
                        <span>Next-Gen Kinetic Footwear 2026</span>
                    </div>

                    <h1 class="text-4xl sm:text-6xl font-black text-white tracking-tighter leading-[1.05]">
                        PERFORMANCE MEETS <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#FF6A00] via-yellow-400 to-orange-500">KINETIC LUXURY.</span>
                    </h1>

                    <p class="text-base text-gray-400 max-w-xl leading-relaxed">
                        Nikmati sensasi dorongan energi maksimal di setiap langkah. Koleksi sepatu lari, basket, dan urban lifestyle limited edition dengan teknologi carbon plate dan busa nitrogen terbaru.
                    </p>

                    <div class="flex flex-wrap gap-4 pt-2">
                        <a href="{{ route('products.index') }}" class="kinetic-btn text-sm px-8 py-4 glow-orange">
                            <span>Jelajahi Koleksi</span>
                            <i data-lucide="arrow-right" class="w-5 h-5"></i>
                        </a>
                        <a href="{{ route('products.index', ['category' => 'limited-edition-apex']) }}" class="kinetic-btn-outline text-sm px-8 py-4">
                            <span>Apex Edition</span>
                        </a>
                    </div>

                    <!-- Trust Stats Bar -->
                    <div class="grid grid-cols-3 gap-6 pt-8 border-t border-white/10 max-w-lg">
                        <div>
                            <p class="text-2xl font-black text-white">100%</p>
                            <p class="text-xs text-gray-400">Original & Authentic</p>
                        </div>
                        <div>
                            <p class="text-2xl font-black text-[#FF6A00]">24 Jam</p>
                            <p class="text-xs text-gray-400">Express Delivery</p>
                        </div>
                        <div>
                            <p class="text-2xl font-black text-white">4.9★</p>
                            <p class="text-xs text-gray-400">10,000+ Ulasan</p>
                        </div>
                    </div>
                </div>

                <!-- Right Hero Shoes Card Showcase -->
                <div class="lg:col-span-5 relative">
                    <div class="relative bg-gradient-to-b from-[#1A1A1E] to-[#121214] border border-white/15 rounded-3xl p-6 shadow-2xl hover:border-[#FF6A00]/50 transition-all group">
                        <div class="absolute top-6 right-6 z-20 bg-[#FF6A00] text-black font-black text-xs px-3 py-1 rounded-full uppercase tracking-wider">
                            Featured Hero
                        </div>

                        <!-- Product Hero Image with Kinetic Glow -->
                        <div class="relative h-80 flex items-center justify-center my-4 overflow-hidden rounded-2xl bg-black/40">
                            <div class="absolute inset-0 bg-gradient-to-tr from-[#FF6A00]/20 to-transparent"></div>
                            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1000" alt="Nike Air Max Kinetic" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>

                        <div class="space-y-2">
                            <span class="text-xs font-bold text-[#FF6A00] tracking-widest uppercase">Nike Performance</span>
                            <h3 class="text-xl font-extrabold text-white">Nike Air Max Kinetic Vapor X</h3>
                            <div class="flex items-center justify-between pt-2">
                                <div>
                                    <span class="text-xs text-gray-400 line-through">Rp 2.850.000</span>
                                    <p class="text-2xl font-black text-[#FF6A00]">Rp 2.450.000</p>
                                </div>
                                <a href="{{ route('products.show', 'nike-air-max-kinetic-vapor-x') }}" class="kinetic-btn text-xs px-4 py-2.5">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Flash Sale Countdown Section -->
    @if(count($flashSaleProducts) > 0)
    <section class="py-16 bg-gradient-to-b from-[#121214] to-[#0A0A0A] border-b border-white/10 relative" x-data="{
        hours: 12, minutes: 45, seconds: 30,
        startTimer() {
            setInterval(() => {
                if (this.seconds > 0) { this.seconds--; } 
                else { this.seconds = 59; if (this.minutes > 0) { this.minutes--; } else { this.minutes = 59; this.hours--; } }
            }, 1000);
        }
    }" x-init="startTimer()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-[#FF6A00]/20 border border-[#FF6A00]/50 text-[#FF6A00] flex items-center justify-center text-2xl animate-pulse">
                        ⚡
                    </div>
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight flex items-center gap-3">
                            FLASH SALE KINETIC <span class="text-xs bg-[#FF6A00] text-black font-extrabold px-2 py-0.5 rounded-full">LIMITED</span>
                        </h2>
                        <p class="text-xs text-gray-400">Diskon spesial hingga 40% untuk varian sepatu tertentu.</p>
                    </div>
                </div>

                <!-- Timer -->
                <div class="flex items-center gap-2 bg-white/5 border border-white/10 p-2 px-4 rounded-2xl">
                    <span class="text-xs font-bold text-gray-400 uppercase mr-2">Berakhir Dalam:</span>
                    <div class="flex items-center gap-1 font-mono font-black text-lg text-white">
                        <span class="bg-[#FF6A00] text-black px-2.5 py-1 rounded-xl" x-text="String(hours).padStart(2, '0')">12</span>:
                        <span class="bg-[#FF6A00] text-black px-2.5 py-1 rounded-xl" x-text="String(minutes).padStart(2, '0')">45</span>:
                        <span class="bg-[#FF6A00] text-black px-2.5 py-1 rounded-xl" x-text="String(seconds).padStart(2, '0')">30</span>
                    </div>
                </div>
            </div>

            <!-- Flash Sale Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($flashSaleProducts as $product)
                    <div class="bg-[#121214] border border-white/10 rounded-2xl p-4 flex flex-col justify-between hover:border-[#FF6A00]/50 transition-all group">
                        <div>
                            <a href="{{ route('products.show', $product->slug) }}" class="relative block h-56 bg-black/40 rounded-xl overflow-hidden mb-4">
                                <span class="absolute top-3 left-3 bg-rose-500 text-white font-extrabold text-[10px] px-2 py-1 rounded-md z-10">
                                    SAVE {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                                </span>
                                <img src="{{ $product->primaryImage ? $product->primaryImage->image_path : '' }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </a>
                            <span class="text-[10px] font-bold text-[#FF6A00] uppercase tracking-wider">{{ $product->brand->name }}</span>
                            <h3 class="font-bold text-white text-sm line-clamp-1 mb-2">{{ $product->name }}</h3>
                        </div>
                        <div>
                            <div class="flex items-baseline gap-2 mb-3">
                                <span class="text-lg font-black text-[#FF6A00]">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                <span class="text-xs text-gray-500 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>
                            @php $quickVariant = $product->variants->first(); @endphp
                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('products.show', $product->slug) }}" class="kinetic-btn-outline text-xs w-full py-2.5 text-center">
                                    Beli
                                </a>
                                @if($quickVariant)
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="variant_id" value="{{ $quickVariant->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="kinetic-btn text-xs w-full py-2.5">
                                            Keranjang
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('products.show', $product->slug) }}" class="kinetic-btn text-xs w-full py-2.5 text-center">
                                        Pilih Varian
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Category Grid -->
    <section class="py-20 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="text-3xl font-black text-white tracking-tight">KATEGORI KINETIC LUXURY</h2>
                <p class="text-xs text-gray-400 mt-2">Pilih siluet dan kategori yang sesuai dengan gaya performa Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredCategories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group relative h-80 rounded-3xl overflow-hidden border border-white/10 flex flex-col justify-end p-6 bg-cover bg-center" style="background-image: url('{{ $category->image }}');">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent group-hover:via-black/60 transition-all duration-300"></div>
                        <div class="relative z-10">
                            <span class="text-[10px] font-extrabold uppercase text-[#FF6A00] tracking-widest bg-[#FF6A00]/20 px-2 py-0.5 rounded-full border border-[#FF6A00]/30">Kategori</span>
                            <h3 class="text-xl font-black text-white mt-1 group-hover:text-[#FF6A00] transition-colors">{{ $category->name }}</h3>
                            <p class="text-xs text-gray-300 mt-1 line-clamp-2">{{ $category->description }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Bestseller Catalog Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h2 class="text-3xl font-black text-white tracking-tight">KOLEKSI UNGGULAN</h2>
                    <p class="text-xs text-gray-400 mt-1">Sepatu terlaris dengan rating tertinggi dari pembeli terverifikasi.</p>
                </div>
                <a href="{{ route('products.index') }}" class="kinetic-btn-outline text-xs py-2.5 px-5">
                    Lihat Semua ({{ count($featuredProducts) }}+)
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($featuredProducts as $product)
                    <div class="bg-[#121214] border border-white/10 rounded-3xl p-5 flex flex-col justify-between hover:border-[#FF6A00]/60 hover:-translate-y-1.5 transition-all duration-300 shadow-xl group">
                        <div>
                            <a href="{{ route('products.show', $product->slug) }}" class="relative block h-64 bg-black/40 rounded-2xl overflow-hidden mb-4">
                                <img src="{{ $product->primaryImage ? $product->primaryImage->image_path : '' }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute bottom-3 left-3 bg-black/70 backdrop-blur-md px-2.5 py-1 rounded-xl text-[11px] font-bold text-yellow-400 flex items-center gap-1 border border-white/10">
                                    ★ {{ number_format($product->rating, 2) }} <span class="text-gray-400">({{ $product->rating_count }})</span>
                                </div>
                            </a>

                            <span class="text-[10px] font-bold text-[#FF6A00] uppercase tracking-wider">{{ $product->brand->name }}</span>
                            <h3 class="font-extrabold text-white text-base line-clamp-1 mb-1 group-hover:text-[#FF6A00] transition-colors">{{ $product->name }}</h3>
                            <p class="text-xs text-gray-400 line-clamp-2 mb-4">{{ $product->description }}</p>
                        </div>

                        <div>
                            <div class="flex items-center justify-between border-t border-white/10 pt-4 mb-4">
                                <div>
                                    <span class="text-xs text-gray-500 block">Harga</span>
                                    <span class="text-lg font-black text-white">Rp {{ number_format($product->effective_price, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            @php $quickVariant = $product->variants->first(); @endphp
                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('products.show', $product->slug) }}" class="kinetic-btn-outline text-xs w-full py-3 text-center">
                                    <i data-lucide="eye" class="w-4 h-4"></i> Beli
                                </a>
                                @if($quickVariant)
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="variant_id" value="{{ $quickVariant->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="kinetic-btn text-xs w-full py-3">
                                            Keranjang
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('products.show', $product->slug) }}" class="kinetic-btn text-xs w-full py-3 text-center">
                                        Pilih Varian
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
