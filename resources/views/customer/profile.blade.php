@extends('layouts.app')

@section('title', 'Alamat & Profil - VELOCITY')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-[#121214] border border-white/10 rounded-3xl p-6 sm:p-8 space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-white tracking-tight">ALAMAT & PROFIL</h1>
                <p class="text-xs text-gray-400 mt-1">Lengkapi data pengiriman supaya checkout lebih akurat.</p>
            </div>
            <span class="text-[10px] font-extrabold uppercase px-3 py-1 rounded-full bg-[#FF6A00]/20 text-[#FF6A00]">{{ auth()->user()->role }}</span>
        </div>

        <form action="{{ route('customer.profile.update') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nama</label>
                <input type="text" value="{{ $user->name }}" disabled class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-xs text-gray-400">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Email</label>
                <input type="email" value="{{ $user->email }}" disabled class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-xs text-gray-400">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">No. HP</label>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Kota</label>
                <input type="text" name="city" value="{{ old('city', $user->city) }}" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Alamat Lengkap</label>
                <textarea name="address" rows="4" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">{{ old('address', $user->address) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Kode Pos</label>
                <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
            </div>
            <div class="md:col-span-2 pt-2">
                <button type="submit" class="kinetic-btn text-xs py-3.5 px-6">
                    Simpan Profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
