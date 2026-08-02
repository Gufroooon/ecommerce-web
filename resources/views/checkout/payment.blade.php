@extends('layouts.app')

@section('title', 'Bayar Pesanan - VELOCITY')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="bg-[#121214] border border-white/10 rounded-3xl p-8 space-y-6 text-center">
        <div class="w-16 h-16 rounded-full bg-[#FF6A00]/20 border border-[#FF6A00]/40 text-[#FF6A00] flex items-center justify-center mx-auto text-2xl">
            $
        </div>
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight">Selesaikan Pembayaran</h1>
            <p class="text-xs text-gray-400 mt-2">Pesanan belum dibuat. Setelah pembayaran berhasil, pesanan akan otomatis diproses.</p>
        </div>

        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-left space-y-2 text-xs">
            <div class="flex justify-between"><span class="text-gray-400">Nama</span><span class="text-white font-bold">{{ $checkout['customer_name'] }}</span></div>
            <div class="flex justify-between"><span class="text-gray-400">Kurir</span><span class="text-white font-bold">{{ $checkout['courier'] }}</span></div>
            <div class="flex justify-between"><span class="text-gray-400">Total Bayar</span><span class="text-[#FF6A00] font-black">Rp {{ number_format($checkout['grand_total'], 0, ',', '.') }}</span></div>
        </div>

        <button id="pay-button" class="kinetic-btn text-xs px-8 py-3.5 glow-orange">
            <i data-lucide="credit-card" class="w-4 h-4"></i> Bayar Sekarang
        </button>

        <p class="text-[11px] text-gray-500">Setelah sukses, order akan dibuat otomatis dan kamu akan diarahkan ke invoice.</p>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $snapClientKey }}"></script>
<script>
    const payButton = document.getElementById('pay-button');
    if (payButton) {
        payButton.addEventListener('click', function () {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: async function () {
                    const response = await fetch('{{ route('checkout.finalize') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    });
                    const data = await response.json();
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    }
                },
                onPending: function () {
                    alert('Pembayaran belum selesai.');
                },
                onError: function () {
                    alert('Pembayaran gagal atau dibatalkan.');
                }
            });
        });
    }
</script>
@endsection
