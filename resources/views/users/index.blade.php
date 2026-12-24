@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('header_title', 'Manajemen Pengguna')
@section('header_subtitle', 'Kelola akun Admin & Kasir — reset password kasir yang lupa langsung dari sini')

@section('content')
<div class="space-y-4 sm:space-y-6">

    <!-- Top Bar: Search + Filter + Add -->
    <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3 bg-white p-3.5 sm:p-4 rounded-2xl border border-[#c4c5d7]/30 shadow-sm">

        <form method="GET" action="{{ route('users.index') }}" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5 flex-1 min-w-0">
            <div class="relative flex-1 min-w-[180px]">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#747686] text-lg">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs font-medium">
            </div>
            <select name="role" onchange="this.form.submit()" class="py-2 px-3 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655]">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="kasir" {{ request('role') === 'kasir' ? 'selected' : '' }}>Kasir</option>
            </select>
            <select name="status" onchange="this.form.submit()" class="py-2 px-3 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655]">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @if(request('search') || request('role') || request('status'))
            <a href="{{ route('users.index') }}" class="px-3 py-2 rounded-xl border border-[#c4c5d7] text-xs font-semibold text-[#434655] hover:bg-[#eff4ff] text-center">Reset</a>
            @endif
        </form>

        <a href="{{ route('users.create') }}" class="px-4 py-2.5 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-bold text-xs rounded-xl shadow-md shadow-[#0037b0]/20 flex items-center justify-center gap-2 shrink-0 transition-colors">
            <span class="material-symbols-outlined text-base">person_add</span>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    <!-- Info Banner -->
    <div class="p-3 rounded-xl bg-[#eff4ff] border border-[#cad3ff]/40 text-[11px] text-[#434655] leading-relaxed flex gap-2">
        <span class="material-symbols-outlined text-base text-[#0037b0] shrink-0">info</span>
        <span><strong>Tips:</strong> Kasir lupa password → klik <strong>Reset Password</strong> di baris kasir tersebut. Tidak perlu email — langsung isi password baru. Admin lupa password → pakai <strong>Lupa password?</strong> di halaman Login (butuh SMTP).</span>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-base">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-base">error</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium space-y-1">
            @foreach($errors->all() as $err)
                <p>• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/30 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-xs">
                <thead>
                    <tr class="bg-[#f8f9ff] text-[#747686] font-bold uppercase border-b border-[#c4c5d7]/30">
                        <th class="py-3.5 px-4">Pengguna</th>
                        <th class="py-3.5 px-4">Email</th>
                        <th class="py-3.5 px-4 text-center">Role</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4">Terdaftar</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c4c5d7]/20">
                    @forelse($users as $u)
                    <tr class="hover:bg-[#eff4ff]/30 transition-colors">
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-full bg-[#cad3ff] text-[#0037b0] font-bold flex items-center justify-center text-[11px] shrink-0">
                                    {{ strtoupper(substr($u->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-[#0b1c30] truncate">{{ $u->name }}</p>
                                    @if($u->id === auth()->id())
                                        <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[9px] font-bold uppercase">Anda</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4 font-mono text-[#434655] whitespace-nowrap">{{ $u->email }}</td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <span class="inline-block px-2.5 py-0.5 rounded-full font-bold text-[10px] uppercase {{ $u->role === 'admin' ? 'bg-[#0037b0] text-white' : 'bg-[#565e74] text-white' }}">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 rounded-full font-bold text-[10px] uppercase {{ $u->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                {{ $u->status }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-[#747686] whitespace-nowrap">{{ $u->created_at->format('d/m/Y H:i') }}</td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('users.edit', $u->id) }}" class="p-1.5 rounded-lg text-[#0037b0] hover:bg-[#eff4ff]" title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </a>
                                <button type="button" onclick="openResetModal({{ $u->id }}, '{{ addslashes($u->name) }}', {{ $u->id === auth()->id() ? 'true' : 'false' }})" class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-50" title="Reset Password">
                                    <span class="material-symbols-outlined text-lg">lock_reset</span>
                                </button>
                                <form method="POST" action="{{ route('users.destroy', $u->id) }}" onsubmit="return confirm('Yakin hapus pengguna {{ addslashes($u->name) }}? Data transaksi tetap, tapi login tidak bisa lagi. Lanjutkan?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 {{ $u->id === auth()->id() ? 'opacity-40 cursor-not-allowed' : '' }}" title="Hapus" {{ $u->id === auth()->id() ? 'disabled' : '' }}>
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-[#747686]">Tidak ada pengguna ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 sm:p-4 border-t border-[#c4c5d7]/30 bg-[#f8f9ff]">
            {{ $users->links() }}
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div id="resetModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-[#c4c5d7]/40 shadow-2xl max-w-md w-full overflow-hidden">
        <div class="p-4 bg-[#0037b0] text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center">
                    <span class="material-symbols-outlined text-xl">lock_reset</span>
                </div>
                <div>
                    <h3 class="font-bold text-sm leading-tight">Reset Password</h3>
                    <p class="text-[11px] text-white/80" id="resetModalSubtitle">Atur password baru</p>
                </div>
            </div>
            <button type="button" onclick="closeResetModal()" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10">
                <span class="material-symbols-outlined text-xl">close</span>
            </button>
        </div>

        <form id="resetForm" method="POST" action="" class="p-4 sm:p-6 space-y-4">
            @csrf
            <div id="resetSelfWarning" class="hidden p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px] leading-relaxed flex gap-2">
                <span class="material-symbols-outlined text-base shrink-0">warning</span>
                <span>Anda mereset password <strong>diri sendiri</strong> — wajib isi password lama untuk konfirmasi.</span>
            </div>

            <div id="resetCurrentPasswordWrap" class="hidden">
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Password Saat Ini (Anda)</label>
                <input type="password" name="current_password" id="resetCurrentPassword" placeholder="••••••••"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Password Baru (min 8 karakter)</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0b1c30] mb-1.5 uppercase">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required placeholder="••••••••"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] text-xs">
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeResetModal()" class="px-4 py-2.5 rounded-xl border border-[#c4c5d7] text-xs font-bold text-[#434655] hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#0037b0] hover:bg-[#1d4ed8] text-white text-xs font-bold rounded-xl shadow-md flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-base">check</span>
                    <span>Reset Password</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openResetModal(userId, userName, isSelf) {
        const modal = document.getElementById('resetModal');
        const form = document.getElementById('resetForm');
        const subtitle = document.getElementById('resetModalSubtitle');
        const selfWarning = document.getElementById('resetSelfWarning');
        const currentWrap = document.getElementById('resetCurrentPasswordWrap');
        const currentInput = document.getElementById('resetCurrentPassword');

        form.action = "{{ url('/users') }}/" + userId + "/reset-password";
        subtitle.textContent = userName + (isSelf ? " — Anda" : "");

        if (isSelf) {
            selfWarning.classList.remove('hidden');
            currentWrap.classList.remove('hidden');
            currentInput.setAttribute('required', 'required');
        } else {
            selfWarning.classList.add('hidden');
            currentWrap.classList.add('hidden');
            currentInput.removeAttribute('required');
            currentInput.value = '';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeResetModal() {
        const modal = document.getElementById('resetModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('resetModal').addEventListener('click', function(e) {
        if (e.target === this) closeResetModal();
    });
</script>
@endpush
