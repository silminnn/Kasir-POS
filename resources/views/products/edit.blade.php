@extends('layouts.app')

@section('title', 'Edit Produk ' . $product->name)
@section('header_title', 'Edit Produk')
@section('header_subtitle', 'Perbarui informasi, foto, dan harga produk')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm p-4 sm:p-6 space-y-5 sm:space-y-6">
        
        <div class="flex items-center justify-between border-b border-[#c4c5d7]/30 pb-3 sm:pb-4">
            <h3 class="font-bold text-sm sm:text-base text-[#0b1c30]">Edit Data Produk</h3>
            <a href="{{ route('products.index') }}" class="text-xs font-semibold text-[#747686] hover:text-[#0037b0] flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Kembali</span>
            </a>
        </div>

        @if($errors->any())
            <div class="p-3 sm:p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium space-y-1">
                @foreach($errors->all() as $err)
                    <p>• {{ $err }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Foto Produk Upload -->
            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Foto Produk</label>
                <div class="flex flex-col min-[450px]:flex-row items-start min-[450px]:items-center gap-3 sm:gap-4">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-[#eff4ff] border-2 border-dashed border-[#c4c5d7] flex items-center justify-center overflow-hidden shrink-0 relative" id="imagePreviewContainer">
                        @if($product->image_url)
                            <img id="imagePreview" src="{{ $product->image_url }}" class="w-full h-full object-cover">
                            <span class="material-symbols-outlined text-2xl sm:text-3xl text-[#747686] hidden" id="placeholderIcon">image</span>
                        @else
                            <span class="material-symbols-outlined text-2xl sm:text-3xl text-[#747686]" id="placeholderIcon">image</span>
                            <img id="imagePreview" class="hidden w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="space-y-1.5 flex-1 min-w-0 w-full">
                        <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewFileImage(this)"
                               class="block w-full text-xs text-[#747686] file:mr-3 file:py-2 file:px-3 sm:file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0037b0] file:text-white hover:file:bg-[#1d4ed8] cursor-pointer">
                        <p class="text-[11px] text-[#747686]">Pilih file baru jika ingin mengubah foto. Format: JPG, PNG, WEBP (Max 2MB).</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Kode Produk</label>
                    <input type="text" name="code" value="{{ old('code', $product->code) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-mono font-bold text-[#0037b0]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Kategori</label>
                    <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-semibold text-[#0b1c30]">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Harga HPP / Modal (Rp)</label>
                    <input type="number" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" required min="0"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Harga Jual Kasir (Rp)</label>
                    <input type="number" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required min="0"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-bold text-[#0037b0]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Satuan Produk</label>
                    <input type="text" list="unitSuggestionsEdit" id="unitInputEdit" name="unit" value="{{ old('unit', $product->unit) }}" required
                           placeholder="kg, gram, porsi, bungkus..."
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
                    <datalist id="unitSuggestionsEdit">
                        <option value="kg">Kilogram (kg) - Timbangan</option>
                        <option value="gram">Gram (g) - Timbangan</option>
                        <option value="ons">Ons - Timbangan</option>
                        <option value="porsi">Porsi</option>
                        <option value="pcs">Pcs</option>
                        <option value="bungkus">Bungkus</option>
                        <option value="gelas">Gelas</option>
                        <option value="liter">Liter</option>
                    </datalist>
                    <div class="flex flex-wrap gap-1 mt-1.5">
                        <button type="button" onclick="document.getElementById('unitInputEdit').value='kg'" class="px-1.5 py-0.5 rounded bg-[#eff4ff] text-[10px] font-bold text-[#0037b0] hover:bg-[#cad3ff]">kg (timbang)</button>
                        <button type="button" onclick="document.getElementById('unitInputEdit').value='gram'" class="px-1.5 py-0.5 rounded bg-[#eff4ff] text-[10px] font-bold text-[#0037b0] hover:bg-[#cad3ff]">gram</button>
                        <button type="button" onclick="document.getElementById('unitInputEdit').value='porsi'" class="px-1.5 py-0.5 rounded bg-[#f8f9ff] border border-[#c4c5d7] text-[10px] font-semibold text-[#434655] hover:bg-[#eff4ff]">porsi</button>
                        <button type="button" onclick="document.getElementById('unitInputEdit').value='pcs'" class="px-1.5 py-0.5 rounded bg-[#f8f9ff] border border-[#c4c5d7] text-[10px] font-semibold text-[#434655] hover:bg-[#eff4ff]">pcs</button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Status</label>
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-bold">
                        <option value="active" {{ $product->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $product->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-[#c4c5d7]/30 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 sm:gap-3">
                <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655] hover:bg-[#eff4ff] text-center transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-bold text-xs rounded-xl shadow-md shadow-[#0037b0]/20 flex items-center justify-center gap-2 transition-colors">
                    <span class="material-symbols-outlined text-base">save</span>
                    <span>Perbarui Produk</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewFileImage(input) {
        const preview = document.getElementById('imagePreview');
        const icon = document.getElementById('placeholderIcon');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (icon) icon.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
