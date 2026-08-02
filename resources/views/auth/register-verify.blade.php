@extends('layouts.app')

@section('title', 'Verifikasi No. HP - VELOCITY')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-[#121214] border border-white/10 rounded-3xl p-8 space-y-6 shadow-2xl">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-2xl bg-[#FF6A00] text-black font-black text-2xl flex items-center justify-center mx-auto shadow-lg">V</div>
            <h1 class="text-2xl font-black text-white tracking-tight">VERIFIKASI OTP</h1>
            <p class="text-xs text-gray-400">Masukkan kode 6 digit yang dikirim ke nomor {{ $pending['phone'] }}.</p>
        </div>

        <form action="{{ route('register.verify.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Kode OTP</label>
                <input type="text" name="otp" value="{{ old('otp') }}" inputmode="numeric" maxlength="6" required class="w-full tracking-[0.4em] text-center bg-white/5 border border-white/15 rounded-xl px-4 py-3 text-base text-white focus:outline-none focus:border-[#FF6A00]">
            </div>

            <button type="submit" class="kinetic-btn w-full text-xs py-3.5">
                Verifikasi Nomor HP <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <p class="text-center text-xs text-gray-400">
            Kalau belum dapat kode, coba daftar ulang atau cek nomor yang dimasukkan.
        </p>
    </div>
</div>
@endsection
