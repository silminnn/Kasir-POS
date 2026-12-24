<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Sinar Bahari POS</title>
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
                <span class="material-symbols-outlined text-2xl">lock_reset</span>
            </div>
            <h1 class="text-xl font-bold text-[#0037b0]">Lupa Password?</h1>
            <p class="text-xs text-[#434655] mt-1 leading-relaxed">Masukkan email admin Anda. Kami akan kirim link reset password ke email tersebut.</p>
        </div>

        @if(session('status'))
            <div class="mb-5 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium flex items-start gap-2">
                <span class="material-symbols-outlined text-base shrink-0 mt-0.5">check_circle</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mb-5 p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px] leading-relaxed flex gap-2">
            <span class="material-symbols-outlined text-base shrink-0">info</span>
            <span><strong>Kasir?</strong> Jangan pakai halaman ini — hubungi Admin untuk reset langsung tanpa email.</span>
        </div>

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-[#0b1c30] mb-1.5 uppercase tracking-wide">Email Admin</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#747686] text-xl">mail</span>
                    <input type="email" id="email" name="email" value="{{ old('email', request('email')) }}" required autofocus
                           placeholder="admin@sinarbahari.com"
                           class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] focus:ring-2 focus:ring-[#0037b0]/20 text-xs font-medium text-[#0b1c30]">
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-semibold text-xs rounded-xl shadow-lg shadow-[#0037b0]/25 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-lg">send</span>
                <span>Kirim Link Reset Password</span>
            </button>
        </form>

        <div class="mt-5 p-3 rounded-xl bg-[#eff4ff] border border-[#cad3ff]/40 text-[11px] text-[#434655] leading-relaxed flex gap-2">
            <span class="material-symbols-outlined text-base text-[#0037b0] shrink-0">settings</span>
            <span><strong>Jika email tidak terkirim:</strong> Pastikan SMTP sudah disetting di file <code class="bg-white px-1 py-0.5 rounded border text-[10px]">.env</code> (MAIL_MAILER, MAIL_HOST, dll). Alternatif darurat: reset via artisan — lihat <code class="bg-white px-1 py-0.5 rounded border text-[10px]">DOKUMENTASI-APLIKASI.md</code>.</span>
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#0037b0] hover:underline">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Kembali ke Login</span>
            </a>
        </div>
    </div>

</body>
</html>
