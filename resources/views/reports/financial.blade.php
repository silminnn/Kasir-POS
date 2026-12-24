@extends('layouts.app')

@section('title', 'Laporan Keuangan (Laba Rugi)')
@section('header_title', 'Laporan Keuangan & Laba Rugi')
@section('header_subtitle', 'Analisis pendapatan kotor, HPP produk, beban pengeluaran, dan laba bersih toko')

@section('content')
<div class="space-y-4 sm:space-y-6">

    <!-- Date Range Filter Header -->
    <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-[#c4c5d7]/30 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 sm:gap-4">
        <div>
            <h3 class="font-bold text-sm sm:text-base text-[#0b1c30]">Periode Laporan Laba Rugi</h3>
            <p class="text-[11px] sm:text-xs text-[#747686]">Filter perhitungan keuangan berdasarkan rentang waktu</p>
        </div>

        <form method="GET" action="{{ route('reports.financial') }}" class="flex flex-wrap items-center gap-2">
            <div class="flex items-center gap-1.5 flex-1 sm:flex-initial">
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full sm:w-auto py-1.5 px-2.5 rounded-xl border border-[#c4c5d7] text-xs font-semibold">
                <span class="text-xs text-[#747686]">-</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full sm:w-auto py-1.5 px-2.5 rounded-xl border border-[#c4c5d7] text-xs font-semibold">
            </div>
            <button type="submit" class="px-4 py-1.5 bg-[#0037b0] text-white font-bold text-xs rounded-xl shadow shadow-[#0037b0]/20 hover:bg-[#1d4ed8] transition-colors">
                Tampilkan
            </button>
        </form>
    </div>

    <!-- Executive Profit & Loss Summary Card -->
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm p-4 sm:p-6 space-y-4 sm:space-y-6">
        <h3 class="font-bold text-sm sm:text-base text-[#0b1c30] border-b border-[#c4c5d7]/30 pb-3">Ringkasan Laba Rugi (Profit & Loss)</h3>

        <div class="space-y-3 sm:space-y-4">

            <!-- Revenue -->
            <div class="flex flex-col min-[480px]:flex-row justify-between items-start min-[480px]:items-center p-3.5 sm:p-4 rounded-xl bg-[#f8f9ff] border border-[#c4c5d7]/30 gap-1.5">
                <div>
                    <p class="text-[11px] sm:text-xs font-bold text-[#747686] uppercase">(+) Total Pendapatan Penjualan (Gross Revenue)</p>
                    <p class="text-[10px] sm:text-[11px] text-[#747686]">Penerimaan bruto dari transaksi kasir yang sukses</p>
                </div>
                <span class="text-base sm:text-lg font-extrabold text-[#0037b0]">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            </div>

            <!-- COGS / HPP -->
            <div class="flex flex-col min-[480px]:flex-row justify-between items-start min-[480px]:items-center p-3.5 sm:p-4 rounded-xl bg-[#f8f9ff] border border-[#c4c5d7]/30 gap-1.5">
                <div>
                    <p class="text-[11px] sm:text-xs font-bold text-[#747686] uppercase">(-) Harga Pokok Penjualan (HPP / Modal Produk)</p>
                    <p class="text-[10px] sm:text-[11px] text-[#747686]">Beban HPP dari seluruh produk yang terjual</p>
                </div>
                <span class="text-base sm:text-lg font-extrabold text-amber-700">- Rp {{ number_format($cogs, 0, ',', '.') }}</span>
            </div>

            <!-- Gross Profit -->
            <div class="flex flex-col min-[480px]:flex-row justify-between items-start min-[480px]:items-center p-3.5 sm:p-4 rounded-xl bg-[#eff4ff] border border-[#cad3ff] gap-1.5">
                <div>
                    <p class="text-[11px] sm:text-xs font-bold text-[#0037b0] uppercase font-mono">(=) LABA KOTOR (GROSS PROFIT)</p>
                    <p class="text-[10px] sm:text-[11px] text-[#747686]">Pendapatan Penjualan dikurangi HPP Produk</p>
                </div>
                <span class="text-lg sm:text-xl font-extrabold text-[#0037b0]">Rp {{ number_format($grossProfit, 0, ',', '.') }}</span>
            </div>

            <!-- Operating Expenses -->
            <div class="flex flex-col min-[480px]:flex-row justify-between items-start min-[480px]:items-center p-3.5 sm:p-4 rounded-xl bg-[#f8f9ff] border border-[#c4c5d7]/30 gap-1.5">
                <div>
                    <p class="text-[11px] sm:text-xs font-bold text-[#747686] uppercase">(-) Total Beban Pengeluaran Operasional</p>
                    <p class="text-[10px] sm:text-[11px] text-[#747686]">Biaya bahan tambahan, utilitas, dan pengeluaran lain</p>
                </div>
                <span class="text-base sm:text-lg font-extrabold text-[#ba1a1a]">- Rp {{ number_format($totalExpenses, 0, ',', '.') }}</span>
            </div>

            <!-- Net Profit Highlight -->
            <div class="flex flex-col min-[480px]:flex-row justify-between items-start min-[480px]:items-center p-4 sm:p-6 rounded-2xl {{ $netProfit >= 0 ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }} shadow-lg gap-2">
                <div>
                    <p class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-white/80">(=) LABA BERSIH (NET PROFIT)</p>
                    <p class="text-[10px] sm:text-xs text-white/90 mt-0.5">Keuntungan bersih yang diterima toko Bakso Ikan Sinar Bahari</p>
                </div>
                <span class="text-xl sm:text-2xl font-black">Rp {{ number_format($netProfit, 0, ',', '.') }}</span>
            </div>

        </div>
    </div>

    <!-- Expenses Breakdown by Category -->
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm overflow-hidden">
        <div class="p-3.5 sm:p-4 border-b border-[#c4c5d7]/30 bg-[#f8f9ff]/50">
            <h3 class="font-bold text-sm sm:text-base text-[#0b1c30]">Rincian Pengeluaran Berdasarkan Kategori</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[450px] text-left text-xs">
                <thead>
                    <tr class="bg-[#f8f9ff] text-[#747686] font-bold uppercase border-b border-[#c4c5d7]/30">
                        <th class="py-3.5 px-4">Kategori Pengeluaran</th>
                        <th class="py-3.5 px-4 text-right">Total Beban (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c4c5d7]/20">
                    @forelse($expenseCategories as $cat)
                    <tr class="hover:bg-[#eff4ff]/30 transition-colors">
                        <td class="py-3 px-4 font-semibold text-[#0b1c30] whitespace-nowrap">{{ $cat->category }}</td>
                        <td class="py-3 px-4 text-right font-extrabold text-[#ba1a1a] whitespace-nowrap">Rp {{ number_format($cat->total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="py-8 text-center text-[#747686]">Belum ada data pengeluaran pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection