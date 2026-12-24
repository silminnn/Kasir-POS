@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('header_title', 'Tambah Pengguna Baru')
@section('header_subtitle', 'Buat akun Admin atau Kasir — password minimal 8 karakter')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm p-4 sm:p-6 space-y-5">

        <div class="flex items-center justify-between border-b border-[#c4c5d7]/30 pb-3">
            <h3 class="font-bold text-sm text-[#0b1c30]">Form Pengguna Baru</h3>
            <a href="{{ route('users.index') }}" class="text-xs font-semibold text-[#747686] hover:text-[#0037b0] flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Kembali</span>
            </a>
        </div>

        @if($errors->any())
            <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium space-y-1">
                @foreach($errors->all() as $err)
                    <p>• {{ $err }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Contoh: Kasir Sinar Bahari 2"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Email (untuk login)</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       placeholder="kasir2@sinarbahari.com"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
                <p class="text-[11px] text-[#747686] mt-1">Harus unik — tidak boleh sama dengan pengguna lain.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Password (min 8)</label>
                    <input type="password" name="password" required placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Role</label>
                    <select name="role" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-bold">
                        <option value="kasir" {{ old('role') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    <p class="text-[11px] text-[#747686] mt-1">Kasir: hanya Kasir & Riwayat. Admin: semua menu.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Status</label>
                    <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-bold">
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <p class="text-[11px] text-[#747686] mt-1">Inactive = tidak bisa login.</p>
                </div>
            </div>

            <div class="pt-4 border-t border-[#c4c5d7]/30 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655] hover:bg-[#eff4ff] text-center">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-bold text-xs rounded-xl shadow-md flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-base">person_add</span>
                    <span>Simpan Pengguna</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
