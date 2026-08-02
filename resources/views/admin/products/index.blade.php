@extends('layouts.admin')

@section('title', 'Kelola Produk Sepatu - VELOCITY Admin')
@section('page_title', 'Manajemen Produk Sepatu')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-[#101114] border border-white/10 p-6 rounded-3xl">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk sepatu..." class="bg-white/5 border border-white/15 rounded-xl px-4 py-2 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-[#FF6A00]">
            <button type="submit" class="kinetic-btn text-xs py-2 px-4">Cari</button>
        </form>

        <a href="{{ route('admin.products.create') }}" class="kinetic-btn text-xs py-3 px-6 shadow-lg glow-orange">
            <i data-lucide="plus-circle" class="w-4 h-4"></i> + Tambah Sepatu Baru
        </a>
    </div>

    <!-- Product Datatable -->
    <div class="bg-[#101114] border border-white/10 rounded-3xl p-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-white/10 text-gray-400 font-bold uppercase">
                        <th class="py-3">Produk</th>
                        <th class="py-3">Kategori & Brand</th>
                        <th class="py-3 text-center">Harga</th>
                        <th class="py-3 text-center">Stok Total</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($products as $product)
                        <tr>
                            <td class="py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->primaryImage ? $product->primaryImage->image_path : '' }}" class="w-12 h-12 rounded-xl object-cover bg-black/40 border border-white/10">
                                    <div>
                                        <h4 class="font-extrabold text-white text-sm line-clamp-1">{{ $product->name }}</h4>
                                        <span class="text-[10px] text-gray-400">Slug: {{ $product->slug }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="font-bold text-[#FF6A00] block">{{ $product->category->name ?? '-' }}</span>
                                <span class="text-[10px] text-gray-400">{{ $product->brand->name ?? '-' }}</span>
                            </td>
                            <td class="py-3 text-center font-black text-white">
                                Rp {{ number_format($product->effective_price, 0, ',', '.') }}
                            </td>
                            <td class="py-3 text-center font-extrabold text-white">
                                {{ $product->total_stock }} Varian
                            </td>
                            <td class="py-3 text-center">
                                @if($product->is_flash_sale)
                                    <span class="bg-[#FF6A00]/20 text-[#FF6A00] text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase">Flash Sale</span>
                                @elseif($product->is_featured)
                                    <span class="bg-blue-500/20 text-blue-400 text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase">Featured</span>
                                @else
                                    <span class="bg-white/10 text-gray-400 text-[10px] px-2.5 py-1 rounded-full uppercase">Standard</span>
                                @endif
                            </td>
                            <td class="py-3 text-right space-x-2">
                                <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="p-2 text-gray-400 hover:text-white inline-block" title="Lihat Front">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-rose-400" title="Hapus Produk">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </div>

</div>
@endsection
