@extends('layouts.app')

@section('title', 'Daftar Produk')
@section('header_title', 'Manajemen Produk')
@section('header_subtitle', 'Kelola daftar produk, foto, harga pokok (HPP), harga jual, dan ketersediaan')

@section('content')
<div class="space-y-4 sm:space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 sm:gap-4 bg-white p-3.5 sm:p-4 rounded-2xl border border-[#c4c5d7]/30 shadow-sm">
        
        <!-- Filter Form -->
        <form method="GET" action="{{ route('products.index') }}" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5 sm:gap-3 flex-1 min-w-0">
            <div class="relative flex-1 min-w-[180px]">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#747686] text-lg">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
            </div>

            <select name="category_id" onchange="this.form.submit()" class="py-2 px-3 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655]">
                <option value="all">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </form>

        <!-- Add Product Button -->
        <a href="{{ route('products.create') }}" class="px-4 py-2.5 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-bold text-xs rounded-xl shadow-md shadow-[#0037b0]/20 flex items-center justify-center gap-2 shrink-0 transition-colors">
            <span class="material-symbols-outlined text-base">add</span>
            <span>Tambah Produk Baru</span>
        </a>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-xs">
                <thead>
                    <tr class="bg-[#f8f9ff] text-[#747686] font-bold uppercase border-b border-[#c4c5d7]/30">
                        <th class="py-3.5 px-4">Foto</th>
                        <th class="py-3.5 px-4">Kode</th>
                        <th class="py-3.5 px-4">Nama Produk</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4 text-right">Harga HPP</th>
                        <th class="py-3.5 px-4 text-right">Harga Jual</th>
                        <th class="py-3.5 px-4 text-center">Stok</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c4c5d7]/20">
                    @forelse($products as $prod)
                    <tr class="hover:bg-[#eff4ff]/30 transition-colors">
                        <td class="py-2.5 px-4">
                            <div class="w-10 h-10 rounded-xl bg-[#eff4ff] border border-[#c4c5d7]/30 flex items-center justify-center overflow-hidden shrink-0">
                                @if($prod->image_url)
                                    <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="material-symbols-outlined text-xl text-[#747686]">restaurant</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3 px-4 font-mono font-bold text-[#0037b0] whitespace-nowrap">{{ $prod->code }}</td>
                        <td class="py-3 px-4 font-semibold text-[#0b1c30] whitespace-nowrap">{{ $prod->name }}</td>
                        <td class="py-3 px-4 text-[#747686] whitespace-nowrap">{{ $prod->categoryObj->name ?? $prod->category }}</td>
                        <td class="py-3 px-4 text-right font-medium text-[#747686] whitespace-nowrap">Rp {{ number_format($prod->cost_price, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right font-bold text-[#0037b0] whitespace-nowrap">Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <span class="inline-block px-2.5 py-0.5 rounded-full font-bold text-[11px] {{ $prod->stock > 10 ? 'bg-emerald-100 text-emerald-800' : ($prod->stock > 0 ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                {{ $prod->formatted_stock }} {{ $prod->unit }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 rounded-full font-bold text-[10px] uppercase {{ $prod->status === 'active' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $prod->status }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('products.edit', $prod->id) }}" class="p-1.5 rounded-lg text-[#0037b0] hover:bg-[#eff4ff]" title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </a>
                                <form method="POST" action="{{ route('products.destroy', $prod->id) }}" onsubmit="return confirm('Yakin ingin menghapus produk ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50" title="Hapus">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-8 text-center text-[#747686]">Tidak ada data produk ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 sm:p-4 border-t border-[#c4c5d7]/30 bg-[#f8f9ff]">
            {{ $products->links() }}
        </div>
    </div>

</div>
@endsection
