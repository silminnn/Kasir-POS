<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sinar Bahari POS</title>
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
            colors: {
              "primary": "#0037b0",
              "surface": "#f8f9ff",
              "on-surface": "#0b1c30",
              "on-surface-variant": "#434655",
            }
          }
        }
      }
    </script>
</head>
<body class="bg-[#f8f9ff] text-[#0b1c30] antialiased flex items-center justify-center min-h-screen p-3 sm:p-6">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl shadow-[#0037b0]/5 border border-[#c4c5d7]/30 p-5 sm:p-8 my-auto">
        <!-- Brand Header -->
        <div class="text-center mb-6 sm:mb-8">
            <div class="w-12 h-12 sm:w-14 sm:h-14 bg-[#0037b0] text-white rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-4 shadow-lg shadow-[#0037b0]/25">
                <span class="material-symbols-outlined text-2xl sm:text-3xl">storefront</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0037b0]">Sinar Bahari POS</h1>
            <p class="text-xs text-[#434655] mt-1 font-medium">Bakso Ikan Sinar Bahari Tasikmalaya</p>
        </div>

        @if(session('status'))
            <div class="mb-5 sm:mb-6 p-3 sm:p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium flex items-start gap-2">
                <span class="material-symbols-outlined text-base shrink-0 mt-0.5">check_circle</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 sm:mb-6 p-3 sm:p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4 sm:space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-[#0b1c30] mb-1.5 uppercase tracking-wide">Email</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#747686] text-xl">mail</span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="admin@sinarbahari.com"
                           class="w-full pl-11 pr-4 py-2.5 sm:py-3 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] focus:ring-2 focus:ring-[#0037b0]/20 text-xs sm:text-sm font-medium text-[#0b1c30]">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#0b1c30] mb-1.5 uppercase tracking-wide">Password</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#747686] text-xl">lock</span>
                    <input type="password" id="password" name="password" required
                           placeholder="••••••••"
                           class="w-full pl-11 pr-4 py-2.5 sm:py-3 rounded-xl border border-[#c4c5d7] focus:border-[#0037b0] focus:ring-2 focus:ring-[#0037b0]/20 text-xs sm:text-sm font-medium text-[#0b1c30]">
                </div>
            </div>

            <div class="flex items-center justify-between text-xs gap-3">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-[#c4c5d7] text-[#0037b0] focus:ring-[#0037b0]">
                    <span class="text-[#434655]">Ingat saya</span>
                </label>
                <a href="{{ route('password.request') }}" class="font-semibold text-[#0037b0] hover:underline shrink-0">Lupa password?</a>
            </div>

            <button type="submit" 
                    class="w-full py-3 sm:py-3.5 bg-[#0037b0] hover:bg-[#1d4ed8] text-white font-semibold text-xs sm:text-sm rounded-xl shadow-lg shadow-[#0037b0]/25 transition-all duration-150 flex items-center justify-center gap-2 active:scale-98">
                <span>Masuk Sistem</span>
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </button>
        </form>

        <div class="mt-5 p-3 rounded-xl bg-[#eff4ff] border border-[#cad3ff]/40 text-[11px] text-[#434655] leading-relaxed flex gap-2">
            <span class="material-symbols-outlined text-base text-[#0037b0] shrink-0">info</span>
            <span><strong>Kasir lupa password?</strong> Hubungi Admin — Admin dapat mereset password kasir dari menu <strong>Manajemen Pengguna</strong>. Admin lupa password? Klik <strong>Lupa password?</strong> di atas (butuh email toko aktif & setting SMTP).</span>
        </div>

        <div class="mt-5 pt-5 border-t border-[#c4c5d7]/20 text-center">
            <p class="text-xs text-[#747686]">Akun Demo:</p>
            <div class="mt-2 text-[11px] text-[#434655] font-mono bg-[#eff4ff] p-2.5 rounded-lg border border-[#c4c5d7]/30 text-left sm:text-center space-y-0.5">
                <p><strong>Admin:</strong> admin@sinarbahari.com | password</p>
                <p><strong>Kasir:</strong> kasir@sinarbahari.com | password</p>
            </div>
        </div>
    </div>

</body>
</html>
