@extends('layouts.app')

@section('title', 'Wishlist Produk Saya - VELOCITY')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="flex items-center justify-between border-b border-white/10 pb-6 mb-8">
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight">WISHLIST SAYA</h1>
            <p class="text-xs text-gray-400 mt-1">Daftar produk sepatu pilihan yang Anda simpan.</p>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="kinetic-btn-outline text-xs py-2 px-4">
            ← Kembali ke Dashboard
        </a>
    </div>

    @if($wishlists->isEmpty())
        <div class="bg-[#121214] border border-white/10 rounded-3xl p-12 text-center space-y-4">
            <i data-lucide="heart" class="w-12 h-12 text-rose-500 mx-auto"></i>
            <h3 class="text-lg font-bold text-white">Wishlist Masih Kosong</h3>
            <p class="text-xs text-gray-400">Klik ikon hati pada sepatu favorit Anda untuk menyimpannya di sini.</p>
            <a href="{{ route('products.index') }}" class="kinetic-btn text-xs inline-block py-2.5 px-6">Jelajahi Sepatu</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($wishlists as $item)
                @if($item->product)
                    <div class="bg-[#121214] border border-white/10 rounded-3xl p-4 flex flex-col justify-between hover:border-[#FF6A00]/50 transition-all group">
                        <div>
                            <div class="relative h-56 bg-black/40 rounded-2xl overflow-hidden mb-4">
                                <img src="{{ $item->product->primaryImage ? $item->product->primaryImage->image_path : '' }}" class="w-full h-full object-cover">
                            </div>
                            <span class="text-[10px] font-bold text-[#FF6A00] uppercase tracking-wider">{{ $item->product->brand->name ?? '' }}</span>
                            <h3 class="font-extrabold text-white text-sm line-clamp-1 mb-1">{{ $item->product->name }}</h3>
                            <p class="text-xs font-black text-white mb-4">Rp {{ number_format($item->product->effective_price, 0, ',', '.') }}</p>
                        </div>
                        <div class="space-y-2">
                            <a href="{{ route('products.show', $item->product->slug) }}" class="kinetic-btn text-xs w-full py-2.5">
                                Lihat Detail
                            </a>
                            <form action="{{ route('customer.wishlist.toggle') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                <button type="submit" class="w-full py-2 text-center text-xs font-bold text-rose-400 hover:bg-rose-500/10 rounded-xl transition-all">
                                    Hapus dari Wishlist
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif

</div>
@endsection
