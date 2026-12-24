@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('header_title', 'Laporan Penjualan Produk')
@section('header_subtitle', 'Analisis total omset penjualan dan unit produk terjual')

@section('content')
<div class="space-y-4 sm:space-y-6">

    <!-- Date Range Filter Header -->
    <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-[#c4c5d7]/30 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 sm:gap-4">
        <div>
            <h3 class="font-bold text-sm sm:text-base text-[#0b1c30]">Periode Laporan Penjualan</h3>
            <p class="text-[11px] sm:text-xs text-[#747686]">Filter berdasarkan rentang tanggal</p>
        </div>

        <form method="GET" action="{{ route('reports.sales') }}" class="flex flex-wrap items-center gap-2">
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

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-6">
        <div class="bg-white p-4 sm:p-6 rounded-2xl border border-[#c4c5d7]/30 shadow-sm">
            <span class="text-[11px] sm:text-xs font-bold text-[#747686] uppercase tracking-wider">Total Omset Penjualan</span>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#0037b0] mt-1.5 sm:mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-[11px] sm:text-xs text-[#747686] mt-1 font-medium">Periode: {{ date('d/m/Y', strtotime($startDate)) }} - {{ date('d/m/Y', strtotime($endDate)) }}</p>
        </div>

        <div class="bg-white p-4 sm:p-6 rounded-2xl border border-[#c4c5d7]/30 shadow-sm">
            <span class="text-[11px] sm:text-xs font-bold text-[#747686] uppercase tracking-wider">Total Transaksi Sukses</span>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#0b1c30] mt-1.5 sm:mt-2">{{ $totalTransactions }}</p>
            <p class="text-[11px] sm:text-xs text-[#747686] mt-1 font-medium">Jumlah invoice berhasil diproses</p>
        </div>
    </div>

    <!-- Sales Breakdown per Product -->
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm overflow-hidden">
        <div class="p-3.5 sm:p-4 border-b border-[#c4c5d7]/30 bg-[#f8f9ff]/50">
            <h3 class="font-bold text-sm sm:text-base text-[#0b1c30]">Penjualan Berdasarkan Produk</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[500px] text-left text-xs">
                <thead>
                    <tr class="bg-[#f8f9ff] text-[#747686] font-bold uppercase border-b border-[#c4c5d7]/30">
                        <th class="py-3.5 px-4">Nama Produk</th>
                        <th class="py-3.5 px-4 text-center">Total Terjual (Qty)</th>
                        <th class="py-3.5 px-4 text-right">Total Penjualan (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c4c5d7]/20">
                    @forelse($itemSales as $item)
                    <tr class="hover:bg-[#eff4ff]/30 transition-colors">
                        <td class="py-3 px-4 font-semibold text-[#0b1c30] whitespace-nowrap">{{ $item->product_name }}</td>
                        <td class="py-3 px-4 text-center font-bold">{{ (floor($item->total_quantity) == $item->total_quantity) ? (int)$item->total_quantity : rtrim(rtrim(number_format($item->total_quantity, 3, '.', ''), '0'), '.') }}</td>
                        <td class="py-3 px-4 text-right font-extrabold text-[#0037b0] whitespace-nowrap">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-8 text-center text-[#747686]">Tidak ada data penjualan pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Daily Sales Breakdown Table -->
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm overflow-hidden">
        <div class="p-3.5 sm:p-4 border-b border-[#c4c5d7]/30 bg-[#f8f9ff]/50">
            <h3 class="font-bold text-sm sm:text-base text-[#0b1c30]">Penjualan Harian</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[500px] text-left text-xs">
                <thead>
                    <tr class="bg-[#f8f9ff] text-[#747686] font-bold uppercase border-b border-[#c4c5d7]/30">
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Transaksi</th>
                        <th class="py-3.5 px-4 text-right">Total Pendapatan (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c4c5d7]/20">
                    @forelse($dailySales as $ds)
                    <tr class="hover:bg-[#eff4ff]/30 transition-colors">
                        <td class="py-3 px-4 font-mono font-bold text-[#0b1c30] whitespace-nowrap">{{ date('d/m/Y', strtotime($ds->date)) }}</td>
                        <td class="py-3 px-4 text-center font-semibold">{{ $ds->count }} transaksi</td>
                        <td class="py-3 px-4 text-right font-extrabold text-[#0037b0] whitespace-nowrap">Rp {{ number_format($ds->total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-8 text-center text-[#747686]">Belum ada transaksi harian.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
