<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#065f46">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>@yield('title', 'Dashboard') - SIMPES Terpadu</title>

    <!-- Tailwind CSS CDN with High Contrast Colors -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Favicon & App Icon (SIMPES Mosque Icon) -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/favicon.svg">
    
    <!-- PWA Meta & Manifest -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#064e3b">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SIMPES">

    <style>
        [x-cloak] { display: none !important; }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 antialiased font-sans flex flex-col min-h-screen" x-data="{ sidebarOpen: false }">

    <!-- Top Navigation Bar -->
    <header class="bg-brand-900 text-white shadow-md sticky top-0 z-40 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Left: Logo & Pesantren Name -->
                <div class="flex items-center space-x-3">
                    <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded-lg hover:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-white">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <a href="{{ route('login') }}" class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-400 text-brand-950 font-black flex items-center justify-center text-xl shadow-inner">
                            <i class="fa-solid fa-mosque"></i>
                        </div>
                        <div>
                            <span class="text-lg font-black tracking-tight text-white block leading-none">SIMPES</span>
                            <span class="text-xs text-emerald-300 font-medium block leading-none mt-1">PP Modern Al-Ikhlas</span>
                        </div>
                    </a>
                </div>

                <!-- Right: Active Role Badge, Persona Quick Switcher, User Menu -->
                <div class="flex items-center space-x-3">
                    <!-- Quick Role Switcher Dropdown (Demo Helper) -->
                    <div class="relative" x-data="{ openSwitcher: false }">
                        <button @click="openSwitcher = !openSwitcher" class="text-xs font-bold bg-brand-800 hover:bg-brand-700 border border-emerald-500/40 text-emerald-200 px-3 py-1.5 rounded-full flex items-center space-x-2 transition">
                            <i class="fa-solid fa-user-tag text-emerald-400"></i>
                            <span class="hidden sm:inline">Role:</span>
                            <span class="text-white uppercase font-extrabold">{{ str_replace('_', ' ', auth()->user()->role ?? 'Guest') }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px]"></i>
                        </button>
                        <div x-show="openSwitcher" @click.away="openSwitcher = false" x-cloak class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl py-2 z-50 text-slate-800 border border-slate-200">
                            <div class="px-3 py-1.5 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">Ganti Persona (1-Klik)</div>
                            <a href="{{ route('demo.login', 'super_admin') }}" class="flex items-center px-4 py-2 text-xs hover:bg-emerald-50 text-slate-700 hover:text-emerald-900 font-medium">
                                <i class="fa-solid fa-crown text-amber-500 w-5"></i> 1. Super Admin (Pengasuh)
                            </a>
                            <a href="{{ route('demo.login', 'bendahara') }}" class="flex items-center px-4 py-2 text-xs hover:bg-emerald-50 text-slate-700 hover:text-emerald-900 font-medium">
                                <i class="fa-solid fa-wallet text-blue-500 w-5"></i> 2. Bendahara Keuangan
                            </a>
                            <a href="{{ route('demo.login', 'kasir') }}" class="flex items-center px-4 py-2 text-xs hover:bg-emerald-50 text-slate-700 hover:text-emerald-900 font-medium">
                                <i class="fa-solid fa-cash-register text-emerald-600 w-5"></i> 3. Kasir Kantin (POS)
                            </a>
                            <a href="{{ route('demo.login', 'musyrif') }}" class="flex items-center px-4 py-2 text-xs hover:bg-emerald-50 text-slate-700 hover:text-emerald-900 font-medium">
                                <i class="fa-solid fa-book-quran text-teal-600 w-5"></i> 4. Ustadz / Musyrif
                            </a>
                            <a href="{{ route('demo.login', 'satpam') }}" class="flex items-center px-4 py-2 text-xs hover:bg-emerald-50 text-slate-700 hover:text-emerald-900 font-medium">
                                <i class="fa-solid fa-shield-halved text-rose-600 w-5"></i> 5. Satpam Pos Gerbang
                            </a>
                            <a href="{{ route('demo.login', 'wali_santri') }}" class="flex items-center px-4 py-2 text-xs hover:bg-emerald-50 text-slate-700 hover:text-emerald-900 font-medium">
                                <i class="fa-solid fa-mobile-screen text-purple-600 w-5"></i> 6. Portal Wali Santri
                            </a>
                        </div>
                    </div>

                    <!-- User Details & Logout -->
                    <div class="flex items-center space-x-2 pl-2 border-l border-emerald-800">
                        <span class="text-xs font-medium text-emerald-100 hidden md:block max-w-[140px] truncate">{{ auth()->user()->name ?? 'User' }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" title="Keluar Akun" class="text-emerald-300 hover:text-white p-2 hover:bg-brand-800 rounded-lg transition">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="flex-1 flex overflow-hidden">
        <!-- Sidebar Navigation (Desktop & Mobile Drawer) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed md:static inset-y-0 left-0 z-30 w-64 bg-slate-900 text-slate-200 transform md:translate-x-0 transition-transform duration-200 ease-in-out flex flex-col no-print shadow-xl">
            <!-- Sidebar Header for Mobile -->
            <div class="p-4 flex items-center justify-between border-b border-slate-800 md:hidden">
                <span class="font-bold text-white text-sm">MENU UTAMA</span>
                <button @click="sidebarOpen = false" class="text-slate-400 hover:text-white">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-3 py-4 space-y-1.5 overflow-y-auto text-sm">
                <!-- Group 1: Super Admin & Core -->
                @if(auth()->user()->role === 'super_admin')
                    <div class="px-3 pt-2 pb-1 text-[11px] font-bold tracking-wider text-slate-400 uppercase">Super Admin</div>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-gauge w-6 text-emerald-400"></i> Dashboard Utama
                    </a>
                    <a href="{{ route('admin.santri.index') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.santri.*') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-users-rectangle w-6 text-emerald-400"></i> Master Data Santri
                    </a>
                @endif

                <!-- Group 2: Keuangan & E-SPP -->
                @if(in_array(auth()->user()->role, ['super_admin', 'bendahara']))
                    <div class="px-3 pt-3 pb-1 text-[11px] font-bold tracking-wider text-slate-400 uppercase">Keuangan & Dompet</div>
                    <a href="{{ route('keuangan.dashboard') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('keuangan.dashboard') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-chart-line w-6 text-blue-400"></i> Ringkasan Kas
                    </a>
                    <a href="{{ route('keuangan.spp.index') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('keuangan.spp.*') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-file-invoice-dollar w-6 text-blue-400"></i> E-SPP & Tagihan
                    </a>
                    <a href="{{ route('keuangan.wallet.index') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('keuangan.wallet.*') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-wallet w-6 text-blue-400"></i> Dompet & Top-Up
                    </a>
                    <a href="{{ route('keuangan.laporan.kas') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('keuangan.laporan.kas') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-print w-6 text-blue-400"></i> Cetak Rekap Kas
                    </a>
                    <a href="{{ route('keuangan.laporan.spp') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('keuangan.laporan.spp') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-file-invoice w-6 text-blue-400"></i> Cetak Rekap E-SPP
                    </a>
                @endif

                <!-- Group 3: Kantin POS -->
                @if(in_array(auth()->user()->role, ['super_admin', 'kasir']))
                    <div class="px-3 pt-3 pb-1 text-[11px] font-bold tracking-wider text-slate-400 uppercase">Kantin & Koperasi</div>
                    <a href="{{ route('pos.index') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('pos.*') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-cash-register w-6 text-emerald-400"></i> Kasir POS (Sentuh)
                    </a>
                @endif

                <!-- Group 4: Musyrif & Tahfidz -->
                @if(in_array(auth()->user()->role, ['super_admin', 'musyrif']))
                    <div class="px-3 pt-3 pb-1 text-[11px] font-bold tracking-wider text-slate-400 uppercase">Pendidikan & Asrama</div>
                    <a href="{{ route('musyrif.sholat') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('musyrif.sholat') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-mosque w-6 text-teal-400"></i> Absensi Sholat Jama'ah
                    </a>
                    <a href="{{ route('musyrif.tahfidz') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('musyrif.tahfidz') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-book-quran w-6 text-teal-400"></i> Setoran Tahfidz
                    </a>
                    <a href="{{ route('musyrif.kedisiplinan') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('musyrif.kedisiplinan') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-scale-balanced w-6 text-teal-400"></i> Buku Saku Disiplin
                    </a>
                    <a href="{{ route('musyrif.perizinan') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('musyrif.perizinan') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-signature w-6 text-teal-400"></i> Approval Perizinan
                    </a>
                @endif

                <!-- Group 5: Pos Gerbang Satpam -->
                @if(in_array(auth()->user()->role, ['super_admin', 'satpam']))
                    <div class="px-3 pt-3 pb-1 text-[11px] font-bold tracking-wider text-slate-400 uppercase">Keamanan Gerbang</div>
                    <a href="{{ route('satpam.gate') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('satpam.gate') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-shield-halved w-6 text-rose-400"></i> Scanner Pos Gerbang
                    </a>
                @endif

                <!-- Group 6: Portal Wali Santri -->
                @if(in_array(auth()->user()->role, ['super_admin', 'wali_santri']))
                    <div class="px-3 pt-3 pb-1 text-[11px] font-bold tracking-wider text-slate-400 uppercase">Orang Tua Santri</div>
                    <a href="{{ route('portal.index') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('portal.*') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-mobile-screen w-6 text-purple-400"></i> Portal Wali Santri
                    </a>
                @endif

                <!-- Bantuan & Panduan -->
                <div class="px-3 pt-3 pb-1 text-[11px] font-bold tracking-wider text-slate-400 uppercase">Bantuan & SOP</div>
                <a href="{{ route('panduan') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('panduan') ? 'bg-amber-600 text-white font-bold' : 'text-amber-300 hover:bg-slate-800' }}">
                    <i class="fa-solid fa-book-open w-6 text-amber-400"></i> Buku Panduan SOP
                </a>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-3 border-t border-slate-800 text-xs text-slate-400 flex items-center justify-between">
                <span>SIMPES v1.0 MVP</span>
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse" title="System Online"></span>
            </div>
        </aside>

        <!-- Main Content View -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 bg-slate-100">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 flex items-start space-x-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg mt-0.5"></i>
                    <div class="flex-1 text-sm font-semibold">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-5 p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 flex items-start space-x-3 shadow-sm">
                    <i class="fa-solid fa-triangle-exclamation text-amber-600 text-lg mt-0.5"></i>
                    <div class="flex-1 text-sm font-semibold">{{ session('warning') }}</div>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-300 text-rose-900 flex items-start space-x-3 shadow-sm">
                    <i class="fa-solid fa-circle-xmark text-rose-600 text-lg mt-0.5"></i>
                    <div class="flex-1 text-sm font-semibold">
                        {{ session('error') ?? $errors->first() }}
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
