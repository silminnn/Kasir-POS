@extends('layouts.app')

@section('title', 'Manajemen Stok')
@section('header_title', 'Manajemen & Riwayat Stok')
@section('header_subtitle', 'Pantau stok produk, catat stok masuk supplier, dan stok keluar')

@section('content')
<div class="space-y-4 sm:space-y-6">

    <!-- Action Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 sm:gap-4 bg-white p-3.5 sm:p-4 rounded-2xl border border-[#c4c5d7]/30 shadow-sm">
        <div>
            <h3 class="font-bold text-sm sm:text-base text-[#0b1c30]">Audit Trail Pergerakan Stok</h3>
            <p class="text-[11px] sm:text-xs text-[#747686]">Riwayat stok masuk, keluar, dan transaksi</p>
        </div>

        <div class="grid grid-cols-2 sm:flex items-center gap-2 sm:gap-3 w-full sm:w-auto shrink-0">
            <a href="{{ route('stock.in') }}" class="px-3.5 sm:px-4 py-2 sm:py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow flex items-center justify-center gap-1.5 transition-colors">
                <span class="material-symbols-outlined text-base">add_circle</span>
                <span>Stok Masuk</span>
            </a>

            <a href="{{ route('stock.out') }}" class="px-3.5 sm:px-4 py-2 sm:py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow flex items-center justify-center gap-1.5 transition-colors">
                <span class="material-symbols-outlined text-base">remove_circle</span>
                <span>Stok Keluar</span>
            </a>
        </div>
    </div>

    <!-- Stock Movements Table -->
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm overflow-hidden">
        <div class="p-3.5 sm:p-4 border-b border-[#c4c5d7]/30 bg-[#f8f9ff]/50">
            <form method="GET" action="{{ route('stock.index') }}" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5 sm:gap-3">
                <select name="product_id" onchange="this.form.submit()" class="py-2 px-3 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655]">
                    <option value="">Semua Produk</option>
                    @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>

                <select name="type" onchange="this.form.submit()" class="py-2 px-3 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655]">
                    <option value="">Semua Jenis Pergerakan</option>
                    <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Stok Masuk (In)</option>
                    <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Stok Keluar (Out)</option>
                    <option value="sale" {{ request('type') == 'sale' ? 'selected' : '' }}>Penjualan Kasir (Sale)</option>
                    <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>Penyesuaian (Adjustment)</option>
                </select>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-xs">
                <thead>
                    <tr class="bg-[#f8f9ff] text-[#747686] font-bold uppercase border-b border-[#c4c5d7]/30">
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-4">Produk</th>
                        <th class="py-3.5 px-4 text-center">Jenis</th>
                        <th class="py-3.5 px-4 text-right">Jumlah (Qty)</th>
                        <th class="py-3.5 px-4">Oleh User</th>
                        <th class="py-3.5 px-4">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c4c5d7]/20">
                    @forelse($movements as $m)
                    <tr class="hover:bg-[#eff4ff]/30 transition-colors">
                        <td class="py-3 px-4 text-[#747686] font-mono whitespace-nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td class="py-3 px-4 font-semibold text-[#0b1c30] whitespace-nowrap">{{ $m->product->name ?? '-' }}</td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            @if($m->type === 'in')
                                <span class="inline-block px-2.5 py-0.5 rounded-full font-bold text-[10px] uppercase bg-emerald-100 text-emerald-800">Masuk</span>
                            @elseif($m->type === 'out')
                                <span class="inline-block px-2.5 py-0.5 rounded-full font-bold text-[10px] uppercase bg-rose-100 text-rose-800">Keluar</span>
                            @elseif($m->type === 'sale')
                                <span class="inline-block px-2.5 py-0.5 rounded-full font-bold text-[10px] uppercase bg-blue-100 text-blue-800">Penjualan</span>
                            @else
                                <span class="inline-block px-2.5 py-0.5 rounded-full font-bold text-[10px] uppercase bg-amber-100 text-amber-800">Koreksi</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right font-extrabold whitespace-nowrap {{ $m->quantity > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                            {{ $m->formatted_quantity }} {{ $m->product->unit ?? '' }}
                        </td>
                        <td class="py-3 px-4 text-[#434655] font-medium whitespace-nowrap">{{ $m->user->name ?? 'System' }}</td>
                        <td class="py-3 px-4 text-[#747686] italic">{{ $m->notes ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-[#747686]">Belum ada riwayat pergerakan stok.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 sm:p-4 border-t border-[#c4c5d7]/30 bg-[#f8f9ff]">
            {{ $movements->links() }}
        </div>
    </div>

</div>
@endsection
