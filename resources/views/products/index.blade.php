@extends('layouts.app')

@section('title', 'Katalog Sepatu Kinetic - VELOCITY')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-white/10 pb-6 mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight">KATALOG SEPATU KINETIC</h1>
            <p class="text-xs text-gray-400 mt-1">Menampilkan {{ $products->total() }} pilihan sepatu olahraga & lifestyle premium.</p>
        </div>
        <form action="{{ route('products.index') }}" method="GET" class="flex items-center gap-3">
            @foreach(request()->except('sort', 'page') as $key => $val)
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endforeach
            <span class="text-xs font-bold text-gray-400 uppercase">Urutkan:</span>
            <select name="sort" onchange="this.form.submit()" class="bg-[#121214] border border-white/15 rounded-xl px-4 py-2 text-xs font-semibold text-white focus:outline-none focus:border-[#FF6A00]">
                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga: Terendah ke Tinggi</option>
                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga: Tertinggi ke Rendah</option>
                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <div class="space-y-6">
            <div class="bg-[#121214] border border-white/10 rounded-3xl p-6 space-y-6">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <h3 class="font-extrabold text-sm text-white flex items-center gap-2">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#FF6A00]"></i> Filter Produk
                    </h3>
                    @if(request()->anyFilled(['q', 'category', 'brand', 'min_price', 'max_price', 'size', 'color']))
                        <a href="{{ route('products.index') }}" class="text-[11px] text-[#FF6A00] font-bold hover:underline">Reset Filter</a>
                    @endif
                </div>

                <form action="{{ route('products.index') }}" method="GET" class="space-y-6">
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-2">Pencarian</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama sepatu..." class="w-full bg-white/5 border border-white/10 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-[#FF6A00]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-2">Kategori</label>
                        <select name="category" class="w-full bg-white/5 border border-white/10 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-2">Merek (Brand)</label>
                        <select name="brand" class="w-full bg-white/5 border border-white/10 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                            <option value="">Semua Merek</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->slug }}" {{ request('brand') == $brand->slug ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-2">Ukuran Sepatu (EU)</label>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach($sizes as $sz)
                                <label class="cursor-pointer">
                                    <input type="radio" name="size" value="{{ $sz->name }}" class="peer hidden" {{ request('size') == $sz->name ? 'checked' : '' }}>
                                    <span class="block text-center py-2 text-xs font-bold rounded-xl border border-white/10 bg-white/5 peer-checked:bg-[#FF6A00] peer-checked:text-black peer-checked:border-[#FF6A00] text-gray-300 hover:bg-white/10 transition-all">
                                        {{ $sz->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-2">Rentang Harga (Rp)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-gray-500">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-gray-500">
                        </div>
                    </div>
                    <button type="submit" class="kinetic-btn w-full text-xs py-3">Terapkan Filter</button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-3 space-y-8">
            @if($products->isEmpty())
                <div class="bg-[#121214] border border-white/10 rounded-3xl p-12 text-center space-y-4">
                    <div class="w-16 h-16 rounded-full bg-white/5 flex items-center justify-center mx-auto text-gray-400">
                        <i data-lucide="package-search" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white">Sepatu Tidak Ditemukan</h3>
                    <p class="text-xs text-gray-400">Tidak ada produk sepatu yang sesuai dengan kriteria pencarian Anda.</p>
                    <a href="{{ route('products.index') }}" class="kinetic-btn-outline text-xs inline-block py-2.5 px-6">Lihat Semua Sepatu</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        @php $quickVariant = $product->variants->first(); @endphp
                        <div class="bg-[#121214] border border-white/10 rounded-3xl p-4 flex flex-col justify-between hover:border-[#FF6A00]/50 transition-all duration-300 group">
                            <div>
                                <a href="{{ route('products.show', $product->slug) }}" class="relative block h-60 bg-black/40 rounded-2xl overflow-hidden mb-4">
                                    @if($product->is_flash_sale)
                                        <span class="absolute top-3 left-3 bg-[#FF6A00] text-black font-black text-[10px] px-2.5 py-1 rounded-full uppercase z-10">Flash Sale</span>
                                    @endif
                                    <img src="{{ $product->primaryImage ? $product->primaryImage->image_path : '' }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300"></div>
                                </a>
                                <span class="text-[10px] font-bold text-[#FF6A00] uppercase tracking-wider">{{ $product->brand->name }}</span>
                                <h3 class="font-extrabold text-white text-sm line-clamp-1 mb-1 group-hover:text-[#FF6A00] transition-colors">{{ $product->name }}</h3>
                                <p class="text-xs text-gray-400 line-clamp-2 mb-3">{{ $product->description }}</p>
                            </div>
                            <div>
                                <div class="flex items-center justify-between border-t border-white/10 pt-3 mb-3">
                                    <div>
                                        @if($product->sale_price)
                                            <span class="text-[10px] text-gray-500 line-through block">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        @endif
                                        <span class="text-base font-black text-white">Rp {{ number_format($product->effective_price, 0, ',', '.') }}</span>
                                    </div>
                                    <span class="text-xs text-yellow-400 font-bold">★ {{ number_format($product->rating, 1) }}</span>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ route('products.show', $product->slug) }}" class="kinetic-btn-outline text-xs w-full py-2.5 text-center">Beli</a>
                                    @if($quickVariant)
                                        <form action="{{ route('cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="variant_id" value="{{ $quickVariant->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="kinetic-btn text-xs w-full py-2.5">Keranjang</button>
                                        </form>
                                    @else
                                        <a href="{{ route('products.show', $product->slug) }}" class="kinetic-btn text-xs w-full py-2.5 text-center">Pilih Varian</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="pt-6">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
