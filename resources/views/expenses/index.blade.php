@extends('layouts.app')

@section('title', 'Pengeluaran Operasional')
@section('header_title', 'Catatan Pengeluaran Operasional')
@section('header_subtitle', 'Kelola beban biaya operasional toko dan bahan baku')

@section('content')
<div class="space-y-4 sm:space-y-6">

    <!-- KPI Summary & Add Form -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        
        <!-- Summary Card -->
        <div class="bg-white p-4 sm:p-6 rounded-2xl border border-[#c4c5d7]/30 shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-[11px] sm:text-xs font-bold text-[#747686] uppercase tracking-wider">Total Pengeluaran Filtered</span>
                <p class="text-2xl sm:text-3xl font-extrabold text-[#ba1a1a] mt-1.5 sm:mt-2">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</p>
                <p class="text-[11px] sm:text-xs text-[#747686] mt-1 font-medium">Beban biaya operasional toko tercatat</p>
            </div>
            
            <div class="mt-4 sm:mt-6 pt-3 sm:pt-4 border-t border-[#c4c5d7]/20 flex items-center gap-2 text-xs text-[#434655]">
                <span class="material-symbols-outlined text-base text-[#0037b0] shrink-0">info</span>
                <span class="text-[11px] leading-tight">Pengeluaran memotong Laba Bersih di Laporan Keuangan.</span>
            </div>
        </div>

        <!-- Add Expense Form -->
        <div class="lg:col-span-2 bg-white p-4 sm:p-6 rounded-2xl border border-[#c4c5d7]/30 shadow-sm space-y-3 sm:space-y-4">
            <h3 class="font-bold text-sm sm:text-base text-[#0b1c30] flex items-center gap-2">
                <span class="material-symbols-outlined text-[#0037b0]">add_card</span>
                <span>Catat Pengeluaran Baru</span>
            </h3>

            <form method="POST" action="{{ route('expenses.store') }}" class="space-y-3">
                @csrf
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-[#0b1c30] mb-1 uppercase">Judul / Keperluan</label>
                        <input type="text" name="title" required placeholder="Cth: Pembelian Bawang & Rempah"
                               class="w-full px-3 py-2 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-[#0b1c30] mb-1 uppercase">Nominal (Rp)</label>
                        <input type="number" name="amount" min="0" required placeholder="0"
                               class="w-full px-3 py-2 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-bold text-[#ba1a1a]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-[#0b1c30] mb-1 uppercase">Kategori</label>
                        <input type="text" name="category" required value="Operasional" placeholder="Bahan Baku, Utilitas, Gaji..."
                               class="w-full px-3 py-2 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-[#0b1c30] mb-1 uppercase">Tanggal</label>
                        <input type="date" name="date" required value="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-[#0b1c30] mb-1 uppercase">Catatan (Opsional)</label>
                    <input type="text" name="notes" placeholder="Keterangan tambahan..."
                           class="w-full px-3 py-2 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs">
                </div>

                <div class="flex justify-end pt-1">
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-bold text-xs rounded-xl shadow shadow-[#0037b0]/20 flex items-center justify-center gap-1.5 transition-colors">
                        <span class="material-symbols-outlined text-base">save</span>
                        <span>Simpan Pengeluaran</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Expenses Table -->
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm overflow-hidden">
        
        <!-- Filter Header -->
        <div class="p-3.5 sm:p-4 border-b border-[#c4c5d7]/30 bg-[#f8f9ff]/50">
            <form method="GET" action="{{ route('expenses.index') }}" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5 sm:gap-3">
                <div class="flex items-center gap-1.5 flex-1 sm:flex-initial">
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full sm:w-auto py-1.5 px-2.5 rounded-xl border border-[#c4c5d7] text-xs">
                    <span class="text-xs text-[#747686]">-</span>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full sm:w-auto py-1.5 px-2.5 rounded-xl border border-[#c4c5d7] text-xs">
                </div>

                <select name="category" onchange="this.form.submit()" class="py-1.5 px-3 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655]">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-3.5 py-1.5 bg-[#eff4ff] text-[#0037b0] font-bold text-xs rounded-xl hover:bg-[#cad3ff] transition-colors">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-xs">
                <thead>
                    <tr class="bg-[#f8f9ff] text-[#747686] font-bold uppercase border-b border-[#c4c5d7]/30">
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Keperluan / Judul</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4 text-right">Nominal</th>
                        <th class="py-3.5 px-4">Oleh User</th>
                        <th class="py-3.5 px-4">Catatan</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c4c5d7]/20">
                    @forelse($expenses as $exp)
                    <tr class="hover:bg-[#eff4ff]/30 transition-colors">
                        <td class="py-3 px-4 font-mono text-[#747686] whitespace-nowrap">{{ date('d/m/Y', strtotime($exp->date)) }}</td>
                        <td class="py-3 px-4 font-semibold text-[#0b1c30] whitespace-nowrap">{{ $exp->title }}</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-block px-2.5 py-0.5 rounded-full font-bold text-[10px] bg-[#eff4ff] text-[#0037b0] border border-[#cad3ff]">
                                {{ $exp->category }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right font-extrabold text-[#ba1a1a] whitespace-nowrap">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-[#434655] font-medium whitespace-nowrap">{{ $exp->user->name ?? '-' }}</td>
                        <td class="py-3 px-4 text-[#747686] italic">{{ $exp->notes ?? '-' }}</td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <form method="POST" action="{{ route('expenses.destroy', $exp->id) }}" onsubmit="return confirm('Hapus pencatatan pengeluaran ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1 rounded-lg text-rose-600 hover:bg-rose-50" title="Hapus">
                                    <span class="material-symbols-outlined text-base">delete</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-[#747686]">Belum ada pencatatan pengeluaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 sm:p-4 border-t border-[#c4c5d7]/30 bg-[#f8f9ff]">
            {{ $expenses->links() }}
        </div>
    </div>

</div>
@endsection
