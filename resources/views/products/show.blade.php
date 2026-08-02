@extends('layouts.app')

@section('title', $product->name . ' - VELOCITY Footwear')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{
    activeImage: '{{ $product->primaryImage ? $product->primaryImage->image_path : '' }}',
    selectedColorId: {{ $product->variants->first() ? ($product->variants->first()->color_id ?? 'null') : 'null' }},
    selectedSizeId: {{ $product->variants->first() ? ($product->variants->first()->size_id ?? 'null') : 'null' }},
    selectedVariantId: {{ $product->variants->first() ? $product->variants->first()->id : 'null' }},
    quantity: 1,
    activeTab: 'desc'
}">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-gray-400 mb-8">
        <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
        <span>/</span>
        <a href="{{ route('products.index') }}" class="hover:text-white">Katalog</a>
        <span>/</span>
        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-white">{{ $product->category->name }}</a>
        <span>/</span>
        <span class="text-[#FF6A00] font-semibold">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

        <!-- Left Image Gallery (7 Cols) -->
        <div class="lg:col-span-7 space-y-4">
            <!-- Main Display Image -->
            <div class="relative h-[480px] sm:h-[540px] bg-[#121214] border border-white/10 rounded-3xl overflow-hidden shadow-2xl flex items-center justify-center p-4 group">
                <img :src="activeImage" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-2xl group-hover:scale-105 transition-transform duration-500">

                @if($product->is_flash_sale)
                    <div class="absolute top-6 left-6 bg-[#FF6A00] text-black font-black text-xs px-3 py-1 rounded-full uppercase tracking-wider shadow-lg">
                        ⚡ Flash Sale Velocity
                    </div>
                @endif
            </div>

            <!-- Thumbnails List -->
            @if(count($product->images) > 0)
                <div class="flex items-center gap-3 overflow-x-auto pb-2">
                    @foreach($product->images as $img)
                        <button @click="activeImage = '{{ $img->image_path }}'" class="w-24 h-24 rounded-2xl border-2 overflow-hidden bg-[#121214] shrink-0 transition-all" :class="activeImage === '{{ $img->image_path }}' ? 'border-[#FF6A00] scale-95 shadow-[0_0_15px_rgba(255,106,0,0.5)]' : 'border-white/10 hover:border-white/30'">
                            <img src="{{ $img->image_path }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right Specs & Buy Action Panel (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">

            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="text-xs font-black uppercase text-[#FF6A00] bg-[#FF6A00]/10 border border-[#FF6A00]/30 px-3 py-1 rounded-full">
                        {{ $product->brand->name }}
                    </span>
                    <span class="text-xs text-yellow-400 font-bold flex items-center gap-1">
                        ★ {{ number_format($product->rating, 2) }} <span class="text-gray-400">({{ $product->rating_count }} Ulasan)</span>
                    </span>
                </div>

                <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight leading-snug mb-3">
                    {{ $product->name }}
                </h1>

                <!-- Price Box -->
                <div class="flex items-baseline gap-3 p-4 bg-white/5 border border-white/10 rounded-2xl mb-6">
                    @if($product->sale_price)
                        <span class="text-3xl font-black text-[#FF6A00]">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                        <span class="text-sm text-gray-500 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <span class="ml-auto bg-rose-500/20 text-rose-400 text-xs font-extrabold px-2.5 py-1 rounded-lg">
                            Hemat Rp {{ number_format($product->price - $product->sale_price, 0, ',', '.') }}
                        </span>
                    @else
                        <span class="text-3xl font-black text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @endif
                </div>
            </div>

            <!-- Add To Cart Form -->
            <form action="{{ route('cart.add') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="variant_id" :value="selectedVariantId">

                <!-- Variant Selector: Color -->
                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-2">Pilih Warna</label>
                    <div class="flex flex-wrap gap-3">
                        @php
                            $uniqueColors = $product->variants->pluck('color')->unique('id');
                        @endphp
                        @foreach($uniqueColors as $color)
                            @if($color)
                                <button type="button" @click="selectedColorId = {{ $color->id }}" class="px-4 py-2.5 rounded-xl border text-xs font-bold flex items-center gap-2 transition-all" :class="selectedColorId === {{ $color->id }} ? 'border-[#FF6A00] bg-[#FF6A00]/20 text-white' : 'border-white/10 bg-white/5 text-gray-300 hover:border-white/30'">
                                    <span class="w-3.5 h-3.5 rounded-full border border-white/30" style="background-color: {{ $color->hex_code }}"></span>
                                    <span>{{ $color->name }}</span>
                                </button>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Variant Selector: Size Grid -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider">Pilih Ukuran (EU)</label>
                        <a href="#size-chart" class="text-[11px] text-[#FF6A00] hover:underline font-semibold">Panduan Ukuran</a>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($product->variants as $variant)
                            @if($variant->size)
                                <button type="button" 
                                    @click="selectedVariantId = {{ $variant->id }}; selectedSizeId = {{ $variant->size->id }}" 
                                    class="py-3 rounded-xl border text-xs font-bold transition-all text-center" 
                                    :class="selectedVariantId === {{ $variant->id }} ? 'border-[#FF6A00] bg-[#FF6A00] text-black font-extrabold shadow-lg shadow-[#FF6A00]/30' : 'border-white/10 bg-white/5 text-gray-200 hover:bg-white/10'">
                                    {{ $variant->size->name }}
                                </button>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Quantity & Actions -->
                <div class="space-y-4 pt-2">
                    <div class="flex items-center gap-4">
                        <span class="text-xs font-bold text-gray-300 uppercase">Jumlah:</span>
                        <div class="flex items-center border border-white/15 rounded-xl bg-white/5 overflow-hidden">
                            <button type="button" @click="if(quantity > 1) quantity--" class="px-3 py-2 text-gray-400 hover:text-white font-bold">-</button>
                            <input type="number" name="quantity" x-model="quantity" readonly class="w-12 text-center bg-transparent text-sm font-bold text-white focus:outline-none">
                            <button type="button" @click="quantity++" class="px-3 py-2 text-gray-400 hover:text-white font-bold">+</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        <button type="submit" class="kinetic-btn py-4 w-full text-xs">
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                            Keranjang
                        </button>

                        <a href="{{ route('checkout.index') }}" class="kinetic-btn-outline py-4 w-full text-xs text-center inline-flex items-center justify-center gap-2">
                            <i data-lucide="credit-card" class="w-4 h-4"></i>
                            Beli Sekarang
                        </a>
                    </div>
                </div>

            </form>

            <!-- Guarantees Badge Box -->
            <div class="bg-[#121214] border border-white/10 rounded-2xl p-4 space-y-3 text-xs text-gray-300">
                <div class="flex items-center gap-3">
                    <i data-lucide="shield-check" class="w-5 h-5 text-[#FF6A00]"></i>
                    <span><strong>100% Produk Original Velocity</strong> (Garansi uang kembali 2x)</span>
                </div>
                <div class="flex items-center gap-3">
                    <i data-lucide="truck" class="w-5 h-5 text-blue-400"></i>
                    <span><strong>Pengiriman Kilat Express</strong> via JNE / Sicepat / GoSend</span>
                </div>
            </div>

        </div>
    </div>

    <!-- Product Tabs (Description, Specs, Reviews) -->
    <div class="mt-16 bg-[#121214] border border-white/10 rounded-3xl p-6 sm:p-8">
        <div class="flex border-b border-white/10 space-x-8 mb-6">
            <button @click="activeTab = 'desc'" class="pb-3 text-sm font-bold transition-all border-b-2" :class="activeTab === 'desc' ? 'border-[#FF6A00] text-[#FF6A00]' : 'border-transparent text-gray-400 hover:text-white'">
                Deskripsi Lengkap
            </button>
            <button @click="activeTab = 'specs'" class="pb-3 text-sm font-bold transition-all border-b-2" :class="activeTab === 'specs' ? 'border-[#FF6A00] text-[#FF6A00]' : 'border-transparent text-gray-400 hover:text-white'">
                Spesifikasi Teknis
            </button>
            <button @click="activeTab = 'reviews'" class="pb-3 text-sm font-bold transition-all border-b-2" :class="activeTab === 'reviews' ? 'border-[#FF6A00] text-[#FF6A00]' : 'border-transparent text-gray-400 hover:text-white'">
                Ulasan Pembeli ({{ count($product->reviews) }})
            </button>
        </div>

        <!-- Tab 1: Description -->
        <div x-show="activeTab === 'desc'" class="text-sm text-gray-300 leading-relaxed space-y-4">
            <p>{{ $product->description }}</p>
        </div>

        <!-- Tab 2: Specs Table -->
        <div x-show="activeTab === 'specs'" class="space-y-3" style="display: none;">
            @if(is_array($product->specs))
                <div class="max-w-xl space-y-2">
                    @foreach($product->specs as $key => $val)
                        <div class="flex justify-between py-2 border-b border-white/5 text-xs">
                            <span class="font-bold text-gray-400">{{ $key }}</span>
                            <span class="text-white font-semibold">{{ $val }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Tab 3: Reviews -->
        <div x-show="activeTab === 'reviews'" class="space-y-6" style="display: none;">
            @foreach($product->reviews as $review)
                <div class="border-b border-white/5 pb-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-[#FF6A00] text-black font-bold text-xs flex items-center justify-center">
                                {{ strtoupper(substr($review->user_name, 0, 1)) }}
                            </div>
                            <span class="font-bold text-white text-xs">{{ $review->user_name }}</span>
                            @if($review->verified_purchase)
                                <span class="bg-green-500/20 text-green-400 text-[10px] px-2 py-0.5 rounded-full font-bold">Verified Buyer</span>
                            @endif
                        </div>
                        <span class="text-xs text-yellow-400 font-bold">★ {{ $review->rating }}/5</span>
                    </div>
                    <p class="text-xs text-gray-300">{{ $review->comment }}</p>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
