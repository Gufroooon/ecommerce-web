@extends('layouts.admin')

@section('title', 'Admin Dashboard Analytics - VELOCITY')
@section('page_title', 'Dashboard Analytics Suite')

@section('content')
<div class="space-y-8">

    <!-- KPI Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Total Revenue -->
        <div class="bg-[#101114] border border-white/10 rounded-3xl p-6 space-y-2 relative overflow-hidden shadow-xl">
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Total Pendapatan</span>
                <div class="w-10 h-10 rounded-xl bg-green-500/20 text-green-400 flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-white">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-[11px] text-green-400 font-semibold flex items-center gap-1">
                <span>↑ 24.8%</span> <span class="text-gray-400">vs bulan lalu</span>
            </p>
        </div>

        <!-- Total Orders -->
        <div class="bg-[#101114] border border-white/10 rounded-3xl p-6 space-y-2 relative overflow-hidden shadow-xl">
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Total Pesanan</span>
                <div class="w-10 h-10 rounded-xl bg-[#FF6A00]/20 text-[#FF6A00] flex items-center justify-center">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-white">{{ $totalOrders }} Order</p>
            <p class="text-[11px] text-gray-400 font-semibold">
                Lunas: <strong class="text-green-400">{{ $paidOrdersCount }}</strong> pesanan
            </p>
        </div>

        <!-- Active Customers -->
        <div class="bg-[#101114] border border-white/10 rounded-3xl p-6 space-y-2 relative overflow-hidden shadow-xl">
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Pelanggan Aktif</span>
                <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-white">{{ $totalCustomers }} Member</p>
            <p class="text-[11px] text-blue-400 font-semibold">Verified E-Commerce Users</p>
        </div>

        <!-- Total Products -->
        <div class="bg-[#101114] border border-white/10 rounded-3xl p-6 space-y-2 relative overflow-hidden shadow-xl">
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Katalog Sepatu</span>
                <div class="w-10 h-10 rounded-xl bg-purple-500/20 text-purple-400 flex items-center justify-center">
                    <i data-lucide="box" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-white">{{ $totalProducts }} Siluet</p>
            <p class="text-[11px] text-yellow-400 font-semibold">Low Stock Alert: {{ count($lowStockVariants) }} varian</p>
        </div>

    </div>

    <!-- Revenue Chart & Low Stock Alert Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Revenue Chart (8 Cols) -->
        <div class="lg:col-span-8 bg-[#101114] border border-white/10 rounded-3xl p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-white/10 pb-4">
                <h3 class="font-extrabold text-sm text-white flex items-center gap-2">
                    <i data-lucide="trending-up" class="w-4 h-4 text-[#FF6A00]"></i> Grafik Pendapatan Penjualan
                </h3>
                <span class="text-xs text-gray-400 bg-white/5 px-3 py-1 rounded-full">Tahun {{ date('Y') }}</span>
            </div>
            <div class="h-72 w-full">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Low Stock Alerts Sidebar (4 Cols) -->
        <div class="lg:col-span-4 bg-[#101114] border border-white/10 rounded-3xl p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-white/10 pb-4">
                <h3 class="font-extrabold text-sm text-white flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-400"></i> Peringatan Stok Menipis
                </h3>
            </div>

            @if(count($lowStockVariants) === 0)
                <p class="text-xs text-gray-400 py-4">Semua stok varian sepatu dalam kondisi aman.</p>
            @else
                <div class="space-y-3 max-h-64 overflow-y-auto pr-1">
                    @foreach($lowStockVariants as $variant)
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-3 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-white block">{{ $variant->product->name ?? 'Sepatu' }}</span>
                                <span class="text-[10px] text-gray-400">Warna: {{ $variant->color->name ?? '-' }} | Size {{ $variant->size->name ?? '-' }}</span>
                            </div>
                            <span class="bg-rose-500/20 text-rose-400 font-extrabold text-xs px-2.5 py-1 rounded-lg">
                                Sisa {{ $variant->stock }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    <!-- Recent Orders Table -->
    <div class="bg-[#101114] border border-white/10 rounded-3xl p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-white/10 pb-4">
            <h3 class="font-extrabold text-sm text-white flex items-center gap-2">
                <i data-lucide="shopping-bag" class="w-4 h-4 text-green-400"></i> Pesanan Masuk Terbaru
            </h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#FF6A00] hover:underline">Kelola Semua Pesanan →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-white/10 text-gray-400 font-bold uppercase">
                        <th class="py-3">No. Pesanan</th>
                        <th class="py-3">Pelanggan</th>
                        <th class="py-3 text-center">Status Bayar</th>
                        <th class="py-3 text-center">Status Pengiriman</th>
                        <th class="py-3 text-right">Total</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($recentOrders as $order)
                        <tr>
                            <td class="py-3 font-mono font-extrabold text-[#FF6A00]">{{ $order->order_number }}</td>
                            <td class="py-3 font-bold text-white">{{ $order->customer_name }}</td>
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
                            <td class="py-3 text-right font-black text-white">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                            <td class="py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="kinetic-btn text-[11px] py-1 px-3">
                                    Proses / Resi
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Chart.js Setup -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu'],
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: [12500000, 18200000, 24000000, 31000000, 29500000, 42000000, 38000000, 54000000],
                    borderColor: '#FF6A00',
                    backgroundColor: 'rgba(255, 106, 0, 0.15)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9CA3AF' } },
                    y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9CA3AF' } }
                }
            }
        });
    });
</script>
@endsection
