@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaction->invoice_number)
@section('header_title', 'Detail Transaksi Penjualan')
@section('header_subtitle', 'Rincian invoice ' . $transaction->invoice_number)

@section('content')
<div class="max-w-3xl mx-auto space-y-4 sm:space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5 sm:gap-4">
        <a href="{{ route('transactions.index') }}" class="px-4 py-2 bg-white border border-[#c4c5d7] rounded-xl text-xs font-semibold text-[#434655] hover:bg-[#eff4ff] flex items-center justify-center gap-1.5 transition-colors">
            <span class="material-symbols-outlined text-base">arrow_back</span>
            <span>Kembali ke Riwayat</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('pos.receipt', $transaction->id) }}" class="flex-1 sm:flex-initial px-4 py-2 bg-white border border-[#0037b0] text-[#0037b0] font-bold text-xs rounded-xl hover:bg-[#eff4ff] flex items-center justify-center gap-1.5 transition-colors">
                <span class="material-symbols-outlined text-base">print</span>
                <span>Cetak Struk</span>
            </a>

            @if(auth()->user()->isAdmin() && $transaction->status === 'success')
            <form method="POST" action="{{ route('transactions.cancel', $transaction->id) }}" onsubmit="return confirm('Batalkan transaksi ini? Stok produk akan dikembalikan otomatis.')" class="flex-1 sm:flex-initial">
                @csrf
                <button type="submit" class="w-full px-4 py-2 bg-rose-600 text-white font-bold text-xs rounded-xl shadow hover:bg-rose-700 flex items-center justify-center gap-1.5 transition-colors">
                    <span class="material-symbols-outlined text-base">cancel</span>
                    <span>Batalkan Transaksi</span>
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Invoice Card Details -->
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm p-4 sm:p-6 space-y-5 sm:space-y-6">

        <!-- Header info -->
        <div class="flex flex-col sm:flex-row justify-between items-start border-b border-[#c4c5d7]/30 pb-4 sm:pb-6 gap-3 sm:gap-4">
            <div>
                <span class="text-[11px] sm:text-xs font-bold text-[#747686] uppercase tracking-wider">Nomor Invoice</span>
                <h2 class="text-lg sm:text-xl font-extrabold text-[#0037b0] font-mono mt-0.5">{{ $transaction->invoice_number }}</h2>
                <p class="text-[11px] sm:text-xs text-[#747686] mt-1">{{ $transaction->created_at->timezone('Asia/Jakarta')->format('l, d F Y - H:i:s') }}</p>
            </div>

            <div class="text-left sm:text-right">
                <span class="inline-block px-3 py-1 rounded-full font-bold text-xs uppercase {{ $transaction->status === 'success' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                    Status: {{ $transaction->status }}
                </span>
                <p class="text-xs text-[#434655] mt-1.5 font-medium">Kasir: <strong class="text-[#0b1c30]">{{ $transaction->user->name ?? '-' }}</strong></p>
            </div>
        </div>

        <!-- Rincian Item Penjualan -->
        <div>
            <h4 class="font-bold text-xs text-[#0b1c30] uppercase tracking-wider mb-2.5">Item Produk Terjual</h4>

            <div class="overflow-x-auto border border-[#c4c5d7]/30 rounded-xl">
                <table class="w-full min-w-[480px] text-left text-xs">
                    <thead>
                        <tr class="bg-[#f8f9ff] text-[#747686] font-bold uppercase border-b border-[#c4c5d7]/30">
                            <th class="py-3 px-4">Nama Produk</th>
                            <th class="py-3 px-4 text-right">Harga Satuan</th>
                            <th class="py-3 px-4 text-center">Jumlah (Qty)</th>
                            <th class="py-3 px-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#c4c5d7]/20">
                        @foreach($transaction->details as $d)
                        <tr>
                            <td class="py-3 px-4 font-semibold text-[#0b1c30]">{{ $d->product_name }}</td>
                            <td class="py-3 px-4 text-right text-[#747686] whitespace-nowrap">Rp {{ number_format($d->selling_price, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-center font-bold">{{ $d->formatted_quantity }} {{ $d->product->unit ?? '' }}</td>
                            <td class="py-3 px-4 text-right font-bold text-[#0037b0] whitespace-nowrap">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Rincian Pembayaran -->
        <div class="bg-[#f8f9ff] p-4 rounded-xl border border-[#c4c5d7]/30 space-y-2 text-xs">
            <div class="flex justify-between text-[#747686]">
                <span>Metode Pembayaran:</span>
                <span class="font-bold uppercase text-[#0b1c30]">{{ $transaction->payment_method }}</span>
            </div>
            <div class="flex justify-between text-[#747686]">
                <span>Uang Diterima:</span>
                <span class="font-semibold text-[#0b1c30]">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-[#747686]">
                <span>Uang Kembalian:</span>
                <span class="font-semibold text-[#0b1c30]">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm sm:text-base font-extrabold text-[#0b1c30] border-t border-[#c4c5d7]/30 pt-2">
                <span>TOTAL AKHIR:</span>
                <span class="text-[#0037b0]">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($transaction->notes)
        <div class="text-xs text-[#747686] bg-amber-50 p-3 rounded-xl border border-amber-200">
            <strong>Catatan:</strong> {{ $transaction->notes }}
        </div>
        @endif

    </div>
</div>
@endsection