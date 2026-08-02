@extends('layouts.app')

@section('title', 'Daftar Akun Baru - VELOCITY')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-[#121214] border border-white/10 rounded-3xl p-8 space-y-6 shadow-2xl">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-2xl bg-[#FF6A00] text-black font-black text-2xl flex items-center justify-center mx-auto shadow-lg">V</div>
            <h1 class="text-2xl font-black text-white tracking-tight">REGISTRASI AKUN BARU</h1>
            <p class="text-xs text-gray-400">Bergabung dengan ekosistem Kinetic Luxury Footwear.</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">No. HP</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                <p class="text-[11px] text-gray-500 mt-1">Nomor ini dipakai untuk verifikasi OTP.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
            </div>

            <button type="submit" class="kinetic-btn w-full text-xs py-3.5">
                Buat Akun Sekarang <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <p class="text-center text-xs text-gray-400">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-[#FF6A00] font-bold hover:underline">Masuk Sekarang</a>
        </p>
    </div>
</div>
@endsection
