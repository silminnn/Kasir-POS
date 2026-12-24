@extends('layouts.app')

@section('title', 'Kategori Produk')
@section('header_title', 'Manajemen Kategori Produk')
@section('header_subtitle', 'Kelola kategori produk untuk pengelompokan menu di kasir')

@section('content')
<div class="space-y-4 sm:space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 sm:gap-4 bg-white p-3.5 sm:p-4 rounded-2xl border border-[#c4c5d7]/30 shadow-sm">
        <form method="GET" action="{{ route('categories.index') }}" class="flex-1 min-w-0">
            <div class="relative w-full sm:w-72">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#747686] text-lg">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kategori..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
            </div>
        </form>

        <a href="{{ route('categories.create') }}" class="px-4 py-2.5 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-bold text-xs rounded-xl shadow-md shadow-[#0037b0]/20 flex items-center justify-center gap-2 shrink-0 transition-colors">
            <span class="material-symbols-outlined text-base">add</span>
            <span>Tambah Kategori Baru</span>
        </a>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[550px] text-left text-xs">
                <thead>
                    <tr class="bg-[#f8f9ff] text-[#747686] font-bold uppercase border-b border-[#c4c5d7]/30">
                        <th class="py-3.5 px-4">Nama Kategori</th>
                        <th class="py-3.5 px-4">Slug</th>
                        <th class="py-3.5 px-4">Deskripsi</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Produk</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c4c5d7]/20">
                    @forelse($categories as $cat)
                    <tr class="hover:bg-[#eff4ff]/30 transition-colors">
                        <td class="py-3 px-4 font-bold text-[#0b1c30] whitespace-nowrap">{{ $cat->name }}</td>
                        <td class="py-3 px-4 font-mono text-[#0037b0] whitespace-nowrap">{{ $cat->slug }}</td>
                        <td class="py-3 px-4 text-[#747686]">{{ $cat->description ?? '-' }}</td>
                        <td class="py-3 px-4 text-center font-bold whitespace-nowrap">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] bg-[#eff4ff] text-[#0037b0] border border-[#cad3ff]">
                                {{ $cat->products_count }} produk
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('categories.edit', $cat->id) }}" class="p-1.5 rounded-lg text-[#0037b0] hover:bg-[#eff4ff]" title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </a>
                                <form method="POST" action="{{ route('categories.destroy', $cat->id) }}" onsubmit="return confirm('Hapus kategori ini?')" class="inline">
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
                        <td colspan="5" class="py-8 text-center text-[#747686]">Belum ada kategori terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 sm:p-4 border-t border-[#c4c5d7]/30 bg-[#f8f9ff]">
            {{ $categories->links() }}
        </div>
    </div>

</div>
@endsection
