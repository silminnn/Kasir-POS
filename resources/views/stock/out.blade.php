@extends('layouts.app')

@section('title', 'Pencatatan Stok Keluar')
@section('header_title', 'Stok Keluar / Kerusakan')
@section('header_subtitle', 'Pengurangan stok akibat kerusakan, kadaluarsa, atau penggunaan internal')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm p-4 sm:p-6 space-y-5 sm:space-y-6">
        
        <div class="flex items-center justify-between border-b border-[#c4c5d7]/30 pb-3 sm:pb-4">
            <h3 class="font-bold text-sm sm:text-base text-[#0b1c30] flex items-center gap-2">
                <span class="material-symbols-outlined text-rose-600">remove_circle</span>
                <span>Formulir Stok Keluar</span>
            </h3>
            <a href="{{ route('stock.index') }}" class="text-xs font-semibold text-[#747686] hover:text-[#0037b0] flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Batal</span>
            </a>
        </div>

        @if($errors->any())
            <div class="p-3 sm:p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('stock.out') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Pilih Produk</label>
                <select name="product_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-semibold">
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->code }} - {{ $p->name }} (Stok: {{ $p->formatted_stock }} {{ $p->unit }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Jumlah Pengurangan (Qty / Berat)</label>
                <input type="number" step="any" min="0.001" name="quantity" required placeholder="Contoh: 5 atau 1.25"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-sm font-bold text-rose-600">
                <p class="text-[10px] text-[#747686] mt-1">Gunakan titik (.) untuk angka desimal, cth: 0.75 kg</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Alasan / Catatan</label>
                <textarea name="notes" rows="3" required placeholder="Contoh: Rusak / basi / dipakai sampel tes rasa..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium"></textarea>
            </div>

            <div class="pt-4 border-t border-[#c4c5d7]/30 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 sm:gap-3">
                <a href="{{ route('stock.index') }}" class="px-5 py-2.5 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655] hover:bg-[#eff4ff] text-center transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow flex items-center justify-center gap-2 transition-colors">
                    <span class="material-symbols-outlined text-base">check_circle</span>
                    <span>Simpan Stok Keluar</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
