@extends('layouts.admin')

@section('title', 'Data Akun User - VELOCITY Admin')
@section('page_title', 'Data Akun User')

@section('content')
<div class="space-y-6">
    <div class="bg-[#101114] border border-white/10 rounded-3xl p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-white tracking-tight">DATA AKUN USER</h1>
                <p class="text-xs text-gray-400 mt-1">Daftar akun customer dan admin. Password tidak ditampilkan demi keamanan.</p>
            </div>
            <div class="text-xs text-gray-400 bg-white/5 px-4 py-2 rounded-xl border border-white/10">
                Total akun: <span class="text-white font-bold">{{ $users->total() }}</span>
            </div>
        </div>
        <div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#FF6A00] text-black text-xs font-extrabold">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Buat Akun Baru
            </a>
        </div>
    </div>

    <div class="bg-[#101114] border border-white/10 rounded-3xl p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-white/10 text-gray-400 font-bold uppercase">
                        <th class="py-3">Nama</th>
                        <th class="py-3">Email</th>
                        <th class="py-3 text-center">Role</th>
                        <th class="py-3">No. HP</th>
                        <th class="py-3">Alamat</th>
                        <th class="py-3">Kota</th>
                        <th class="py-3">Kode Pos</th>
                        <th class="py-3">Terdaftar</th>
                        @if(auth()->user()?->isAdmin())
                            <th class="py-3 text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($users as $user)
                        <tr>
                            <td class="py-3 font-bold text-white">{{ $user->name }}</td>
                            <td class="py-3 text-gray-300">{{ $user->email }}</td>
                            <td class="py-3 text-center">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $user->isAdmin() ? 'bg-[#FF6A00]/20 text-[#FF6A00]' : ($user->isStaff() ? 'bg-emerald-500/20 text-emerald-400' : 'bg-blue-500/20 text-blue-400') }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="py-3 text-gray-300">{{ $user->phone ?? '-' }}</td>
                            <td class="py-3 text-gray-300 max-w-[260px] truncate">{{ $user->address ?? '-' }}</td>
                            <td class="py-3 text-gray-300">{{ $user->city ?? '-' }}</td>
                            <td class="py-3 text-gray-300">{{ $user->postal_code ?? '-' }}</td>
                            <td class="py-3 text-gray-300">{{ $user->created_at?->format('d M Y') }}</td>
                            @if(auth()->user()?->isAdmin())
                                <td class="py-3 text-right">
                                    @if(auth()->id() !== $user->id && !$user->isAdmin())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $user->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-2 rounded-xl bg-red-500/20 text-red-300 hover:bg-red-500/30 font-bold">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pt-6">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
