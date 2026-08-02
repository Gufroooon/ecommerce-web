@extends('layouts.app')

@section('title', 'Keranjang Belanja - VELOCITY')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-black text-white tracking-tight mb-8">KERANJANG BELANJA</h1>

    @if(empty($cart))
        <div class="bg-[#121214] border border-white/10 rounded-3xl p-12 text-center space-y-4">
            <div class="w-16 h-16 rounded-full bg-white/5 flex items-center justify-center mx-auto text-gray-400">
                <i data-lucide="shopping-bag" class="w-8 h-8"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Keranjang Anda Masih Kosong</h3>
            <p class="text-xs text-gray-400">Jelajahi koleksi sepatu kinetic luxury kami dan temukan sepatu impian Anda.</p>
            <a href="{{ route('products.index') }}" class="kinetic-btn text-xs inline-flex items-center py-3 px-6">
                Mulai Belanja Now
            </a>
        </div>
    @else
        @php
            $currentTotal = max(0, $subtotal - $discount);
        @endphp
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-4" id="cart-items-list">
                @foreach($cart as $key => $item)
                    <div class="bg-[#121214] border border-white/10 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row items-center gap-4 justify-between" data-cart-item data-cart-key="{{ $key }}">
                        <div class="flex items-center gap-4 w-full sm:w-auto">
                            <img src="{{ $item['image'] }}" class="w-20 h-20 object-cover rounded-xl bg-black/40 border border-white/10 shrink-0">
                            <div>
                                <h4 class="font-extrabold text-white text-sm leading-tight">{{ $item['name'] }}</h4>
                                <div class="flex gap-2 text-xs text-gray-400 mt-1">
                                    <span>Warna: <strong class="text-gray-200">{{ $item['color'] }}</strong></span>
                                    <span>•</span>
                                    <span>Ukuran: <strong class="text-[#FF6A00] font-bold">{{ $item['size'] }}</strong></span>
                                </div>
                                <p class="text-sm font-black text-[#FF6A00] mt-2">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto border-t sm:border-0 border-white/10 pt-3 sm:pt-0">
                            <div class="flex items-center border border-white/15 rounded-xl bg-white/5" data-quantity-control>
                                <button type="button" class="px-2.5 py-1 text-gray-400 hover:text-white font-bold" data-cart-decrement>-</button>
                                <span class="px-3 py-1 text-xs font-bold text-white" data-cart-quantity>{{ $item['quantity'] }}</span>
                                <button type="button" class="px-2.5 py-1 text-gray-400 hover:text-white font-bold" data-cart-increment>+</button>
                            </div>

                            <div class="text-right min-w-[110px]">
                                <span class="text-xs text-gray-400 block">Subtotal</span>
                                <span class="text-sm font-black text-white" data-cart-subtotal>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                            </div>

                            <button type="button" class="p-2 text-gray-400 hover:text-rose-400 transition-colors" title="Hapus Barang" data-cart-remove>
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="bg-[#121214] border border-white/10 rounded-2xl p-5 space-y-3">
                    <h3 class="font-bold text-xs uppercase text-gray-300 tracking-wider">Kode Voucher Promo</h3>

                    @if($voucher)
                        <div class="flex items-center justify-between bg-green-500/20 border border-green-500/40 p-3 rounded-xl text-xs">
                            <div>
                                <span class="font-extrabold text-green-400">{{ $voucher['code'] }}</span>
                                <p class="text-[10px] text-gray-300">Hemat Rp {{ number_format($discount, 0, ',', '.') }}</p>
                            </div>
                            <form action="{{ route('cart.remove_voucher') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs font-bold text-rose-400 hover:underline">Lepas</button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('cart.apply_voucher') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="code" placeholder="VELOCITY10" class="flex-1 bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white uppercase font-bold focus:outline-none focus:border-[#FF6A00]">
                            <button type="submit" class="kinetic-btn text-xs py-2 px-4">Pakai</button>
                        </form>
                    @endif
                </div>

                <div class="bg-[#121214] border border-white/10 rounded-2xl p-6 space-y-4">
                    <h3 class="font-extrabold text-sm text-white uppercase tracking-wider border-b border-white/10 pb-3">Ringkasan Pesanan</h3>

                    <div class="space-y-2 text-xs text-gray-300">
                        <div class="flex justify-between">
                            <span>Subtotal Produk</span>
                            <span class="font-bold text-white" data-summary-subtotal>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if($discount > 0)
                            <div class="flex justify-between text-green-400" data-summary-discount-row>
                                <span>Diskon Voucher</span>
                                <span class="font-bold" data-summary-discount>- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                            </div>
                        @else
                            <div class="flex justify-between text-green-400 hidden" data-summary-discount-row>
                                <span>Diskon Voucher</span>
                                <span class="font-bold" data-summary-discount>- Rp 0</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-gray-400">
                            <span>Estimasi Ongkir</span>
                            <span>Dihitung di Checkout</span>
                        </div>
                    </div>

                    <div class="border-t border-white/10 pt-3 flex justify-between items-baseline">
                        <span class="text-sm font-bold text-white">Total Sementara</span>
                        <span class="text-xl font-black text-[#FF6A00]" data-summary-total>Rp {{ number_format($currentTotal, 0, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="kinetic-btn w-full text-xs py-3.5 shadow-lg">
                        Lanjut ke Checkout <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
