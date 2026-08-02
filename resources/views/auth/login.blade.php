@extends('layouts.app')

@section('title', 'Masuk Akun - VELOCITY')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-[#121214] border border-white/10 rounded-3xl p-8 space-y-6 shadow-2xl">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-2xl bg-[#FF6A00] text-black font-black text-2xl flex items-center justify-center mx-auto shadow-lg">V</div>
            <h1 class="text-2xl font-black text-white tracking-tight">MASUK AKUN VELOCITY</h1>
            <p class="text-xs text-gray-400">Silakan masuk untuk mengelola pesanan dan wishlist Anda.</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
            </div>

            <button type="submit" class="kinetic-btn w-full text-xs py-3.5">
                Masuk Sekarang <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('password.request') }}" class="text-xs font-bold text-gray-400 hover:text-[#FF6A00] hover:underline">
                Lupa password?
            </a>
        </div>

        <p class="text-center text-xs text-gray-400">
            Belum punya akun? <a href="{{ route('register') }}" class="text-[#FF6A00] font-bold hover:underline">Daftar Akun Baru</a>
        </p>
    </div>
</div>
@endsection
