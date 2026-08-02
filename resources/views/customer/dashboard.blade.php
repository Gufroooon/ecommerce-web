@extends('layouts.app')

@section('title', 'Dashboard Akun Saya - VELOCITY')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Sidebar Navigation (3 Cols) -->
        <div class="lg:col-span-3 space-y-4">
            <div class="bg-[#121214] border border-white/10 rounded-3xl p-6 text-center space-y-3">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-[#FF6A00] to-yellow-400 text-black font-black text-2xl flex items-center justify-center mx-auto shadow-lg">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h3 class="font-extrabold text-white text-base">{{ $user->name }}</h3>
                <p class="text-xs text-gray-400 truncate">{{ $user->email }}</p>
                <span class="inline-block text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full bg-[#FF6A00]/20 text-[#FF6A00]">
                    {{ $user->role }} Velocity Member
                </span>
            </div>

            <div class="bg-[#121214] border border-white/10 rounded-3xl p-4 space-y-1 text-xs font-semibold">
                <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#FF6A00] text-black font-extrabold shadow-md">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Overview Dashboard
                </a>
                <a href="{{ route('customer.orders') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-white/5 hover:text-white transition-all">
                    <i data-lucide="package" class="w-4 h-4 text-green-400"></i> Pesanan Saya
                </a>
            </div>
        </div>

        <!-- Main Dashboard Content (9 Cols) -->
        <div class="lg:col-span-9 space-y-8">

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-[#121214] border border-white/10 rounded-3xl p-6 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-gray-400 font-bold uppercase">Total Pesanan</span>
                        <p class="text-3xl font-black text-white mt-1">{{ $totalOrders }} Pesanan</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-green-500/20 text-green-400 flex items-center justify-center">
                        <i data-lucide="shopping-bag" class="w-6 h-6"></i>
                    </div>
                </div>

            </div>

            <!-- Recent Orders Table -->
            <div class="bg-[#121214] border border-white/10 rounded-3xl p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <h3 class="font-extrabold text-sm text-white flex items-center gap-2">
                        <i data-lucide="clock" class="w-4 h-4 text-[#FF6A00]"></i> Pesanan Terbaru
                    </h3>
                    <a href="{{ route('customer.orders') }}" class="text-xs font-bold text-[#FF6A00] hover:underline">Lihat Semua</a>
                </div>

                @if($orders->isEmpty())
                    <p class="text-xs text-gray-400 py-6 text-center">Anda belum memiliki riwayat pesanan.</p>
                @else
                    <div class="space-y-3">
                        @foreach($orders as $ord)
                            <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs">
                                <div>
                                    <span class="font-mono font-extrabold text-[#FF6A00] text-sm block">{{ $ord->order_number }}</span>
                                    <p class="text-gray-400 mt-0.5">{{ $ord->created_at->format('d M Y, H:i') }} • {{ count($ord->items) }} Item</p>
                                </div>

                                <div class="flex items-center gap-3">
                                    <span class="font-extrabold uppercase text-[10px] px-2.5 py-1 rounded-full {{ $ord->payment_status === 'paid' ? 'bg-green-500/20 text-green-400' : 'bg-yellow-500/20 text-yellow-400' }}">
                                        {{ $ord->payment_status }}
                                    </span>
                                    <span class="font-black text-white text-sm">Rp {{ number_format($ord->grand_total, 0, ',', '.') }}</span>
                                    <a href="{{ route('checkout.success', $ord->order_number) }}" class="kinetic-btn text-[11px] py-1.5 px-3">
                                        Detail / Resi
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection
