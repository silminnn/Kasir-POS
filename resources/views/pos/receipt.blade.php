@extends('layouts.app')

@section('title', 'Struk Transaksi ' . $transaction->invoice_number)
@section('header_title', 'Struk Transaksi Penjualan')
@section('header_subtitle', 'Bukti transaksi resmi Bakso Ikan Sinar Bahari')

@section('content')
<div class="max-w-md mx-auto space-y-4 sm:space-y-6">

    <!-- Action Buttons -->
    <div class="flex flex-col min-[420px]:flex-row items-stretch min-[420px]:items-center justify-between gap-2.5 sm:gap-3 no-print">
        <a href="{{ route('pos.index') }}" class="px-4 py-2 bg-white border border-[#c4c5d7] rounded-xl text-xs font-semibold text-[#434655] hover:bg-[#eff4ff] flex items-center justify-center gap-1.5 transition-colors">
            <span class="material-symbols-outlined text-base">arrow_back</span>
            <span>Kembali ke Kasir</span>
        </a>

        <button onclick="window.print()" class="px-5 py-2.5 bg-[#0037b0] text-white font-bold text-xs rounded-xl shadow-lg shadow-[#0037b0]/20 hover:bg-[#1d4ed8] flex items-center justify-center gap-2 transition-colors">
            <span class="material-symbols-outlined text-base">print</span>
            <span>Cetak Struk</span>
        </button>
    </div>

    <!-- Receipt Card Paper simulation -->
    <div class="bg-white p-5 sm:p-8 rounded-2xl border border-[#c4c5d7]/40 shadow-lg text-[#0b1c30] space-y-5 sm:space-y-6 font-mono text-xs" id="printableReceipt">

        <!-- Header -->
        <div class="text-center space-y-1 font-sans border-b border-dashed border-[#c4c5d7] pb-4">
            <h2 class="text-base sm:text-lg font-bold text-[#0037b0]">BAKSO IKAN SINAR BAHARI</h2>
            <p class="text-[10px] sm:text-[11px] text-[#747686]">Jl. Raya Tasikmalaya No. 88, Tasikmalaya</p>
            <p class="text-[10px] sm:text-[11px] text-[#747686]">Telp/WA: 0812-3456-7890</p>
        </div>

        <!-- Meta info -->
        <div class="space-y-1 text-[10px] sm:text-[11px]">
            <div class="flex justify-between">
                <span>No. Invoice:</span>
                <span class="font-bold">{{ $transaction->invoice_number }}</span>
            </div>
            <div class="flex justify-between">
                <span>Tanggal:</span>
                <span>{{ $transaction->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Kasir:</span>
                <span>{{ $transaction->user->name }}</span>
            </div>
            <div class="flex justify-between">
                <span>Metode:</span>
                <span class="font-bold uppercase">{{ $transaction->payment_method }}</span>
            </div>
        </div>

        <!-- Items Table -->
        <div class="border-t border-b border-dashed border-[#c4c5d7] py-3 space-y-2">
            @foreach($transaction->details as $item)
            <div>
                <div class="font-bold">{{ $item->product_name }}</div>
                <div class="flex justify-between text-[#747686] text-[10px] sm:text-[11px]">
                    <span>{{ $item->formatted_quantity }} {{ $item->product->unit ?? '' }} x Rp {{ number_format($item->selling_price, 0, ',', '.') }}</span>
                    <span class="font-bold text-[#0b1c30]">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Totals -->
        <div class="space-y-1 text-xs pt-1">
            <div class="flex justify-between font-bold text-sm">
                <span>TOTAL:</span>
                <span class="text-[#0037b0]">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Bayar:</span>
                <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Kembali:</span>
                <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Footer Notes -->
        <div class="text-center text-[10px] text-[#747686] border-t border-dashed border-[#c4c5d7] pt-4 font-sans space-y-1">
            <p class="font-bold text-[#0b1c30]">*** TERIMA KASIH ***</p>
            <p>Selamat menikmati Bakso Ikan Sinar Bahari</p>
            <p>Barang yang sudah dibeli tidak dapat ditukar</p>
        </div>
    </div>

</div>

@push('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }

        .no-print {
            display: none !important;
        }

        #printableReceipt,
        #printableReceipt * {
            visibility: visible;
        }

        #printableReceipt {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }
    }
</style>
@endpush
@endsection