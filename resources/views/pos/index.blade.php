@extends('layouts.app')

@section('title', 'Kasir Terminal')
@section('header_title', 'Terminal Kasir POS')
@section('header_subtitle', 'Pilih produk dan proses transaksi penjualan secara cepat (mendukung hitungan berat / kg)')

@section('content')
<div class="space-y-3 lg:space-y-0">

    <!-- Mobile View Switcher Tabs (Only on < lg screens) -->
    <div class="lg:hidden flex bg-white p-1 rounded-2xl border border-[#c4c5d7]/30 shadow-xs">
        <button type="button" id="tabBtnProducts" onclick="switchMobilePosTab('products')"
                class="flex-1 py-2.5 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 transition-all bg-[#0037b0] text-white shadow-xs">
            <span class="material-symbols-outlined text-base">restaurant_menu</span>
            <span>Katalog Menu</span>
        </button>
        <button type="button" id="tabBtnCart" onclick="switchMobilePosTab('cart')"
                class="flex-1 py-2.5 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 transition-all text-[#434655] hover:text-[#0037b0]">
            <span class="material-symbols-outlined text-base">shopping_cart</span>
            <span>Keranjang</span>
            <span id="mobileCartBadge" class="hidden px-1.5 py-0.2 rounded-full text-[10px] bg-rose-600 text-white font-bold">0</span>
        </button>
    </div>

    <!-- Main 2-Column POS Layout -->
    <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 lg:gap-6 min-h-0 lg:h-[calc(100vh-140px)] pb-16 lg:pb-0">

        <!-- Left Column: Product Selection Grid -->
        <div id="panelProducts" class="w-full lg:flex-1 flex flex-col min-w-0 bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm overflow-hidden min-h-[480px] lg:min-h-0">

            <!-- Search & Category Filters -->
            <div class="p-3 sm:p-4 border-b border-[#c4c5d7]/30 bg-[#f8f9ff]/60 space-y-2.5 sm:space-y-3">
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#747686] text-lg sm:text-xl">search</span>
                    <input type="text" id="productSearch" placeholder="Cari nama produk atau kode (cth: Bakso, Timbangan, P001)..."
                           class="w-full pl-10 pr-4 py-2 sm:py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] focus:ring-2 focus:ring-[#0037b0]/20 text-xs sm:text-sm">
                </div>

                <!-- Category Pills (Horizontally Scrollable) -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar" id="categoryTabs" style="scrollbar-width: thin;">
                    <button onclick="filterCategory('all')" 
                            class="category-btn active px-3 sm:px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition-all bg-[#0037b0] text-white shadow-xs shrink-0" data-category="all">
                        Semua Produk
                    </button>
                    @foreach($categories as $cat)
                    <button onclick="filterCategory('{{ $cat }}')" 
                            class="category-btn px-3 sm:px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition-all bg-[#eff4ff] text-[#434655] hover:bg-[#cad3ff] hover:text-[#0037b0] shrink-0" data-category="{{ $cat }}">
                        {{ $cat }}
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Products Grid -->
            <div class="flex-1 min-h-0 overflow-y-auto p-2.5 sm:p-4 grid grid-cols-2 min-[500px]:grid-cols-3 sm:grid-cols-3 xl:grid-cols-4 gap-2 sm:gap-3.5" id="productGrid">
                @foreach($products as $prod)
                @php
                    $prodData = [
                        'id' => $prod->id,
                        'code' => $prod->code,
                        'name' => $prod->name,
                        'selling_price' => (float)$prod->selling_price,
                        'stock' => (float)$prod->stock,
                        'formatted_stock' => $prod->formatted_stock,
                        'unit' => $prod->unit,
                        'is_weighted' => $prod->is_weighted,
                        'category' => $prod->category,
                    ];
                @endphp
                <div class="product-card bg-white border border-[#c4c5d7]/40 rounded-xl p-2.5 sm:p-3 flex flex-col justify-between hover:border-[#0037b0] hover:shadow-md transition-all duration-150 cursor-pointer active:scale-[0.98]"
                     data-id="{{ $prod->id }}"
                     data-code="{{ $prod->code }}"
                     data-name="{{ $prod->name }}"
                     data-price="{{ $prod->selling_price }}"
                     data-stock="{{ $prod->stock }}"
                     data-unit="{{ $prod->unit }}"
                     data-weighted="{{ $prod->is_weighted ? '1' : '0' }}"
                     data-category="{{ $prod->category }}"
                     onclick="handleProductClick({{ json_encode($prodData) }})">

                    <div>
                        <!-- Product Image Thumbnail -->
                        <div class="w-full h-20 sm:h-24 rounded-lg bg-[#eff4ff] mb-2 sm:mb-2.5 overflow-hidden flex items-center justify-center relative border border-[#c4c5d7]/20">
                            @if($prod->image_url)
                                <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="material-symbols-outlined text-2xl sm:text-3xl text-[#747686]">restaurant</span>
                            @endif

                            <span class="absolute top-1 right-1 font-mono text-[8px] sm:text-[9px] font-bold text-[#747686] bg-white/90 backdrop-blur-xs px-1.5 py-0.5 rounded shadow-xs">
                                {{ $prod->code }}
                            </span>

                            @if($prod->is_weighted)
                            <span class="absolute bottom-1 left-1 font-sans text-[8px] sm:text-[9px] font-bold text-[#0037b0] bg-[#eff4ff]/95 backdrop-blur-xs px-1.5 py-0.5 rounded border border-[#0037b0]/20 flex items-center gap-0.5 shadow-xs">
                                <span class="material-symbols-outlined text-[10px]">scale</span>
                                <span>Timbangan ({{ $prod->unit }})</span>
                            </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-1 mb-1">
                            <span class="text-[9px] sm:text-[10px] font-bold text-[#747686] truncate">{{ $prod->category }}</span>
                            <span class="text-[9px] sm:text-[10px] font-bold px-1.5 py-0.5 rounded-full shrink-0 {{ $prod->stock > 10 ? 'bg-emerald-100 text-emerald-800' : ($prod->stock > 0 ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                Stok: {{ $prod->formatted_stock }} {{ $prod->unit }}
                            </span>
                        </div>

                        <h4 class="font-bold text-xs text-[#0b1c30] line-clamp-2 mb-1 leading-snug">{{ $prod->name }}</h4>
                    </div>

                    <div class="flex items-center justify-between border-t border-[#c4c5d7]/20 pt-2 mt-1.5 sm:mt-2">
                        <div class="min-w-0">
                            <span class="text-xs sm:text-xs font-extrabold text-[#0037b0] block truncate">Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</span>
                            <span class="text-[10px] text-[#747686] block">/ {{ $prod->unit }}</span>
                        </div>
                        <button class="w-6 h-6 rounded-lg bg-[#0037b0] text-white flex items-center justify-center hover:bg-[#1d4ed8] shrink-0" title="Tambah ke keranjang">
                            <span class="material-symbols-outlined text-sm">add</span>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Right Column: Cart & Payment Checkout Panel -->
        <div id="panelCart" class="hidden lg:flex w-full lg:w-[380px] xl:w-[420px] bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm flex flex-col shrink-0 overflow-hidden">
            
            <!-- Cart Header -->
            <div class="p-3.5 sm:p-4 border-b border-[#c4c5d7]/30 flex items-center justify-between bg-[#f8f9ff]/60">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#0037b0]">shopping_cart</span>
                    <h3 class="font-bold text-sm sm:text-base text-[#0b1c30]">Keranjang Penjualan</h3>
                </div>
                <button onclick="clearCart()" class="text-xs text-rose-600 hover:underline font-semibold">Kosongkan</button>
            </div>

            <!-- Cart Items List -->
            <div class="flex-1 overflow-y-auto p-3 sm:p-4 space-y-2.5 max-h-[300px] lg:max-h-none" id="cartItemsList">
                <div class="text-center py-8 sm:py-12 text-[#747686]" id="emptyCartNotice">
                    <span class="material-symbols-outlined text-4xl text-[#c4c5d7] mb-2">shopping_bag</span>
                    <p class="text-xs">Keranjang masih kosong.</p>
                    <p class="text-[11px] text-[#747686] mt-0.5">Pilih produk di katalog untuk ditambahkan.</p>
                </div>
            </div>

            <!-- Cart Summary & Payment Inputs -->
            <div class="p-4 sm:p-5 border-t border-[#c4c5d7]/30 bg-[#f8f9ff] space-y-3 sm:space-y-3.5">
                
                <!-- Total Summary -->
                <div class="space-y-1 bg-white p-3 rounded-xl border border-[#c4c5d7]/30">
                    <div class="flex justify-between text-xs text-[#747686]">
                        <span>Total Item:</span>
                        <span id="summaryTotalItems" class="font-semibold text-[#0b1c30]">0 item</span>
                    </div>
                    <div class="flex justify-between text-sm sm:text-base font-extrabold text-[#0b1c30] border-t border-[#c4c5d7]/20 pt-1">
                        <span>Total Tagihan:</span>
                        <span id="summaryTotalAmount" class="text-[#0037b0]">Rp 0</span>
                    </div>
                </div>

                <!-- Payment Method Selection -->
                <div>
                    <label class="block text-[11px] font-bold text-[#0b1c30] mb-1.5 uppercase tracking-wide">Metode Pembayaran</label>
                    <div class="grid grid-cols-3 gap-1.5 sm:gap-2">
                        <button type="button" onclick="setPaymentMethod('cash')" id="btnMethodCash" 
                                class="payment-method-btn py-2 px-2 rounded-xl border-2 border-[#0037b0] bg-[#eff4ff] text-[#0037b0] font-bold text-xs flex flex-col items-center gap-1">
                            <span class="material-symbols-outlined text-base sm:text-lg">payments</span>
                            <span>Tunai</span>
                        </button>
                        <button type="button" onclick="setPaymentMethod('qris')" id="btnMethodQris" 
                                class="payment-method-btn py-2 px-2 rounded-xl border border-[#c4c5d7] bg-white text-[#434655] font-semibold text-xs flex flex-col items-center gap-1 hover:bg-[#eff4ff]">
                            <span class="material-symbols-outlined text-base sm:text-lg">qr_code_2</span>
                            <span>QRIS</span>
                        </button>
                        <button type="button" onclick="setPaymentMethod('transfer')" id="btnMethodTransfer" 
                                class="payment-method-btn py-2 px-2 rounded-xl border border-[#c4c5d7] bg-white text-[#434655] font-semibold text-xs flex flex-col items-center gap-1 hover:bg-[#eff4ff]">
                            <span class="material-symbols-outlined text-base sm:text-lg">account_balance</span>
                            <span>Transfer</span>
                        </button>
                    </div>
                </div>

                <!-- Payment Amount Input -->
                <div>
                    <label class="block text-[11px] font-bold text-[#0b1c30] mb-1 uppercase tracking-wide">Uang Diterima (Rp)</label>
                    <input type="number" id="inputPaidAmount" placeholder="0" min="0" oninput="calculateChange()"
                           class="w-full px-3.5 py-2 sm:py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] focus:ring-2 focus:ring-[#0037b0]/20 text-sm sm:text-base font-extrabold text-[#0b1c30]">
                    
                    <!-- Fast Nominal Shortcuts -->
                    <div class="grid grid-cols-4 gap-1.5 mt-1.5">
                        <button type="button" onclick="setFastNominal('pas')" class="py-1 px-1 text-center rounded-lg bg-white border border-[#c4c5d7] text-[10px] sm:text-[11px] font-bold text-[#434655] hover:bg-[#eff4ff]">Uang Pas</button>
                        <button type="button" onclick="setFastNominal(20000)" class="py-1 px-1 text-center rounded-lg bg-white border border-[#c4c5d7] text-[10px] sm:text-[11px] font-bold text-[#434655] hover:bg-[#eff4ff]">20rb</button>
                        <button type="button" onclick="setFastNominal(50000)" class="py-1 px-1 text-center rounded-lg bg-white border border-[#c4c5d7] text-[10px] sm:text-[11px] font-bold text-[#434655] hover:bg-[#eff4ff]">50rb</button>
                        <button type="button" onclick="setFastNominal(100000)" class="py-1 px-1 text-center rounded-lg bg-white border border-[#c4c5d7] text-[10px] sm:text-[11px] font-bold text-[#434655] hover:bg-[#eff4ff]">100rb</button>
                    </div>
                </div>

                <!-- Change Display -->
                <div class="flex justify-between items-center p-2.5 sm:p-3 rounded-xl bg-[#eff4ff] border border-[#cad3ff]">
                    <span class="text-xs font-bold text-[#434655]">Kembalian:</span>
                    <span id="displayChange" class="text-sm sm:text-base font-extrabold text-[#0037b0]">Rp 0</span>
                </div>

                <!-- Notes optional -->
                <div>
                    <input type="text" id="inputNotes" placeholder="Catatan (cth: Bungkus / Meja 3)..."
                           class="w-full px-3 py-1.5 rounded-lg border border-[#c4c5d7] text-xs">
                </div>

                <!-- Submit Button -->
                <button type="button" onclick="submitCheckout()" id="btnSubmitCheckout"
                        class="w-full py-3 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-bold text-xs sm:text-sm rounded-xl shadow-md shadow-[#0037b0]/25 transition-all flex items-center justify-center gap-2 active:scale-98">
                    <span class="material-symbols-outlined text-lg">check_circle</span>
                    <span>Proses Pembayaran</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Floating Bottom Cart Action Bar on Mobile/Tablet (< lg) -->
    <div id="mobileCartBar" class="lg:hidden fixed bottom-3 left-3 right-3 z-30 hidden">
        <div class="bg-[#0037b0] text-white p-3 rounded-2xl shadow-xl flex items-center justify-between gap-3 border border-white/20">
            <div class="min-w-0" onclick="switchMobilePosTab('cart')">
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-lg">shopping_cart</span>
                    <span id="mobileBarTotalItems" class="text-xs font-bold">0 item</span>
                </div>
                <p id="mobileBarTotalAmount" class="text-sm font-extrabold text-white truncate">Rp 0</p>
            </div>
            <button type="button" onclick="switchMobilePosTab('cart')"
                    class="px-4 py-2 bg-white text-[#0037b0] font-bold text-xs rounded-xl shadow-xs hover:bg-[#eff4ff] transition-all flex items-center gap-1 shrink-0">
                <span>Bayar</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </button>
        </div>
    </div>

    <!-- Weight / Timbangan Input Modal -->
    <div id="weightModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl border border-[#c4c5d7]/40 shadow-2xl max-w-md w-full overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            
            <!-- Modal Header -->
            <div class="p-4 sm:p-5 bg-[#0037b0] text-white flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">scale</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-sm sm:text-base leading-tight" id="weightModalProductName">Input Berat Produk</h3>
                        <p class="text-[11px] text-white/80" id="weightModalPriceUnit">Rp 0 / kg</p>
                    </div>
                </div>
                <button type="button" onclick="closeWeightModal()" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10">
                    <span class="material-symbols-outlined text-xl">close</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-4 sm:p-6 space-y-4">
                
                <!-- Stock Info -->
                <div class="flex items-center justify-between bg-[#eff4ff] px-3.5 py-2 rounded-xl border border-[#cad3ff] text-xs">
                    <span class="text-[#434655] font-medium">Stok Tersedia:</span>
                    <span class="font-bold text-[#0037b0]" id="weightModalStock">0 kg</span>
                </div>

                <!-- Weight Input Field -->
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase tracking-wide">
                        Jumlah Berat (<span id="weightModalUnitLabel">kg</span>)
                    </label>
                    <div class="relative flex items-center">
                        <input type="number" id="weightModalInput" step="any" min="0.001" placeholder="0.0"
                               oninput="handleWeightInputChange()"
                               class="w-full text-center py-3 pl-4 pr-16 text-2xl sm:text-3xl font-black text-[#0037b0] rounded-xl border-2 border-[#0037b0] focus:ring-4 focus:ring-[#0037b0]/20 outline-none">
                        <span class="absolute right-4 font-bold text-sm sm:text-base text-[#747686]" id="weightModalUnitSuffix">kg</span>
                    </div>
                </div>

                <!-- Quick Presets -->
                <div>
                    <label class="block text-[11px] font-bold text-[#747686] mb-1.5 uppercase">Pilihan Cepat (Presets)</label>
                    <div class="grid grid-cols-4 gap-1.5" id="weightModalPresets">
                        <!-- Filled dynamically -->
                    </div>
                </div>

                <!-- Steppers (+/- delta) -->
                <div>
                    <label class="block text-[11px] font-bold text-[#747686] mb-1.5 uppercase">Penyesuaian Halus</label>
                    <div class="grid grid-cols-6 gap-1" id="weightModalSteppers">
                        <button type="button" onclick="adjustWeightModal(-1)" class="py-1.5 px-1 text-center rounded-lg bg-[#f8f9ff] border border-[#c4c5d7] text-xs font-bold text-[#434655] hover:bg-[#eff4ff]">-1</button>
                        <button type="button" onclick="adjustWeightModal(-0.5)" class="py-1.5 px-1 text-center rounded-lg bg-[#f8f9ff] border border-[#c4c5d7] text-xs font-bold text-[#434655] hover:bg-[#eff4ff]">-0.5</button>
                        <button type="button" onclick="adjustWeightModal(-0.1)" class="py-1.5 px-1 text-center rounded-lg bg-[#f8f9ff] border border-[#c4c5d7] text-xs font-bold text-[#434655] hover:bg-[#eff4ff]">-0.1</button>
                        <button type="button" onclick="adjustWeightModal(0.1)" class="py-1.5 px-1 text-center rounded-lg bg-[#f8f9ff] border border-[#c4c5d7] text-xs font-bold text-[#0037b0] hover:bg-[#eff4ff]">+0.1</button>
                        <button type="button" onclick="adjustWeightModal(0.5)" class="py-1.5 px-1 text-center rounded-lg bg-[#f8f9ff] border border-[#c4c5d7] text-xs font-bold text-[#0037b0] hover:bg-[#eff4ff]">+0.5</button>
                        <button type="button" onclick="adjustWeightModal(1)" class="py-1.5 px-1 text-center rounded-lg bg-[#f8f9ff] border border-[#c4c5d7] text-xs font-bold text-[#0037b0] hover:bg-[#eff4ff]">+1</button>
                    </div>
                </div>

                <!-- Live Subtotal Calculation -->
                <div class="p-3 bg-[#f8f9ff] rounded-xl border border-[#c4c5d7]/40 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] text-[#747686]">Estimasi Subtotal:</p>
                        <p class="text-xs text-[#434655]" id="weightModalCalculation">0 kg × Rp 0</p>
                    </div>
                    <div class="text-right">
                        <span class="text-base sm:text-lg font-extrabold text-[#0037b0]" id="weightModalSubtotal">Rp 0</span>
                    </div>
                </div>

            </div>

            <!-- Modal Footer -->
            <div class="p-4 bg-gray-50 border-t border-[#c4c5d7]/30 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeWeightModal()"
                        class="px-4 py-2.5 rounded-xl border border-[#c4c5d7] text-xs font-bold text-[#434655] hover:bg-gray-100 transition-colors">
                    Batal
                </button>
                <button type="button" onclick="confirmWeightModal()"
                        class="px-5 py-2.5 bg-[#0037b0] hover:bg-[#1d4ed8] text-white text-xs font-bold rounded-xl shadow-md shadow-[#0037b0]/25 transition-colors flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-base">check</span>
                    <span id="weightModalConfirmBtnText">Simpan ke Keranjang</span>
                </button>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    let cart = [];
    let selectedPaymentMethod = 'cash';
    let currentMobileTab = 'products';
    let activeWeightProduct = null;

    function formatNumberQty(qty) {
        const num = parseFloat(qty);
        if (isNaN(num)) return '0';
        if (Number.isInteger(num)) return num.toString();
        // Return up to 3 decimal places without trailing zeros
        return parseFloat(num.toFixed(3)).toString();
    }

    function switchMobilePosTab(tab) {
        currentMobileTab = tab;
        const panelProducts = document.getElementById('panelProducts');
        const panelCart = document.getElementById('panelCart');
        const btnProducts = document.getElementById('tabBtnProducts');
        const btnCart = document.getElementById('tabBtnCart');

        if (tab === 'products') {
            panelProducts.classList.remove('hidden');
            panelCart.classList.add('hidden');
            panelCart.classList.remove('flex');
            
            btnProducts.className = "flex-1 py-2.5 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 transition-all bg-[#0037b0] text-white shadow-xs";
            btnCart.className = "flex-1 py-2.5 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 transition-all text-[#434655] hover:text-[#0037b0]";
        } else {
            panelProducts.classList.add('hidden');
            panelCart.classList.remove('hidden');
            panelCart.classList.add('flex');

            btnCart.className = "flex-1 py-2.5 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 transition-all bg-[#0037b0] text-white shadow-xs";
            btnProducts.className = "flex-1 py-2.5 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 transition-all text-[#434655] hover:text-[#0037b0]";
        }
    }

    function handleProductClick(product) {
        if (product.stock <= 0) {
            alert('Stok produk ini sudah habis!');
            return;
        }

        if (product.is_weighted) {
            openWeightModal(product);
        } else {
            addToCartDiscrete(product);
        }
    }

    function addToCartDiscrete(product) {
        let existing = cart.find(item => item.id === product.id);
        if (existing) {
            if (existing.quantity >= product.stock) {
                alert(`Tidak dapat menambah melebihi stok yang tersedia (${product.formatted_stock} ${product.unit})!`);
                return;
            }
            existing.quantity += 1;
        } else {
            cart.push({
                id: product.id,
                code: product.code,
                name: product.name,
                selling_price: parseFloat(product.selling_price),
                quantity: 1,
                unit: product.unit,
                is_weighted: false,
                stock: parseFloat(product.stock),
                formatted_stock: product.formatted_stock
            });
        }
        renderCart();
    }

    // Weight Modal Handlers
    function openWeightModal(product, currentQty = null) {
        activeWeightProduct = product;
        
        document.getElementById('weightModalProductName').textContent = product.name;
        document.getElementById('weightModalPriceUnit').textContent = `Rp ${product.selling_price.toLocaleString('id-ID')} / ${product.unit}`;
        document.getElementById('weightModalStock').textContent = `${product.formatted_stock || formatNumberQty(product.stock)} ${product.unit}`;
        document.getElementById('weightModalUnitLabel').textContent = product.unit;
        document.getElementById('weightModalUnitSuffix').textContent = product.unit;

        // Render Presets based on unit
        const presetContainer = document.getElementById('weightModalPresets');
        const unitLower = (product.unit || '').toLowerCase();

        let presets = [];
        if (unitLower.includes('kg')) {
            presets = [
                { label: '0.25 kg', val: 0.25 },
                { label: '0.5 kg (½)', val: 0.5 },
                { label: '0.75 kg (¾)', val: 0.75 },
                { label: '1 kg', val: 1 },
                { label: '1.5 kg', val: 1.5 },
                { label: '2 kg', val: 2 },
                { label: '2.5 kg', val: 2.5 },
                { label: '5 kg', val: 5 }
            ];
        } else if (unitLower.includes('gram') || unitLower.includes('gr') || unitLower === 'g') {
            presets = [
                { label: '100 g', val: 100 },
                { label: '250 g', val: 250 },
                { label: '500 g', val: 500 },
                { label: '1000 g', val: 1000 }
            ];
        } else if (unitLower.includes('ons')) {
            presets = [
                { label: '1 ons', val: 1 },
                { label: '2 ons', val: 2 },
                { label: '5 ons', val: 5 },
                { label: '10 ons', val: 10 }
            ];
        } else {
            presets = [
                { label: '0.5', val: 0.5 },
                { label: '1.0', val: 1.0 },
                { label: '1.5', val: 1.5 },
                { label: '2.0', val: 2.0 }
            ];
        }

        presetContainer.innerHTML = presets.map(p => `
            <button type="button" onclick="setWeightModalValue(${p.val})"
                    class="py-1.5 px-1 text-center rounded-xl bg-white border border-[#c4c5d7] text-xs font-bold text-[#434655] hover:bg-[#eff4ff] hover:border-[#0037b0] hover:text-[#0037b0] transition-colors">
                ${p.label}
            </button>
        `).join('');

        // Find if item already in cart
        const existing = cart.find(i => i.id === product.id);
        const defaultVal = currentQty !== null ? currentQty : (existing ? existing.quantity : (unitLower.includes('gram') ? 500 : 1));
        
        document.getElementById('weightModalInput').value = defaultVal;
        handleWeightInputChange();

        document.getElementById('weightModal').classList.remove('hidden');
        setTimeout(() => {
            const input = document.getElementById('weightModalInput');
            input.focus();
            input.select();
        }, 50);
    }

    function closeWeightModal() {
        document.getElementById('weightModal').classList.add('hidden');
        activeWeightProduct = null;
    }

    function setWeightModalValue(val) {
        document.getElementById('weightModalInput').value = val;
        handleWeightInputChange();
    }

    function adjustWeightModal(delta) {
        const input = document.getElementById('weightModalInput');
        let current = parseFloat(input.value) || 0;
        let next = Math.max(0.01, Math.round((current + delta) * 1000) / 1000);
        input.value = next;
        handleWeightInputChange();
    }

    function handleWeightInputChange() {
        if (!activeWeightProduct) return;
        const qty = parseFloat(document.getElementById('weightModalInput').value) || 0;
        const subtotal = Math.round(activeWeightProduct.selling_price * qty);

        document.getElementById('weightModalCalculation').textContent = `${formatNumberQty(qty)} ${activeWeightProduct.unit} × Rp ${activeWeightProduct.selling_price.toLocaleString('id-ID')}`;
        document.getElementById('weightModalSubtotal').textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
    }

    function confirmWeightModal() {
        if (!activeWeightProduct) return;
        const qty = parseFloat(document.getElementById('weightModalInput').value) || 0;

        if (qty <= 0) {
            alert('Jumlah berat harus lebih dari 0!');
            return;
        }

        if (qty > activeWeightProduct.stock) {
            alert(`Jumlah berat melebihi stok yang tersedia (${activeWeightProduct.formatted_stock || formatNumberQty(activeWeightProduct.stock)} ${activeWeightProduct.unit})!`);
            return;
        }

        let existing = cart.find(item => item.id === activeWeightProduct.id);
        if (existing) {
            existing.quantity = qty;
        } else {
            cart.push({
                id: activeWeightProduct.id,
                code: activeWeightProduct.code,
                name: activeWeightProduct.name,
                selling_price: parseFloat(activeWeightProduct.selling_price),
                quantity: qty,
                unit: activeWeightProduct.unit,
                is_weighted: true,
                stock: parseFloat(activeWeightProduct.stock),
                formatted_stock: activeWeightProduct.formatted_stock
            });
        }

        closeWeightModal();
        renderCart();
    }

    function editCartWeight(id) {
        const item = cart.find(i => i.id === id);
        if (!item) return;

        openWeightModal({
            id: item.id,
            code: item.code,
            name: item.name,
            selling_price: item.selling_price,
            stock: item.stock,
            formatted_stock: item.formatted_stock,
            unit: item.unit,
            is_weighted: true
        }, item.quantity);
    }

    function updateQuantity(id, delta) {
        let item = cart.find(i => i.id === id);
        if (!item) return;

        // If weighted product, step by 0.1 or open modal if clicking
        let nextQty = Math.round((item.quantity + delta) * 1000) / 1000;

        if (nextQty > item.stock) {
            alert(`Maksimal stok tersisa: ${item.formatted_stock || formatNumberQty(item.stock)} ${item.unit}`);
            nextQty = item.stock;
        }

        if (nextQty <= 0) {
            cart = cart.filter(i => i.id !== id);
        } else {
            item.quantity = nextQty;
        }

        renderCart();
    }

    function removeFromCart(id) {
        cart = cart.filter(i => i.id !== id);
        renderCart();
    }

    function clearCart() {
        if (confirm('Kosongkan keranjang transaksi?')) {
            cart = [];
            renderCart();
        }
    }

    function getTotalAmount() {
        return cart.reduce((sum, item) => sum + (item.selling_price * item.quantity), 0);
    }

    function getTotalItems() {
        return cart.length;
    }

    function renderCart() {
        const cartList = document.getElementById('cartItemsList');
        const totalDistinctItems = cart.length;
        const totalAmount = Math.round(getTotalAmount());
        
        if (cart.length === 0) {
            cartList.innerHTML = `
                <div class="text-center py-8 sm:py-12 text-[#747686]" id="emptyCartNotice">
                    <span class="material-symbols-outlined text-4xl text-[#c4c5d7] mb-2">shopping_bag</span>
                    <p class="text-xs">Keranjang masih kosong.</p>
                    <p class="text-[11px] text-[#747686] mt-0.5">Pilih produk di katalog untuk ditambahkan.</p>
                </div>`;
            document.getElementById('mobileCartBar').classList.add('hidden');
            document.getElementById('mobileCartBadge').classList.add('hidden');
        } else {
            cartList.innerHTML = cart.map(item => {
                const subtotal = Math.round(item.selling_price * item.quantity);
                const isWeighted = item.is_weighted || ['kg', 'gram', 'ons', 'liter', 'gr', 'g'].includes((item.unit || '').toLowerCase());
                const deltaStep = isWeighted ? 0.1 : 1;

                return `
                <div class="p-2.5 sm:p-3 bg-[#f8f9ff] border border-[#c4c5d7]/30 rounded-xl flex items-center justify-between gap-2">
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-[#0b1c30] truncate">${item.name}</p>
                        <p class="text-[10px] sm:text-[11px] text-[#747686]">
                            @ Rp ${item.selling_price.toLocaleString('id-ID')} / ${item.unit}
                        </p>
                    </div>

                    <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                        <div class="flex items-center border border-[#c4c5d7] rounded-lg bg-white overflow-hidden shadow-2xs">
                            <button type="button" onclick="updateQuantity(${item.id}, -${deltaStep})" class="w-6 h-6 flex items-center justify-center text-xs font-bold hover:bg-[#eff4ff] active:bg-[#cad3ff] text-[#434655]">-</button>
                            <button type="button" onclick="${isWeighted ? `editCartWeight(${item.id})` : `updateQuantity(${item.id}, 1)`}" 
                                    title="${isWeighted ? 'Klik untuk ubah berat' : ''}"
                                    class="min-w-[40px] px-1 text-center text-xs font-bold text-[#0037b0] hover:bg-[#eff4ff] cursor-pointer">
                                ${formatNumberQty(item.quantity)} ${item.unit}
                            </button>
                            <button type="button" onclick="updateQuantity(${item.id}, ${deltaStep})" class="w-6 h-6 flex items-center justify-center text-xs font-bold hover:bg-[#eff4ff] active:bg-[#cad3ff] text-[#434655]">+</button>
                        </div>
                        <span class="text-xs font-extrabold text-[#0037b0] min-w-[65px] sm:min-w-[75px] text-right">Rp ${subtotal.toLocaleString('id-ID')}</span>
                        <button type="button" onclick="removeFromCart(${item.id})" class="p-1 text-[#747686] hover:text-rose-600" title="Hapus">
                            <span class="material-symbols-outlined text-base">close</span>
                        </button>
                    </div>
                </div>
                `;
            }).join('');

            // Update mobile floating bar & badge
            const badge = document.getElementById('mobileCartBadge');
            badge.textContent = totalDistinctItems;
            badge.classList.remove('hidden');

            const mobileBar = document.getElementById('mobileCartBar');
            if (currentMobileTab === 'products') {
                mobileBar.classList.remove('hidden');
            } else {
                mobileBar.classList.add('hidden');
            }
            document.getElementById('mobileBarTotalItems').textContent = `${totalDistinctItems} jenis item`;
            document.getElementById('mobileBarTotalAmount').textContent = `Rp ${totalAmount.toLocaleString('id-ID')}`;
        }

        document.getElementById('summaryTotalItems').textContent = `${totalDistinctItems} jenis item`;
        document.getElementById('summaryTotalAmount').textContent = `Rp ${totalAmount.toLocaleString('id-ID')}`;
        
        if (selectedPaymentMethod !== 'cash') {
            document.getElementById('inputPaidAmount').value = totalAmount;
        }
        calculateChange();
    }

    function setPaymentMethod(method) {
        selectedPaymentMethod = method;
        document.querySelectorAll('.payment-method-btn').forEach(btn => {
            btn.classList.remove('border-2', 'border-[#0037b0]', 'bg-[#eff4ff]', 'text-[#0037b0]');
            btn.classList.add('border-[#c4c5d7]', 'bg-white', 'text-[#434655]');
        });

        const activeBtnMap = {
            'cash': 'btnMethodCash',
            'qris': 'btnMethodQris',
            'transfer': 'btnMethodTransfer'
        };

        const activeBtn = document.getElementById(activeBtnMap[method]);
        if (activeBtn) {
            activeBtn.classList.remove('border-[#c4c5d7]', 'bg-white', 'text-[#434655]');
            activeBtn.classList.add('border-2', 'border-[#0037b0]', 'bg-[#eff4ff]', 'text-[#0037b0]');
        }

        if (method !== 'cash') {
            document.getElementById('inputPaidAmount').value = Math.round(getTotalAmount());
        }
        calculateChange();
    }

    function setFastNominal(amount) {
        if (amount === 'pas') {
            document.getElementById('inputPaidAmount').value = Math.round(getTotalAmount());
        } else {
            document.getElementById('inputPaidAmount').value = amount;
        }
        calculateChange();
    }

    function calculateChange() {
        const total = Math.round(getTotalAmount());
        const paid = parseFloat(document.getElementById('inputPaidAmount').value) || 0;
        const change = paid - total;
        
        const changeEl = document.getElementById('displayChange');
        if (change >= 0) {
            changeEl.textContent = `Rp ${change.toLocaleString('id-ID')}`;
            changeEl.className = "text-sm sm:text-base font-extrabold text-[#0037b0]";
        } else {
            changeEl.textContent = `- Rp ${Math.abs(change).toLocaleString('id-ID')}`;
            changeEl.className = "text-sm sm:text-base font-extrabold text-rose-600";
        }
    }

    function filterCategory(category) {
        document.querySelectorAll('.category-btn').forEach(btn => {
            if (btn.dataset.category === category) {
                btn.className = "category-btn active px-3 sm:px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition-all bg-[#0037b0] text-white shadow-xs shrink-0";
            } else {
                btn.className = "category-btn px-3 sm:px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition-all bg-[#eff4ff] text-[#434655] hover:bg-[#cad3ff] hover:text-[#0037b0] shrink-0";
            }
        });

        const cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    document.getElementById('productSearch').addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase();
        const cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const code = card.dataset.code.toLowerCase();
            if (name.includes(query) || code.includes(query)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Reset view when resizing to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
            document.getElementById('panelProducts').classList.remove('hidden');
            document.getElementById('panelCart').classList.remove('hidden');
            document.getElementById('panelCart').classList.add('flex');
            document.getElementById('mobileCartBar').classList.add('hidden');
        } else {
            switchMobilePosTab(currentMobileTab);
        }
    });

    async function submitCheckout() {
        if (cart.length === 0) {
            alert('Keranjang transaksi masih kosong!');
            return;
        }

        const total = Math.round(getTotalAmount());
        const paid = parseFloat(document.getElementById('inputPaidAmount').value) || 0;

        if (paid < total) {
            alert('Jumlah uang pembayaran kurang dari total tagihan!');
            return;
        }

        const payload = {
            items: cart.map(item => ({ id: item.id, quantity: item.quantity })),
            paid_amount: paid,
            payment_method: selectedPaymentMethod,
            notes: document.getElementById('inputNotes').value
        };

        const btn = document.getElementById('btnSubmitCheckout');
        btn.disabled = true;
        btn.innerHTML = `<span class="material-symbols-outlined animate-spin text-lg">sync</span> <span>Memproses...</span>`;

        try {
            const response = await fetch("{{ route('pos.checkout') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (result.success) {
                window.location.href = result.redirect_url;
            } else {
                alert(result.message || 'Gagal memproses transaksi!');
                btn.disabled = false;
                btn.innerHTML = `<span class="material-symbols-outlined text-lg">check_circle</span> <span>Proses Pembayaran</span>`;
            }
        } catch (err) {
            alert('Terjadi kesalahan jaringan/server.');
            btn.disabled = false;
            btn.innerHTML = `<span class="material-symbols-outlined text-lg">check_circle</span> <span>Proses Pembayaran</span>`;
        }
    }
</script>
@endpush
