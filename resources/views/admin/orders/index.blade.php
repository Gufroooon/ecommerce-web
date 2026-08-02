@extends('layouts.admin')

@section('title', 'Kelola Pesanan & Resi - VELOCITY Admin')
@section('page_title', 'Manajemen Transaksi & Resi Pengiriman')

@section('content')
<div class="space-y-6">

    <!-- Order Status Filter Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-[#101114] border border-white/10 p-6 rounded-3xl">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.orders.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request('status') === null ? 'bg-[#FF6A00] text-black' : 'bg-white/5 text-gray-300 hover:text-white' }}">Semua</a>
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request('status') === 'pending' ? 'bg-[#FF6A00] text-black' : 'bg-white/5 text-gray-300 hover:text-white' }}">Pending</a>
            <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request('status') === 'processing' ? 'bg-[#FF6A00] text-black' : 'bg-white/5 text-gray-300 hover:text-white' }}">Diproses</a>
            <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request('status') === 'shipped' ? 'bg-[#FF6A00] text-black' : 'bg-white/5 text-gray-300 hover:text-white' }}">Dikirim</a>
        </div>

        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex gap-2 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Order / Email..." class="bg-white/5 border border-white/15 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
            <button type="submit" class="kinetic-btn text-xs py-2 px-4">Cari</button>
        </form>
    </div>

    <!-- Orders Datatable -->
    <div class="bg-[#101114] border border-white/10 rounded-3xl p-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-white/10 text-gray-400 font-bold uppercase">
                        <th class="py-3">No. Order / Waktu</th>
                        <th class="py-3">Pelanggan</th>
                        <th class="py-3">Kurir</th>
                        <th class="py-3 text-center">Status Pembayaran</th>
                        <th class="py-3 text-center">Status Pengiriman</th>
                        <th class="py-3 text-right">Grand Total</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($orders as $order)
                        <tr>
                            <td class="py-3">
                                <span class="font-mono font-extrabold text-[#FF6A00] block">{{ $order->order_number }}</span>
                                <span class="text-[10px] text-gray-400">{{ $order->created_at->format('d M Y H:i') }}</span>
                            </td>
                            <td class="py-3">
                                <span class="font-bold text-white block">{{ $order->customer_name }}</span>
                                <span class="text-[10px] text-gray-400">{{ $order->customer_phone }}</span>
                            </td>
                            <td class="py-3 font-semibold text-gray-300">
                                {{ $order->courier }}
                            </td>
                            <td class="py-3 text-center">
                                <span class="font-extrabold uppercase text-[10px] px-2.5 py-1 rounded-full {{ $order->payment_status === 'paid' ? 'bg-green-500/20 text-green-400' : 'bg-yellow-500/20 text-yellow-400' }}">
                                    {{ $order->payment_status }}
                                </span>
                            </td>
                            <td class="py-3 text-center">
                                <span class="font-extrabold uppercase text-[10px] px-2.5 py-1 rounded-full bg-blue-500/20 text-blue-400">
                                    {{ $order->shipping_status }}
                                </span>
                            </td>
                            <td class="py-3 text-right font-black text-white">
                                Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                            </td>
                            <td class="py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="kinetic-btn text-[11px] py-1 px-3">
                                    Detail / Resi
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>

</div>
@endsection
