@extends('layouts.admin')

@section('title', 'Kelola Voucher Promo - VELOCITY Admin')
@section('page_title', 'Manajemen Promo & Kode Voucher')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

    <!-- Form Create Voucher (4 Cols) -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-[#101114] border border-white/10 rounded-3xl p-6 space-y-4">
            <h3 class="font-extrabold text-sm text-white border-b border-white/10 pb-3 flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4 text-[#FF6A00]"></i> Buat Kode Voucher Baru
            </h3>

            <form action="{{ route('admin.vouchers.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Kode Voucher</label>
                    <input type="text" name="code" placeholder="VELOCITY2026" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2 text-xs text-white uppercase font-bold focus:outline-none focus:border-[#FF6A00]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Tipe Diskon</label>
                    <select name="discount_type" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                        <option value="percentage">Persentase (%)</option>
                        <option value="fixed">Nominal Tetap (Rp)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Jumlah Diskon (% atau Rp)</label>
                    <input type="number" name="discount_amount" placeholder="10 atau 100000" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Minimal Belanja (Rp)</label>
                    <input type="number" name="min_spend" value="1000000" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Maksimal Kuota Pakai</label>
                    <input type="number" name="usage_limit" value="100" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                </div>

                <button type="submit" class="kinetic-btn w-full text-xs py-3">
                    + Terbitkan Voucher
                </button>
            </form>
        </div>
    </div>

    <!-- Voucher List Table (8 Cols) -->
    <div class="lg:col-span-8 bg-[#101114] border border-white/10 rounded-3xl p-6 overflow-hidden space-y-4">
        <h3 class="font-extrabold text-sm text-white border-b border-white/10 pb-3 flex items-center gap-2">
            <i data-lucide="ticket" class="w-4 h-4 text-[#FF6A00]"></i> Daftar Voucher Aktif
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-white/10 text-gray-400 font-bold uppercase">
                        <th class="py-3">Kode</th>
                        <th class="py-3">Nilai Diskon</th>
                        <th class="py-3 text-center">Min. Belanja</th>
                        <th class="py-3 text-center">Pemakaian</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($vouchers as $voucher)
                        <tr>
                            <td class="py-3 font-mono font-extrabold text-[#FF6A00] text-sm">{{ $voucher->code }}</td>
                            <td class="py-3 font-bold text-white">
                                @if($voucher->discount_type === 'percentage')
                                    {{ $voucher->discount_amount }}% Off
                                @else
                                    Rp {{ number_format($voucher->discount_amount, 0, ',', '.') }} Off
                                @endif
                            </td>
                            <td class="py-3 text-center text-gray-300">
                                Rp {{ number_format($voucher->min_spend, 0, ',', '.') }}
                            </td>
                            <td class="py-3 text-center font-bold text-white">
                                {{ $voucher->used_count }} / {{ $voucher->usage_limit }}
                            </td>
                            <td class="py-3 text-right">
                                <form action="{{ route('admin.vouchers.destroy', $voucher->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-rose-400">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
