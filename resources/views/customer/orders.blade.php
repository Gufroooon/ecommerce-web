@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya - VELOCITY')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="flex items-center justify-between border-b border-white/10 pb-6 mb-8">
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight">PESANAN SAYA</h1>
            <p class="text-xs text-gray-400 mt-1">Daftar riwayat pembelian dan status pengiriman resi sepatu Anda.</p>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="kinetic-btn-outline text-xs py-2 px-4">
            ← Kembali ke Dashboard
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="bg-[#121214] border border-white/10 rounded-3xl p-12 text-center space-y-4">
            <i data-lucide="package" class="w-12 h-12 text-gray-500 mx-auto"></i>
            <h3 class="text-lg font-bold text-white">Belum Ada Pesanan</h3>
            <p class="text-xs text-gray-400">Temukan sepatu impian Anda di katalog Velocity.</p>
            <a href="{{ route('products.index') }}" class="kinetic-btn text-xs inline-block py-2.5 px-6">Mulai Belanja</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-[#121214] border border-white/10 rounded-3xl p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between border-b border-white/10 pb-4 gap-2">
                        <div>
                            <span class="text-xs text-gray-400">Nomor Pesanan:</span>
                            <span class="font-mono font-extrabold text-[#FF6A00] text-sm ml-2">{{ $order->order_number }}</span>
                            <span class="text-xs text-gray-500 ml-3">({{ $order->created_at->format('d M Y, H:i') }})</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-extrabold uppercase px-3 py-1 rounded-full {{ $order->payment_status === 'paid' ? 'bg-green-500/20 text-green-400' : 'bg-yellow-500/20 text-yellow-400' }}">
                                {{ $order->payment_status }}
                            </span>
                            <span class="text-xs font-extrabold uppercase px-3 py-1 rounded-full bg-blue-500/20 text-blue-400">
                                {{ $order->shipping_status }}
                            </span>
                        </div>
                    </div>

                    <!-- Items Summary -->
                    <div class="space-y-2">
                        @foreach($order->items as $item)
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-white">{{ $item->product_name }}</span>
                                    <span class="text-gray-400">({{ $item->color_name }} / Size {{ $item->size_name }})</span>
                                    <span class="text-gray-500">x{{ $item->quantity }}</span>
                                </div>
                                <span class="font-black text-gray-200">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Footer Details & Resi -->
                    <div class="border-t border-white/10 pt-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div>
                            <p class="text-xs text-gray-400">Nomor Resi Pengiriman: <strong class="text-white">{{ $order->tracking_number ?? 'Sedang Diproses Kurir' }}</strong></p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-xs text-gray-400">Total Tagihan: <strong class="text-lg text-[#FF6A00] font-black ml-1">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong></span>
                            <a href="{{ route('checkout.success', $order->order_number) }}" class="kinetic-btn text-xs py-2 px-4">
                                Detail Invoice
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif

</div>
@endsection
