<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sinar Bahari POS') - Bakso Ikan Sinar Bahari</title>
    
    <!-- Google Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Google+Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            fontFamily: {
              sans: ['Inter', 'sans-serif'],
            },
            colors: {
              "primary": "#0037b0",
              "primary-container": "#1d4ed8",
              "on-primary": "#ffffff",
              "on-primary-container": "#cad3ff",
              "secondary": "#565e74",
              "surface": "#f8f9ff",
              "surface-container": "#e5eeff",
              "surface-container-low": "#eff4ff",
              "surface-container-lowest": "#ffffff",
              "on-surface": "#0b1c30",
              "on-surface-variant": "#434655",
              "outline": "#747686",
              "outline-variant": "#c4c5d7",
              "error": "#ba1a1a",
              "error-container": "#ffdad6",
            }
          }
        }
      }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f8f9ff] text-[#0b1c30] antialiased flex h-screen overflow-hidden">
    <!-- Mobile Sidebar Overlay with backdrop blur -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity duration-300" onclick="closeSidebar()"></div>

    <!-- Sidebar Navigation -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 sm:w-64 max-w-[85vw] bg-white border-r border-[#c4c5d7]/40 flex flex-col justify-between shadow-xl lg:shadow-sm transform -translate-x-full transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 lg:shrink-0">
        <div class="flex flex-col min-h-0">
            <!-- Logo Header -->
            <div class="h-16 flex items-center justify-between px-4 sm:px-6 border-b border-[#c4c5d7]/30 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-[#0037b0] flex items-center justify-center text-white shadow-md shadow-[#0037b0]/20 shrink-0">
                        <span class="material-symbols-outlined text-xl">storefront</span>
                    </div>
                    <div class="min-w-0">
                        <h1 class="font-bold text-base text-[#0037b0] leading-tight truncate">Sinar Bahari</h1>
                        <p class="text-[11px] text-[#747686] font-medium tracking-wide uppercase truncate">Point of Sale</p>
                    </div>
                </div>
                <button type="button" onclick="closeSidebar()" class="lg:hidden p-1.5 rounded-lg text-[#747686] hover:bg-[#eff4ff] hover:text-[#0037b0] transition-colors" aria-label="Tutup menu">
                    <span class="material-symbols-outlined text-xl">close</span>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="p-3 sm:p-4 space-y-1 overflow-y-auto max-h-[calc(100vh-140px)]">

                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-[#0037b0] text-white shadow-md shadow-[#0037b0]/20 font-semibold' : 'text-[#434655] hover:bg-[#eff4ff] hover:text-[#0037b0]' }}">
                    <span class="material-symbols-outlined text-xl">dashboard</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('pos.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('pos.*') ? 'bg-[#0037b0] text-white shadow-md shadow-[#0037b0]/20 font-semibold' : 'text-[#434655] hover:bg-[#eff4ff] hover:text-[#0037b0]' }}">
                    <span class="material-symbols-outlined text-xl">point_of_sale</span>
                    <span>Kasir / POS</span>
                </a>

                <a href="{{ route('transactions.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('transactions.*') ? 'bg-[#0037b0] text-white shadow-md shadow-[#0037b0]/20 font-semibold' : 'text-[#434655] hover:bg-[#eff4ff] hover:text-[#0037b0]' }}">
                    <span class="material-symbols-outlined text-xl">receipt_long</span>
                    <span>Riwayat Transaksi</span>
                </a>

                @if(auth()->user()->isAdmin())
                <div class="pt-3 pb-1 px-3 text-[10px] sm:text-[11px] font-bold text-[#747686] tracking-wider uppercase">Manajemen Produk</div>

                <a href="{{ route('categories.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('categories.*') ? 'bg-[#0037b0] text-white shadow-md shadow-[#0037b0]/20 font-semibold' : 'text-[#434655] hover:bg-[#eff4ff] hover:text-[#0037b0]' }}">
                    <span class="material-symbols-outlined text-xl">category</span>
                    <span>Kategori Produk</span>
                </a>

                <a href="{{ route('products.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('products.*') ? 'bg-[#0037b0] text-white shadow-md shadow-[#0037b0]/20 font-semibold' : 'text-[#434655] hover:bg-[#eff4ff] hover:text-[#0037b0]' }}">
                    <span class="material-symbols-outlined text-xl">inventory_2</span>
                    <span>Daftar Produk</span>
                </a>

                <a href="{{ route('stock.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('stock.*') ? 'bg-[#0037b0] text-white shadow-md shadow-[#0037b0]/20 font-semibold' : 'text-[#434655] hover:bg-[#eff4ff] hover:text-[#0037b0]' }}">
                    <span class="material-symbols-outlined text-xl">warehouse</span>
                    <span>Manajemen Stok</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[10px] sm:text-[11px] font-bold text-[#747686] tracking-wider uppercase">Pengaturan Sistem</div>

                <a href="{{ route('users.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('users.*') ? 'bg-[#0037b0] text-white shadow-md shadow-[#0037b0]/20 font-semibold' : 'text-[#434655] hover:bg-[#eff4ff] hover:text-[#0037b0]' }}">
                    <span class="material-symbols-outlined text-xl">group</span>
                    <span>Manajemen Pengguna</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[10px] sm:text-[11px] font-bold text-[#747686] tracking-wider uppercase">Keuangan & Laporan</div>

                <a href="{{ route('expenses.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('expenses.*') ? 'bg-[#0037b0] text-white shadow-md shadow-[#0037b0]/20 font-semibold' : 'text-[#434655] hover:bg-[#eff4ff] hover:text-[#0037b0]' }}">
                    <span class="material-symbols-outlined text-xl">account_balance_wallet</span>
                    <span>Pengeluaran</span>
                </a>

                <a href="{{ route('reports.sales') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('reports.sales') ? 'bg-[#0037b0] text-white shadow-md shadow-[#0037b0]/20 font-semibold' : 'text-[#434655] hover:bg-[#eff4ff] hover:text-[#0037b0]' }}">
                    <span class="material-symbols-outlined text-xl">bar_chart</span>
                    <span>Laporan Penjualan</span>
                </a>

                <a href="{{ route('reports.financial') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 {{ request()->routeIs('reports.financial') ? 'bg-[#0037b0] text-white shadow-md shadow-[#0037b0]/20 font-semibold' : 'text-[#434655] hover:bg-[#eff4ff] hover:text-[#0037b0]' }}">
                    <span class="material-symbols-outlined text-xl">analytics</span>
                    <span>Laporan Keuangan</span>
                </a>
                @endif
            </nav>
        </div>

        <!-- User Profile Footer -->
        <div class="p-3 sm:p-4 border-t border-[#c4c5d7]/30 bg-[#eff4ff]/40 shrink-0">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#cad3ff] text-[#0037b0] font-bold flex items-center justify-center text-xs sm:text-sm shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs sm:text-sm font-semibold text-[#0b1c30] truncate">{{ auth()->user()->name }}</p>
                        <span class="inline-block px-2 py-0.5 text-[9px] sm:text-[10px] font-bold uppercase rounded-full {{ auth()->user()->isAdmin() ? 'bg-[#0037b0] text-white' : 'bg-[#565e74] text-white' }}">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" title="Logout" class="p-2 rounded-lg text-[#747686] hover:text-[#ba1a1a] hover:bg-[#ffdad6]/50 transition-colors">
                        <span class="material-symbols-outlined text-xl">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden min-w-0">

        <!-- Top Navbar Header -->
        <header class="min-h-14 sm:min-h-16 bg-white border-b border-[#c4c5d7]/40 px-3 sm:px-6 lg:px-8 py-2.5 sm:py-3 flex items-center justify-between gap-3 shrink-0">

            <!-- Kiri: Hamburger + Judul -->
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <button
                    type="button"
                    onclick="openSidebar()"
                    class="lg:hidden shrink-0 w-9 h-9 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center text-[#434655] hover:bg-[#eff4ff] hover:text-[#0037b0] active:scale-95 transition"
                    aria-label="Buka menu"
                >
                    <span class="material-symbols-outlined text-2xl">menu</span>
                </button>

                <div class="min-w-0">
                    <h2 class="text-sm sm:text-base lg:text-lg font-bold text-[#0b1c30] truncate leading-tight">
                        @yield('header_title', 'Sinar Bahari POS')
                    </h2>

                    <p class="text-[10px] sm:text-xs text-[#747686] truncate leading-tight">
                        @yield('header_subtitle', 'Bakso Ikan Sinar Bahari Tasikmalaya')
                    </p>
                </div>
            </div>

            <!-- Kanan: Tanggal + Jam -->
            <div class="flex items-center gap-3 shrink-0">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-semibold text-[#0b1c30]">
                        {{ date('l, d F Y') }}
                    </p>

                    <p class="text-[11px] text-[#747686] font-mono" id="live-clock">
                        {{ date('H:i:s') }} WIB
                    </p>
                </div>
            </div>

        </header>

        <!-- Dynamic Content Body -->
        <main class="flex-1 min-w-0 overflow-y-auto p-3 sm:p-5 lg:p-8">
            <!-- Flash Message Alerts -->
            @if(session('success'))
                <div class="mb-4 sm:mb-6 p-3 sm:p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="material-symbols-outlined text-emerald-600 shrink-0">check_circle</span>
                        <span class="truncate">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 ml-2">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 sm:mb-6 p-3 sm:p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-medium flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="material-symbols-outlined text-rose-600 shrink-0">error</span>
                        <span class="truncate">{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 ml-2">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
            const clockEl = document.getElementById('live-clock');
            if (clockEl) clockEl.textContent = timeStr;
        }
        setInterval(updateClock, 1000);

        function openSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (!sidebar || !overlay) return;
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (!sidebar || !overlay) return;
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) closeSidebar();
        });
    </script>
    @stack('scripts')
</body>
</html>