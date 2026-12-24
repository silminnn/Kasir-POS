@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('header_title', 'Riwayat Transaksi Penjualan')
@section('header_subtitle', 'Daftar seluruh transaksi yang telah diproses di kasir')

@section('content')
<div class="space-y-4 sm:space-y-6">

    <!-- Filter & Search Header -->
    <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-[#c4c5d7]/30 shadow-sm">
        <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5 sm:gap-3">
            <div class="relative flex-1 min-w-[180px]">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#747686] text-lg">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor invoice (INV-2026...)..."
                    class="w-full pl-9 pr-3 py-2 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select name="payment_method" onchange="this.form.submit()" class="flex-1 sm:flex-initial py-2 px-3 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655]">
                    <option value="">Semua Pembayaran</option>
                    <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Tunai (Cash)</option>
                    <option value="qris" {{ request('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                    <option value="transfer" {{ request('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                </select>

                <div class="flex items-center gap-1.5 flex-1 sm:flex-initial">
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full sm:w-auto py-2 px-2.5 rounded-xl border border-[#c4c5d7] text-xs">
                    <span class="text-xs text-[#747686]">-</span>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full sm:w-auto py-2 px-2.5 rounded-xl border border-[#c4c5d7] text-xs">
                </div>

                <button type="submit" class="px-4 py-2 bg-[#0037b0] text-white font-bold text-xs rounded-xl shadow shadow-[#0037b0]/20 hover:bg-[#1d4ed8] transition-colors">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-xs">
                <thead>
                    <tr class="bg-[#f8f9ff] text-[#747686] font-bold uppercase border-b border-[#c4c5d7]/30">
                        <th class="py-3.5 px-4">No. Invoice</th>
                        <th class="py-3.5 px-4">Waktu Transaksi</th>
                        <th class="py-3.5 px-4">Kasir</th>
                        <th class="py-3.5 px-4 text-center">Metode</th>
                        <th class="py-3.5 px-4 text-right">Total Tagihan</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c4c5d7]/20">
                    @forelse($transactions as $tx)
                    <tr class="hover:bg-[#eff4ff]/30 transition-colors">
                        <td class="py-3 px-4 font-mono font-bold text-[#0037b0] whitespace-nowrap">{{ $tx->invoice_number }}</td>
                        <td class="py-3 px-4 text-[#747686] font-mono whitespace-nowrap">{{ $tx->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                        <td class="py-3 px-4 font-semibold text-[#0b1c30] whitespace-nowrap">{{ $tx->user->name ?? '-' }}</td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <span class="inline-block px-2.5 py-0.5 rounded-full font-bold text-[10px] uppercase {{ $tx->payment_method === 'cash' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $tx->payment_method }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right font-extrabold text-[#0b1c30] whitespace-nowrap">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            @if($tx->status === 'success')
                            <span class="inline-block px-2 py-0.5 rounded-full font-bold text-[10px] uppercase bg-emerald-100 text-emerald-800">Sukses</span>
                            @else
                            <span class="inline-block px-2 py-0.5 rounded-full font-bold text-[10px] uppercase bg-rose-100 text-rose-800">Dibatalkan</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('transactions.show', $tx->id) }}" class="p-1.5 rounded-lg text-[#0037b0] hover:bg-[#eff4ff]" title="Detail">
                                    <span class="material-symbols-outlined text-lg">visibility</span>
                                </a>
                                <a href="{{ route('pos.receipt', $tx->id) }}" class="p-1.5 rounded-lg text-[#565e74] hover:bg-[#eff4ff]" title="Struk">
                                    <span class="material-symbols-outlined text-lg">print</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-[#747686]">Tidak ada data riwayat transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 sm:p-4 border-t border-[#c4c5d7]/30 bg-[#f8f9ff]">
            {{ $transactions->links() }}
        </div>
    </div>

</div>
@endsection