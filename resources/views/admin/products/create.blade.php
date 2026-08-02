@extends('layouts.admin')

@section('title', 'Tambah Sepatu Baru - VELOCITY Admin')
@section('page_title', 'Form Tambah Produk Sepatu Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-[#101114] border border-white/10 rounded-3xl p-8 space-y-6">

        <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nama Sepatu</label>
                    <input type="text" name="name" placeholder="Contoh: Nike Zoom Kinetic Alpha" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Kategori</label>
                    <select name="category_id" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Merek (Brand)</label>
                    <select name="brand_id" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Harga Normal (Rp)</label>
                    <input type="number" name="price" placeholder="2500000" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Harga Diskon / Sale (Opsional)</label>
                    <input type="number" name="sale_price" placeholder="2100000" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Deskripsi Lengkap</label>
                <textarea name="description" rows="4" required placeholder="Tuliskan deskripsi fitur dan material sepatu..." class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">URL Gambar Utama</label>
                    <input type="url" name="primary_image_url" value="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1000" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-300 uppercase mb-1">URL Gambar Sekunder</label>
                    <input type="url" name="secondary_image_url" value="https://images.unsplash.com/photo-1608231387042-66d1773070a5?q=80&w=1000" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-[#FF6A00]">
                </div>
            </div>

            <!-- Specs Builder -->
            <div class="border-t border-white/10 pt-4 space-y-3">
                <h4 class="text-xs font-extrabold text-white uppercase">Spesifikasi Teknis</h4>
                <div class="grid grid-cols-3 gap-3">
                    <input type="text" name="spec_upper" placeholder="Upper Material (Flyknit)" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white">
                    <input type="text" name="spec_midsole" placeholder="Midsole (Carbon Plate)" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white">
                    <input type="text" name="spec_outsole" placeholder="Outsole (Rubber Waffle)" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white">
                </div>
            </div>

            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 cursor-pointer text-xs text-gray-300">
                    <input type="checkbox" name="is_featured" value="1" class="rounded border-white/20 bg-white/5 text-[#FF6A00]">
                    <span>Tampilkan di Koleksi Unggulan (Featured)</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer text-xs text-gray-300">
                    <input type="checkbox" name="is_flash_sale" value="1" class="rounded border-white/20 bg-white/5 text-[#FF6A00]">
                    <span>Aktifkan Flash Sale</span>
                </label>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                <a href="{{ route('admin.products.index') }}" class="kinetic-btn-outline text-xs py-3 px-6">Batal</a>
                <button type="submit" class="kinetic-btn text-xs py-3 px-8 shadow-lg">Simpan & Generasi Varian</button>
            </div>

        </form>

    </div>

</div>
@endsection
