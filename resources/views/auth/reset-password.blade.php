<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Sinar Bahari POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script id="tailwind-config">
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: { sans: ['Inter', 'sans-serif'] },
            colors: { "primary": "#0037b0", "surface": "#f8f9ff", "on-surface": "#0b1c30", "on-surface-variant": "#434655" }
          }
        }
      }
    </script>
</head>
<body class="bg-[#f8f9ff] text-[#0b1c30] antialiased flex items-center justify-center min-h-screen p-3 sm:p-6">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl shadow-[#0037b0]/5 border border-[#c4c5d7]/30 p-5 sm:p-8 my-auto">

        <div class="text-center mb-6">
            <div class="w-12 h-12 bg-[#0037b0] text-white rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-lg shadow-[#0037b0]/25">
                <span class="material-symbols-outlined text-2xl">vpn_key</span>
            </div>
            <h1 class="text-xl font-bold text-[#0037b0]">Atur Password Baru</h1>
            <p class="text-xs text-[#434655] mt-1">Masukkan password baru minimal 8 karakter.</p>
        </div>

        @if($errors->any())
            <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium space-y-1">
                @foreach($errors->all() as $err)
                    <p>• {{ $err }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label class="block text-xs font-semibold text-[#0b1c30] mb-1.5 uppercase tracking-wide">Email</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#747686] text-xl">mail</span>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required autofocus
                           class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] focus:ring-2 focus:ring-[#0037b0]/20 text-xs font-medium text-[#0b1c30]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0b1c30] mb-1.5 uppercase tracking-wide">Password Baru</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#747686] text-xl">lock</span>
                    <input type="password" name="password" required placeholder="••••••••"
                           class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] focus:ring-2 focus:ring-[#0037b0]/20 text-xs font-medium text-[#0b1c30]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0b1c30] mb-1.5 uppercase tracking-wide">Konfirmasi Password Baru</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#747686] text-xl">lock</span>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                           class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] focus:ring-2 focus:ring-[#0037b0]/20 text-xs font-medium text-[#0b1c30]">
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-semibold text-xs rounded-xl shadow-lg shadow-[#0037b0]/25 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-lg">check_circle</span>
                <span>Simpan Password Baru</span>
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#0037b0] hover:underline">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Kembali ke Login</span>
            </a>
        </div>
    </div>

</body>
</html>
