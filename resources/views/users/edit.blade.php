@extends('layouts.app')

@section('title', 'Edit Pengguna ' . $user->name)
@section('header_title', 'Edit Pengguna')
@section('header_subtitle', 'Perbarui data & role — kosongkan password jika tidak ingin mengubah')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm p-4 sm:p-6 space-y-5">

        <div class="flex items-center justify-between border-b border-[#c4c5d7]/30 pb-3">
            <h3 class="font-bold text-sm text-[#0b1c30]">Edit: {{ $user->name }}</h3>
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

        <form method="POST" action="{{ route('users.update', $user->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Role</label>
                    <select name="role" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-bold">
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="kasir" {{ old('role', $user->role) === 'kasir' ? 'selected' : '' }}>Kasir</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Status</label>
                    <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-bold">
                        <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="p-3 rounded-xl bg-[#eff4ff] border border-[#cad3ff]/40">
                <p class="text-xs font-bold text-[#0037b0] flex items-center gap-1.5 mb-2">
                    <span class="material-symbols-outlined text-base">lock</span>
                    <span>Ubah Password (opsional)</span>
                </p>
                <p class="text-[11px] text-[#434655] mb-3">Kosongkan jika tidak ingin ganti password. Jika Anda mengubah password <strong>diri sendiri</strong>, wajib isi password lama di bawah.</p>

                @if($user->id === auth()->id())
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-[#0b1c30] mb-1.5">Password Saat Ini (wajib jika ganti password sendiri)</label>
                    <input type="password" name="current_password" placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs">
                </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#0b1c30] mb-1.5">Password Baru</label>
                        <input type="password" name="password" placeholder="••••••••"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#0b1c30] mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-[#c4c5d7]/30 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655] hover:bg-[#eff4ff] text-center">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-bold text-xs rounded-xl shadow-md flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-base">save</span>
                    <span>Perbarui Pengguna</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
