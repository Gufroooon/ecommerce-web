@extends('layouts.admin')

@section('title', 'Buat Akun Baru - VELOCITY Admin')
@section('page_title', 'Buat Akun Baru')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="bg-[#101114] border border-white/10 rounded-3xl p-6">
        <h1 class="text-2xl font-black text-white">BUAT AKUN BARU</h1>
        <p class="text-xs text-gray-400 mt-1">Admin bisa membuat akun dengan role admin, staff, atau customer.</p>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST" class="bg-[#101114] border border-white/10 rounded-3xl p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf
        <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white">
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white">
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Password</label>
            <input type="password" name="password" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white">
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white">
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Role</label>
            <select name="role" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white">
                @foreach($roles as $role)
                    <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">No. HP</label>
            <input type="tel" name="phone" value="{{ old('phone') }}" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Alamat</label>
            <textarea name="address" rows="3" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white">{{ old('address') }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Kota</label>
            <input type="text" name="city" value="{{ old('city') }}" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white">
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Kode Pos</label>
            <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white">
        </div>
        <div class="md:col-span-2 pt-2">
            <button type="submit" class="kinetic-btn text-xs py-3.5 px-6">Buat Akun</button>
        </div>
    </form>
</div>
@endsection
