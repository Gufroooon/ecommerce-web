@extends('layouts.app')

@section('title', 'One-Page Checkout - VELOCITY')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{
    selectedShippingCost: 45000,
    selectedCourier: 'JNE Express (YES 1-Day)',
    subtotal: {{ $subtotal }},
    discount: {{ $discount }},
    shippingLatitude: '{{ old('shipping_latitude') }}',
    shippingLongitude: '{{ old('shipping_longitude') }}',
    shippingMapsUrl: '{{ old('shipping_maps_url') }}',
    locationLabel: '',
    setCurrentLocation() {
        if (!navigator.geolocation) {
            alert('Browser kamu belum mendukung geolocation.');
            return;
        }

        navigator.geolocation.getCurrentPosition((position) => {
            this.shippingLatitude = position.coords.latitude.toFixed(7);
            this.shippingLongitude = position.coords.longitude.toFixed(7);
            this.shippingMapsUrl = `https://www.google.com/maps?q=${this.shippingLatitude},${this.shippingLongitude}`;
            this.locationLabel = 'Lokasi berhasil diambil dari browser';
        }, () => {
            alert('Gagal mengambil lokasi. Coba izinkan akses lokasi browser.');
        }, { enableHighAccuracy: true, timeout: 10000 });
    }
}">

    <div class="flex items-center gap-3 mb-8">
        <div class="w-10 h-10 rounded-2xl bg-[#FF6A00] text-black font-black flex items-center justify-center text-xl">✓</div>
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight">ONE-PAGE CHECKOUT</h1>
            <p class="text-xs text-gray-400">Lengkapi alamat pengiriman dan pilih ekspedisi kurir Anda.</p>
        </div>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <input type="hidden" name="shipping_cost" :value="selectedShippingCost">
        <input type="hidden" name="courier" :value="selectedCourier">
        <input type="hidden" name="shipping_latitude" :value="shippingLatitude">
        <input type="hidden" name="shipping_longitude" :value="shippingLongitude">
        <input type="hidden" name="shipping_maps_url" :value="shippingMapsUrl">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- Left Shipping & Customer Form (7 Cols) -->
            <div class="lg:col-span-7 space-y-6">

                <!-- 1. Data Pemesan & Alamat -->
                <div class="bg-[#121214] border border-white/10 rounded-3xl p-6 sm:p-8 space-y-5">
                    <h3 class="font-extrabold text-base text-white border-b border-white/10 pb-3 flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-5 h-5 text-[#FF6A00]"></i> 1. Informasi Alamat Pengiriman
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nama Lengkap Penerima</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', $user->name ?? '') }}" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Email Aktif</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email', $user->email ?? '') }}" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nomor WhatsApp / HP</label>
                        <input type="tel" name="customer_phone" value="{{ old('customer_phone', $user->phone ?? '') }}" placeholder="08xxxxxxxxxx" required minlength="10" maxlength="20" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                        <p class="text-[11px] text-gray-500 mt-1">Gunakan nomor aktif yang bisa dihubungi kurir.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Alamat Lengkap</label>
                        <textarea name="shipping_address" rows="3" required minlength="15" maxlength="500" placeholder="Masukkan alamat lengkap, patokan, RT/RW, dan detail penting lainnya" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">{{ old('shipping_address', $user->address ?? '') }}</textarea>
                        <p class="text-[11px] text-gray-500 mt-1">Isi alamat yang jelas supaya kurir tidak salah antar.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Kota / Kabupaten</label>
                            <input type="text" name="city" value="{{ old('city', $user->city ?? '') }}" placeholder="Contoh: Jakarta Pusat" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Kode Pos</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code ?? '') }}" placeholder="Contoh: 10220" required minlength="4" maxlength="10" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-3">
                            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Titik Lokasi Google Maps</label>
                            <button type="button" @click="setCurrentLocation()" class="text-[11px] font-bold text-[#FF6A00] hover:underline">
                                Ambil Lokasi Saya
                            </button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" x-model="shippingLatitude" placeholder="Latitude" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                            <input type="text" x-model="shippingLongitude" placeholder="Longitude" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <a :href="shippingMapsUrl || '#'" target="_blank" rel="noreferrer" class="kinetic-btn-outline text-[11px] py-2 px-4" :class="!shippingMapsUrl ? 'pointer-events-none opacity-50' : ''">
                                Buka di Google Maps
                            </a>
                            <span x-show="locationLabel" x-text="locationLabel" class="text-[11px] text-green-400 font-semibold"></span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Catatan Tambahan (Opsional)</label>
                        <input type="text" name="notes" placeholder="Contoh: Titipkan di pos satpam jika rumah kosong." class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                    </div>
                </div>

                <!-- 2. Ekspedisi Kurir -->
                <div class="bg-[#121214] border border-white/10 rounded-3xl p-6 sm:p-8 space-y-4">
                    <h3 class="font-extrabold text-base text-white border-b border-white/10 pb-3 flex items-center gap-2">
                        <i data-lucide="truck" class="w-5 h-5 text-blue-400"></i> 2. Pilih Kurir Pengiriman
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($couriers as $c)
                            <label @click="selectedShippingCost = {{ $c['cost'] }}; selectedCourier = '{{ $c['name'] }}'" class="cursor-pointer">
                                <input type="radio" name="courier_option" class="peer hidden" {{ $loop->first ? 'checked' : '' }}>
                                <div class="p-4 rounded-2xl border bg-white/5 peer-checked:border-[#FF6A00] peer-checked:bg-[#FF6A00]/10 border-white/10 transition-all">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <span class="font-extrabold text-xs text-white block">{{ $c['name'] }}</span>
                                            <span class="text-[10px] text-gray-400">Estimasi: {{ $c['etd'] }}</span>
                                        </div>
                                        <span class="text-xs font-bold text-[#FF6A00]">Rp {{ number_format($c['cost'], 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

            </div>

            <!-- Right Order Summary & Midtrans Payment Trigger (5 Cols) -->
            <div class="lg:col-span-5 space-y-6">

                <div class="bg-[#121214] border border-white/10 rounded-3xl p-6 sm:p-8 space-y-6">
                    <h3 class="font-extrabold text-base text-white border-b border-white/10 pb-3 flex items-center gap-2">
                        <i data-lucide="shopping-bag" class="w-5 h-5 text-green-400"></i> Ringkasan Pesanan ({{ count($cart) }} Item)
                    </h3>

                    <!-- Mini Cart List -->
                    <div class="space-y-3 max-h-60 overflow-y-auto pr-1">
                        @foreach($cart as $item)
                            <div class="flex items-center gap-3 text-xs">
                                <img src="{{ $item['image'] }}" class="w-12 h-12 rounded-lg object-cover bg-black/40 border border-white/10">
                                <div class="flex-1">
                                    <h4 class="font-bold text-white line-clamp-1">{{ $item['name'] }}</h4>
                                    <p class="text-gray-400 text-[10px]">{{ $item['color'] }} / Ukuran {{ $item['size'] }} (x{{ $item['quantity'] }})</p>
                                </div>
                                <span class="font-bold text-white">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Detailed Price Breakdown -->
                    <div class="border-t border-white/10 pt-4 space-y-2 text-xs text-gray-300">
                        <div class="flex justify-between">
                            <span>Subtotal Produk</span>
                            <span class="font-bold text-white">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if($discount > 0)
                            <div class="flex justify-between text-green-400">
                                <span>Diskon Voucher</span>
                                <span class="font-bold">- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span>Ongkos Kirim (<span x-text="selectedCourier"></span>)</span>
                            <span class="font-bold text-white">Rp <span x-text="new Intl.NumberFormat('id-ID').format(selectedShippingCost)"></span></span>
                        </div>
                    </div>

                    <div class="border-t border-white/10 pt-4 flex justify-between items-baseline">
                        <span class="text-sm font-bold text-white">Total Tagihan</span>
                        <span class="text-2xl font-black text-[#FF6A00]">
                            Rp <span x-text="new Intl.NumberFormat('id-ID').format(Math.max(0, subtotal - discount) + selectedShippingCost)"></span>
                        </span>
                    </div>

                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4 text-xs text-gray-400 space-y-2">
                        <div class="flex items-center gap-2 text-white font-bold">
                            <i data-lucide="lock" class="w-4 h-4 text-[#FF6A00]"></i> Midtrans Secure Payment API
                        </div>
                        <p class="text-[11px]">Metode pembayaran QRIS, Virtual Account (BCA, Mandiri, BNI), dan E-Wallet akan langsung terbuka via Midtrans Snap.</p>
                    </div>

                    <button type="submit" class="kinetic-btn w-full text-xs py-4 glow-orange text-center">
                        Buat Pesanan & Bayar Sekarang <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>

            </div>

        </div>
    </form>
</div>
@endsection
