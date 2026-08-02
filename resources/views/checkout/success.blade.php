@extends('layouts.app')

@section('title', 'Invoice Pesanan ' . $order->order_number . ' - VELOCITY')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">

    <!-- Success Header -->
    <div class="bg-[#121214] border border-white/10 rounded-3xl p-8 text-center space-y-4 mb-8">
        <div class="w-16 h-16 rounded-full bg-green-500/20 text-green-400 border border-green-500/40 flex items-center justify-center mx-auto text-2xl animate-bounce">
            ✓
        </div>
        <h1 class="text-3xl font-black text-white tracking-tight">PESANAN BERHASIL DIBUAT</h1>
        <p class="text-xs text-gray-400">Nomor Pesanan: <strong class="text-[#FF6A00] font-mono text-sm">{{ $order->order_number }}</strong></p>

        <!-- Status Badges -->
        <div class="flex items-center justify-center gap-3 pt-2">
            <span class="text-xs font-extrabold uppercase px-3 py-1 rounded-full {{ $order->payment_status === 'paid' ? 'bg-green-500/20 text-green-400 border border-green-500/40' : 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/40' }}">
                Status Bayar: {{ strtoupper($order->payment_status) }}
            </span>
            <span class="text-xs font-extrabold uppercase px-3 py-1 rounded-full bg-blue-500/20 text-blue-400 border border-blue-500/40">
                Pengiriman: {{ strtoupper($order->shipping_status) }}
            </span>
        </div>
    </div>

    <!-- Midtrans Payment Action Box -->
    @if($order->payment_status !== 'paid')
        <div class="bg-gradient-to-r from-[#FF6A00]/20 to-yellow-500/10 border border-[#FF6A00]/40 rounded-3xl p-6 mb-8 text-center space-y-4 shadow-xl">
            <h3 class="font-extrabold text-white text-base">Selesaikan Pembayaran Pesanan Anda</h3>
            <p class="text-xs text-gray-300 max-w-lg mx-auto">
                Silakan lakukan pembayaran sebesar <strong class="text-white">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong> menggunakan Midtrans Snap API (QRIS, VA Bank, GoPay).
            </p>

            <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                <!-- Midtrans Snap Button -->
                <button id="pay-button" class="kinetic-btn text-xs px-8 py-3.5 glow-orange">
                    <i data-lucide="credit-card" class="w-4 h-4"></i> Bayar Via Midtrans Snap Modal
                </button>

                <!-- Instant Sandbox Demo Mock Payment Button -->
                <form action="{{ route('payment.mock', $order->order_number) }}" method="POST" class="inline-block">
                    @csrf
                    <button type="submit" class="kinetic-btn-outline text-xs px-6 py-3.5 bg-green-500/10 border-green-500 text-green-400 hover:bg-green-500 hover:text-black">
                        ⚡ Simulasi Instant Paid (Demo Test)
                    </button>
                </form>
            </div>
        </div>
    @endif

    <!-- Printable Invoice Details Card -->
    <div class="bg-[#121214] border border-white/10 rounded-3xl p-8 space-y-6" id="printable-invoice">

        <!-- Invoice Header -->
        <div class="flex flex-col sm:flex-row justify-between border-b border-white/10 pb-6 gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-7 h-7 rounded-lg bg-[#FF6A00] text-black font-black flex items-center justify-center text-sm">V</div>
                    <span class="text-xl font-black text-white">VELOCITY<span class="text-[#FF6A00]">.</span></span>
                </div>
                <p class="text-xs text-gray-400">HQ Kinetic Tower Level 42, Jakarta</p>
                <p class="text-xs text-gray-400">support@velocity.com • +62 812 3456 7890</p>
            </div>
            <div class="sm:text-right text-xs">
                <h2 class="text-lg font-black text-white">INVOICE OFFICIAL</h2>
                <p class="text-gray-400 mt-1">Tanggal: <strong class="text-gray-200">{{ $order->created_at->format('d M Y, H:i') }}</strong></p>
                <p class="text-gray-400">Resi: <strong class="text-[#FF6A00]">{{ $order->tracking_number ?? 'Belum Diinput Admin' }}</strong></p>
            </div>
        </div>

        <!-- Shipping Info Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs bg-white/5 p-4 rounded-2xl border border-white/10">
            <div>
                <span class="font-bold text-gray-400 uppercase block mb-1">Tujuan Pengiriman</span>
                <p class="font-extrabold text-white text-sm">{{ $order->customer_name }}</p>
                <p class="text-gray-300 mt-1">{{ $order->shipping_address }}, {{ $order->city }} {{ $order->postal_code }}</p>
                <p class="text-gray-400 mt-1">No. HP: {{ $order->customer_phone }}</p>
                @if($order->shipping_latitude && $order->shipping_longitude)
                    <div class="mt-3 space-y-2">
                        <p class="text-gray-400">Koordinat: <strong class="text-white">{{ $order->shipping_latitude }}, {{ $order->shipping_longitude }}</strong></p>
                        @if($order->shipping_maps_url)
                            <a href="{{ $order->shipping_maps_url }}" target="_blank" rel="noreferrer" class="text-[#FF6A00] font-bold hover:underline inline-flex items-center gap-1">
                                Buka lokasi di Google Maps
                            </a>
                        @endif
                    </div>
                @endif
            </div>
            <div>
                <span class="font-bold text-gray-400 uppercase block mb-1">Metode Pengiriman</span>
                <p class="font-extrabold text-white text-sm">{{ $order->courier }}</p>
                <p class="text-gray-400 mt-1">Status Kurir: <strong class="text-blue-400">{{ strtoupper($order->shipping_status) }}</strong></p>
            </div>
        </div>

        <!-- Ordered Items Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-white/10 text-gray-400 font-bold uppercase">
                        <th class="py-3">Produk Sepatu</th>
                        <th class="py-3 text-center">Varian</th>
                        <th class="py-3 text-center">Harga</th>
                        <th class="py-3 text-center">Jumlah</th>
                        <th class="py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-3 font-extrabold text-white">{{ $item->product_name }}</td>
                            <td class="py-3 text-center text-gray-300">{{ $item->color_name }} / Size {{ $item->size_name }}</td>
                            <td class="py-3 text-center text-gray-300">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="py-3 text-center font-bold text-white">{{ $item->quantity }}</td>
                            <td class="py-3 text-right font-black text-[#FF6A00]">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total Breakdown -->
        <div class="border-t border-white/10 pt-4 flex flex-col items-end text-xs space-y-1">
            <div class="flex justify-between w-64 text-gray-400">
                <span>Subtotal Items:</span>
                <span class="text-white font-bold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($order->discount_amount > 0)
                <div class="flex justify-between w-64 text-green-400">
                    <span>Diskon Voucher:</span>
                    <span class="font-bold">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between w-64 text-gray-400">
                <span>Ongkos Kirim:</span>
                <span class="text-white font-bold">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between w-64 border-t border-white/10 pt-2 text-sm">
                <span class="font-bold text-white">Grand Total:</span>
                <span class="font-black text-[#FF6A00] text-base">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
            </div>
        </div>

    </div>

    <!-- Print & Back Buttons -->
    <div class="flex justify-between items-center mt-6">
        <a href="{{ route('home') }}" class="kinetic-btn-outline text-xs py-2.5 px-5">
            ← Kembali ke Beranda
        </a>
        <button onclick="window.print()" class="kinetic-btn text-xs py-2.5 px-5">
            <i data-lucide="printer" class="w-4 h-4"></i> Cetak / Save Invoice PDF
        </button>
    </div>

</div>

<!-- Midtrans Snap Script -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $snapClientKey }}"></script>
<script>
    const payButton = document.getElementById('pay-button');
    if (payButton) {
        payButton.addEventListener('click', function () {
            window.snap.pay('{{ $order->snap_token }}', {
                onSuccess: function(result){
                    alert('Pembayaran Sukses!');
                    location.reload();
                },
                onPending: function(result){
                    alert('Menunggu pembayaran Anda...');
                    location.reload();
                },
                onError: function(result){
                    alert('Pembayaran gagal atau dibatalkan.');
                }
            });
        });
    }
</script>
@endsection
