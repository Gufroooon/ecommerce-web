@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_number . ' - VELOCITY Admin')
@section('page_title', 'Pemrosesan Pesanan & Update Resi')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Left Order Summary & Items (7 Cols) -->
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-[#101114] border border-white/10 rounded-3xl p-6 space-y-4">
                <div class="flex justify-between items-center border-b border-white/10 pb-4">
                    <div>
                        <span class="text-xs text-gray-400 font-bold uppercase">Nomor Pesanan</span>
                        <h3 class="text-xl font-mono font-black text-[#FF6A00]">{{ $order->order_number }}</h3>
                    </div>
                    <span class="text-xs text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>

                <!-- Shipping Address -->
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 text-xs space-y-1">
                    <span class="font-bold text-gray-400 uppercase block mb-1">Penerima & Alamat Kirim</span>
                    <p class="font-extrabold text-white text-sm">{{ $order->customer_name }} ({{ $order->customer_phone }})</p>
                    <p class="text-gray-300">{{ $order->shipping_address }}, {{ $order->city }} {{ $order->postal_code }}</p>
                    <p class="text-gray-400 mt-1">Ekspedisi: <strong class="text-white">{{ $order->courier }}</strong></p>
                </div>

                <!-- Items Table -->
                <div class="space-y-3">
                    <span class="font-bold text-xs text-gray-400 uppercase block">Item Sepatu Dibeli</span>
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between bg-white/5 p-3 rounded-2xl border border-white/10 text-xs">
                            <div>
                                <h4 class="font-extrabold text-white">{{ $item->product_name }}</h4>
                                <p class="text-gray-400 text-[10px]">Warna: {{ $item->color_name }} | Size {{ $item->size_name }} (x{{ $item->quantity }})</p>
                            </div>
                            <span class="font-black text-white">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-white/10 pt-4 flex justify-between items-baseline text-xs">
                    <span class="font-bold text-gray-400">Total Pembayaran:</span>
                    <span class="text-xl font-black text-[#FF6A00]">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Right Update Status & Resi Form (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-[#101114] border border-white/10 rounded-3xl p-6 space-y-6 shadow-xl">
                <h3 class="font-extrabold text-sm text-white border-b border-white/10 pb-3 flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-4 h-4 text-[#FF6A00]"></i> Update Status & Nomor Resi
                </h3>

                <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Status Pembayaran</label>
                        <select name="payment_status" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                            <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending (Menunggu Bayar)</option>
                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid (Lunas)</option>
                            <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed (Gagal / Batal)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Status Pengiriman</label>
                        <select name="shipping_status" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                            <option value="pending" {{ $order->shipping_status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->shipping_status === 'processing' ? 'selected' : '' }}>Processing (Sedang Dikemas)</option>
                            <option value="shipped" {{ $order->shipping_status === 'shipped' ? 'selected' : '' }}>Shipped (Dalam Pengiriman)</option>
                            <option value="delivered" {{ $order->shipping_status === 'delivered' ? 'selected' : '' }}>Delivered (Sampai Tujuan)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nomor Resi Ekspedisi</label>
                        <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="Contoh: JNE8894029104" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white font-mono uppercase focus:outline-none focus:border-[#FF6A00]">
                    </div>

                    <button type="submit" class="kinetic-btn w-full text-xs py-3.5">
                        Simpan Perubahan Pesanan
                    </button>
                </form>

                <div class="pt-2 border-t border-white/10 text-center">
                    <a href="{{ route('checkout.success', $order->order_number) }}" target="_blank" class="kinetic-btn-outline w-full text-xs py-2.5">
                        <i data-lucide="printer" class="w-4 h-4"></i> Cetak Invoice Customer
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
