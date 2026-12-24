@extends('layouts.app')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard Utama')
@section('header_subtitle', 'Ringkasan performa penjualan dan operasional toko hari ini')

@section('content')
<div class="space-y-4 sm:space-y-6 lg:space-y-8">

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-1 min-[480px]:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6">
        <!-- Penjualan Hari Ini -->
        <div class="bg-white p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl border border-[#c4c5d7]/30 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between gap-3 mb-3">
                <span class="text-[10px] sm:text-xs font-bold text-[#747686] uppercase tracking-wider leading-tight">Penjualan Hari Ini</span>
                <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-lg sm:rounded-xl bg-[#eff4ff] text-[#0037b0] flex items-center justify-center">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">payments</span>
                </div>
            </div>
            <p class="text-xl sm:text-2xl font-extrabold text-[#0037b0] break-words">Rp {{ number_format($todaySales, 0, ',', '.') }}</p>
            <p class="text-[11px] sm:text-xs text-[#747686] mt-2 font-medium leading-relaxed">Dari {{ $todayTransactionsCount }} transaksi sukses</p>
        </div>

        <!-- Total Transaksi -->
        <div class="bg-white p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl border border-[#c4c5d7]/30 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between gap-3 mb-3">
                <span class="text-[10px] sm:text-xs font-bold text-[#747686] uppercase tracking-wider leading-tight">Total Transaksi</span>
                <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-lg sm:rounded-xl bg-[#eff4ff] text-[#0037b0] flex items-center justify-center">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">receipt</span>
                </div>
            </div>
            <p class="text-xl sm:text-2xl font-extrabold text-[#0b1c30]">{{ $todayTransactionsCount }}</p>
            <p class="text-[11px] sm:text-xs text-[#747686] mt-2 font-medium leading-relaxed">Transaksi tercatat hari ini</p>
        </div>

        <!-- Pengeluaran Hari Ini -->
        <div class="bg-white p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl border border-[#c4c5d7]/30 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between gap-3 mb-3">
                <span class="text-[10px] sm:text-xs font-bold text-[#747686] uppercase tracking-wider leading-tight">Pengeluaran Hari Ini</span>
                <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-lg sm:rounded-xl bg-[#ffdad6]/60 text-[#ba1a1a] flex items-center justify-center">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">account_balance_wallet</span>
                </div>
            </div>
            <p class="text-xl sm:text-2xl font-extrabold text-[#ba1a1a] break-words">Rp {{ number_format($todayExpenses, 0, ',', '.') }}</p>
            <p class="text-[11px] sm:text-xs text-[#747686] mt-2 font-medium leading-relaxed">Pengeluaran operasional toko</p>
        </div>

        <!-- Total Produk Aktif -->
        <div class="bg-white p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl border border-[#c4c5d7]/30 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between gap-3 mb-3">
                <span class="text-[10px] sm:text-xs font-bold text-[#747686] uppercase tracking-wider leading-tight">Total Produk</span>
                <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-lg sm:rounded-xl bg-[#eff4ff] text-[#0037b0] flex items-center justify-center">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">inventory_2</span>
                </div>
            </div>
            <p class="text-xl sm:text-2xl font-extrabold text-[#0b1c30]">{{ $totalProducts }}</p>
            <p class="text-[11px] sm:text-xs text-amber-600 mt-2 font-semibold flex items-start gap-1 leading-relaxed">
                <span class="material-symbols-outlined text-sm shrink-0">warning</span>
                <span>{{ count($lowStockProducts) }} produk stok menipis</span>
            </p>
        </div>
    </div>

    <!-- Quick Actions Banner -->
    <div class="bg-gradient-to-r from-[#0037b0] to-[#1d4ed8] rounded-xl sm:rounded-2xl p-4 sm:p-5 lg:p-6 text-white shadow-lg flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
        <div class="min-w-0">
            <h3 class="text-base sm:text-lg font-bold">Aksi Cepat Kasir & Toko</h3>
            <p class="text-[11px] sm:text-xs text-[#cad3ff] mt-0.5 leading-relaxed">Kelola transaksi penjualan atau perbarui stok dengan cepat.</p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3 w-full lg:w-auto shrink-0">
            <a href="{{ route('pos.index') }}" class="w-full sm:w-auto px-4 sm:px-5 py-2.5 bg-white text-[#0037b0] font-bold text-xs rounded-xl shadow hover:bg-[#eff4ff] transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-lg">point_of_sale</span>
                <span>Mulai Kasir POS</span>
            </a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('products.create') }}" class="w-full sm:w-auto px-4 py-2.5 bg-[#cad3ff]/20 text-white font-semibold text-xs rounded-xl border border-white/30 hover:bg-white/20 transition-all flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-lg">add</span>
                <span>Tambah Produk</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Sales Analytics & Top Products Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
        <!-- Sales Chart (2 cols) -->
        <div class="lg:col-span-2 bg-white p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl border border-[#c4c5d7]/30 shadow-sm min-w-0">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4 sm:mb-6">
                <div class="min-w-0">
                    <h3 class="font-bold text-sm sm:text-base text-[#0b1c30]">Grafik Penjualan 7 Hari Terakhir</h3>
                    <p class="text-[11px] sm:text-xs text-[#747686]">Tren pendapatan harian</p>
                </div>
            </div>
            <div class="h-52 sm:h-60 lg:h-64 relative w-full min-w-0">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Top Selling Products -->
        <div class="bg-white p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl border border-[#c4c5d7]/30 shadow-sm min-w-0">
            <h3 class="font-bold text-sm sm:text-base text-[#0b1c30] mb-4">Produk Terlaris</h3>
            <div class="space-y-3 sm:space-y-4">
                @forelse($topProducts as $item)
                <div class="flex items-start justify-between gap-3 border-b border-[#c4c5d7]/20 pb-3 last:border-0 last:pb-0">
                    <div class="min-w-0">
                        <p class="text-xs sm:text-sm font-semibold text-[#0b1c30] truncate" title="{{ $item->product_name }}">{{ $item->product_name }}</p>
                        <p class="text-[10px] sm:text-xs text-[#747686] mt-0.5">{{ (floor($item->total_qty) == $item->total_qty) ? (int)$item->total_qty : rtrim(rtrim(number_format($item->total_qty, 3, '.', ''), '0'), '.') }} terjual</p>
                    </div>
                    <span class="text-[10px] sm:text-xs font-bold text-[#0037b0] whitespace-nowrap">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</span>
                </div>
                @empty
                <p class="text-xs text-[#747686] text-center py-6">Belum ada data penjualan.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Low Stock Alert & Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
        <!-- Peringatan Stok Menipis -->
        <div class="bg-white p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl border border-[#c4c5d7]/30 shadow-sm min-w-0">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                <h3 class="font-bold text-sm sm:text-base text-[#0b1c30] flex items-start sm:items-center gap-2">
                    <span class="material-symbols-outlined text-amber-500 shrink-0">warning</span>
                    <span>Peringatan Stok Menipis (<= 10)</span>
                </h3>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('stock.in') }}" class="text-xs font-bold text-[#0037b0] hover:underline self-start sm:self-auto whitespace-nowrap">Tambah Stok</a>
                @endif
            </div>

            <div class="overflow-x-auto -mx-1 px-1">
                <table class="w-full min-w-[520px] text-left text-xs">
                    <thead>
                        <tr class="text-[#747686] uppercase font-bold border-b border-[#c4c5d7]/30">
                            <th class="py-2.5 px-3 whitespace-nowrap">Kode</th>
                            <th class="py-2.5 px-3 whitespace-nowrap">Produk</th>
                            <th class="py-2.5 px-3 whitespace-nowrap">Kategori</th>
                            <th class="py-2.5 px-3 text-right whitespace-nowrap">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#c4c5d7]/20">
                        @forelse($lowStockProducts as $prod)
                        <tr>
                            <td class="py-2.5 px-3 font-mono font-semibold whitespace-nowrap">{{ $prod->code }}</td>
                            <td class="py-2.5 px-3 font-semibold text-[#0b1c30] whitespace-nowrap">{{ $prod->name }}</td>
                            <td class="py-2.5 px-3 text-[#747686] whitespace-nowrap">{{ $prod->category }}</td>
                            <td class="py-2.5 px-3 text-right font-bold text-rose-600 whitespace-nowrap">{{ $prod->formatted_stock }} {{ $prod->unit }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-[#747686]">Semua stok produk dalam kondisi aman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Transaksi Terakhir -->
        <div class="bg-white p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl border border-[#c4c5d7]/30 shadow-sm min-w-0">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h3 class="font-bold text-sm sm:text-base text-[#0b1c30]">Transaksi Terbaru</h3>
                <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-[#0037b0] hover:underline whitespace-nowrap">Lihat Semua</a>
            </div>

            <div class="space-y-2 sm:space-y-3">
                @forelse($recentTransactions as $tx)
                <div class="flex flex-col min-[420px]:flex-row min-[420px]:items-center min-[420px]:justify-between gap-2 sm:gap-3 p-3 rounded-xl bg-[#f8f9ff] border border-[#c4c5d7]/30">
                    <div class="min-w-0">
                        <p class="text-xs font-bold font-mono text-[#0037b0] truncate">{{ $tx->invoice_number }}</p>
                        <p class="text-[10px] sm:text-[11px] text-[#747686] truncate">{{ $tx->created_at->format('d/m/Y H:i') }} • {{ $tx->user->name }}</p>
                    </div>
                    <div class="text-left min-[420px]:text-right shrink-0">
                        <p class="text-xs sm:text-sm font-bold text-[#0b1c30]">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</p>
                        <span class="inline-block px-2 py-0.5 text-[9px] sm:text-[10px] font-bold uppercase rounded-full {{ $tx->payment_method === 'cash' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ strtoupper($tx->payment_method) }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-xs text-[#747686] text-center py-6">Belum ada transaksi.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('salesChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartDates) !!},
                    datasets: [{
                        label: 'Penjualan (Rp)',
                        data: {!! json_encode($chartSales) !!},
                        borderColor: '#0037b0',
                        backgroundColor: 'rgba(0, 55, 176, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: '#0037b0',
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(196, 197, 215, 0.2)' },
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
