@extends('layouts.app')

@section('title', 'Tambah Produk Baru')
@section('header_title', 'Tambah Produk Baru')
@section('header_subtitle', 'Isi data rinci produk dan unggah foto untuk ditambahkan ke sistem kasir')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm p-4 sm:p-6 space-y-5 sm:space-y-6">
        
        <div class="flex items-center justify-between border-b border-[#c4c5d7]/30 pb-3 sm:pb-4">
            <h3 class="font-bold text-sm sm:text-base text-[#0b1c30]">Formulir Produk Baru</h3>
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

        @if(session('warning'))
            <div class="p-3 sm:p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 text-xs font-medium">
                ⚠️ {{ session('warning') }}
            </div>
        @endif

        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- Foto Produk Upload -->
            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Foto Produk</label>
                <div class="flex flex-col min-[450px]:flex-row items-start min-[450px]:items-center gap-3 sm:gap-4">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-[#eff4ff] border-2 border-dashed border-[#c4c5d7] flex items-center justify-center overflow-hidden shrink-0 relative" id="imagePreviewContainer">
                        <span class="material-symbols-outlined text-2xl sm:text-3xl text-[#747686]" id="placeholderIcon">image</span>
                        <img id="imagePreview" class="hidden w-full h-full object-cover">
                    </div>
                    <div class="space-y-1.5 flex-1 min-w-0 w-full">
                        <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewFileImage(this)"
                               class="block w-full text-xs text-[#747686] file:mr-3 file:py-2 file:px-3 sm:file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0037b0] file:text-white hover:file:bg-[#1d4ed8] cursor-pointer">
                        <p class="text-[11px] text-[#747686]">Format: JPG, PNG, WEBP. Maksimal ukuran 2MB.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Kode Produk</label>
                    <input type="text" name="code" value="{{ old('code', $defaultCode) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-mono font-bold text-[#0037b0]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Kategori</label>
                    <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-semibold text-[#0b1c30]">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Contoh: Bakso Ikan Halus (Porsi)"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Harga HPP / Modal (Rp)</label>
                    <input type="number" name="cost_price" value="{{ old('cost_price', 0) }}" required min="0"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Harga Jual Kasir (Rp)</label>
                    <input type="number" name="selling_price" value="{{ old('selling_price', 0) }}" required min="0"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-bold text-[#0037b0]">
                </div>
            </div>
            <div id="priceWarning" class="hidden sm:col-span-2 rounded-xl bg-amber-50 border border-amber-200 p-3 text-xs text-amber-700">
                <div class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-base">warning</span>
                    <div>
                        <p class="font-bold">Harga jual lebih rendah dari HPP</p>
                        <p id="priceWarningText" class="mt-0.5"></p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Stok Awal (Dapat Desimal)</label>
                    <input type="number" step="any" name="stock" value="{{ old('stock', 0) }}" required min="0"
                           placeholder="Contoh: 10 atau 2.5"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-bold">
                    <p class="text-[10px] text-[#747686] mt-1">Gunakan titik (.) untuk desimal, cth: 1.5 kg</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Satuan Produk</label>
                    <input type="text" list="unitSuggestions" id="unitInput" name="unit" value="{{ old('unit', 'porsi') }}" required
                           placeholder="kg, gram, porsi, bungkus..."
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
                    <datalist id="unitSuggestions">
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
                        <button type="button"
                            onclick="document.getElementById('unitInput').value='kg'; checkSellingPrice()"
                            class="px-1.5 py-0.5 rounded bg-[#eff4ff] text-[10px] font-bold text-[#0037b0] hover:bg-[#cad3ff]">
                            kg (timbang)
                        </button>

                        <button type="button"
                            onclick="document.getElementById('unitInput').value='gram'; checkSellingPrice()"
                            class="px-1.5 py-0.5 rounded bg-[#eff4ff] text-[10px] font-bold text-[#0037b0] hover:bg-[#cad3ff]">
                            gram
                        </button>

                        <button type="button"
                            onclick="document.getElementById('unitInput').value='porsi'; checkSellingPrice()"
                            class="px-1.5 py-0.5 rounded bg-[#f8f9ff] border border-[#c4c5d7] text-[10px] font-semibold text-[#434655] hover:bg-[#eff4ff]">
                            porsi
                        </button>

                        <button type="button"
                            onclick="document.getElementById('unitInput').value='pcs'; checkSellingPrice()"
                            class="px-1.5 py-0.5 rounded bg-[#f8f9ff] border border-[#c4c5d7] text-[10px] font-semibold text-[#434655] hover:bg-[#eff4ff]">
                            pcs
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Status</label>
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-bold">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-[#c4c5d7]/30 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 sm:gap-3">
                <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655] hover:bg-[#eff4ff] text-center transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-bold text-xs rounded-xl shadow-md shadow-[#0037b0]/20 flex items-center justify-center gap-2 transition-colors">
                    <span class="material-symbols-outlined text-base">save</span>
                    <span>Simpan Produk</span>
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
                icon.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    const costPriceInput = document.querySelector('input[name="cost_price"]');
    const sellingPriceInput = document.querySelector('input[name="selling_price"]');
    const unitInput = document.getElementById('unitInput');

    const priceWarning = document.getElementById('priceWarning');
    const priceWarningText = document.getElementById('priceWarningText');


    function checkSellingPrice() {
        const hpp = parseFloat(costPriceInput.value) || 0;
        const sellingPrice = parseFloat(sellingPriceInput.value) || 0;

        const unit = unitInput.value || 'satuan';


        if (hpp > 0 && sellingPrice > 0 && sellingPrice < hpp) {
            const loss = hpp - sellingPrice;

            priceWarningText.textContent =
                `Potensi kerugian Rp${loss.toLocaleString('id-ID')} per ${unit}.`;

            priceWarning.classList.remove('hidden');
        } else {
            priceWarning.classList.add('hidden');
        }
    }


    // HPP berubah
    costPriceInput.addEventListener('input', checkSellingPrice);

    // Harga jual berubah
    sellingPriceInput.addEventListener('input', checkSellingPrice);

    // Satuan berubah
    unitInput.addEventListener('input', checkSellingPrice);
    unitInput.addEventListener('change', checkSellingPrice);
</script>
@endpush
