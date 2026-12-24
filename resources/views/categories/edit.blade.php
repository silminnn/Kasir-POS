@extends('layouts.app')

@section('title', 'Edit Kategori ' . $category->name)
@section('header_title', 'Edit Kategori Produk')
@section('header_subtitle', 'Perbarui informasi nama dan deskripsi kategori')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm p-4 sm:p-6 space-y-5 sm:space-y-6">
        
        <div class="flex items-center justify-between border-b border-[#c4c5d7]/30 pb-3 sm:pb-4">
            <h3 class="font-bold text-sm sm:text-base text-[#0b1c30]">Edit Kategori</h3>
            <a href="{{ route('categories.index') }}" class="text-xs font-semibold text-[#747686] hover:text-[#0037b0] flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Batal</span>
            </a>
        </div>

        @if($errors->any())
            <div class="p-3 sm:p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('categories.update', $category->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-semibold text-[#0b1c30]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Deskripsi (Opsional)</label>
                <textarea name="description" rows="3"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="pt-4 border-t border-[#c4c5d7]/30 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 sm:gap-3">
                <a href="{{ route('categories.index') }}" class="px-5 py-2.5 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655] hover:bg-[#eff4ff] text-center transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-bold text-xs rounded-xl shadow shadow-[#0037b0]/20 flex items-center justify-center gap-2 transition-colors">
                    <span class="material-symbols-outlined text-base">save</span>
                    <span>Perbarui Kategori</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
