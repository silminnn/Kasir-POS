<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role'     => ['required', Rule::in(['admin', 'kasir'])],
            'status'   => ['required', Rule::in(['active', 'inactive'])],
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
            'status'   => $validated['status'],
        ]);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'   => ['required', Rule::in(['admin', 'kasir'])],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'current_password' => ['nullable', 'string'],
        ]);

        // Guard: jangan sampai tidak ada admin aktif tersisa
        if ($this->wouldLeaveNoActiveAdmin($user, $validated)) {
            return back()->withErrors(['role' => 'Tidak dapat menonaktifkan / mengubah role admin terakhir yang masih aktif. Minimal harus ada 1 admin aktif.'])->withInput();
        }

        // Jika admin mengubah password dirinya sendiri, wajib verifikasi password lama
        if (!empty($validated['password']) && $user->id === Auth::id()) {
            $request->validate([
                'current_password' => ['required', 'string'],
            ]);
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])->withInput();
            }
        }

        $data = [
            'name'   => $validated['name'],
            'email'  => $validated['email'],
            'role'   => $validated['role'],
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        // Guard: jangan hapus admin aktif terakhir
        if ($user->role === 'admin' && $user->status === 'active') {
            $activeAdminCount = User::where('role', 'admin')->where('status', 'active')->count();
            if ($activeAdminCount <= 1) {
                return back()->with('error', 'Tidak dapat menghapus admin terakhir yang masih aktif. Minimal harus ada 1 admin aktif.');
            }
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus!');
    }

    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
            'current_password' => ['nullable', 'string'],
        ]);

        // Jika reset password diri sendiri, wajib konfirmasi password lama
        if ($user->id === Auth::id()) {
            $request->validate([
                'current_password' => ['required', 'string'],
            ]);
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])->withInput();
            }
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', "Password untuk {$user->name} berhasil direset!");
    }

    private function wouldLeaveNoActiveAdmin(User $user, array $validated): bool
    {
        // Hanya relevan jika user yang diedit saat ini adalah admin aktif
        if ($user->role !== 'admin' || $user->status !== 'active') {
            return false;
        }

        // Jika role diubah bukan admin ATAU status diubah jadi inactive
        $willBeNonAdmin = $validated['role'] !== 'admin';
        $willBeInactive = $validated['status'] !== 'active';

        if (!$willBeNonAdmin && !$willBeInactive) {
            return false;
        }

        $activeAdminCount = User::where('role', 'admin')->where('status', 'active')->count();

        // Jika hanya 1 admin aktif dan ini dia, maka akan habis
        return $activeAdminCount <= 1;
    }
}
