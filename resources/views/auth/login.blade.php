<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk SIMPES - Sistem Informasi Manajemen Pesantren Terpadu</title>
    <!-- Favicon & App Icon (SIMPES Mosque Icon) -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/favicon.svg">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-4xl w-full grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
        <!-- Left Banner -->
        <div class="md:col-span-5 text-center md:text-left space-y-4">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-emerald-500 text-slate-950 text-3xl font-black shadow-lg shadow-emerald-500/20">
                <i class="fa-solid fa-mosque"></i>
            </div>
            <div>
                <h1 class="text-3xl font-black text-white tracking-tight">SIMPES</h1>
                <p class="text-emerald-400 font-semibold text-sm">Sistem Informasi Manajemen Pesantren Terpadu</p>
                <p class="text-xs text-slate-400 mt-1">PP Modern Al-Ikhlas (Multi-Tenant SaaS)</p>
            </div>
            <p class="text-slate-300 text-xs leading-relaxed">
                Platform digital tata kelola terintegrasi: Keuangan E-SPP, Dompet Cashless & POS Kantin, Monitoring Tahfidz Al-Qur'an, dan E-Perizinan Gerbang Keamanan.
            </p>

            <!-- 1-Click Role Switcher Section -->
            <div class="pt-4 border-t border-slate-800">
                <span class="text-xs font-bold text-amber-400 uppercase tracking-wider block mb-2.5">
                    <i class="fa-solid fa-bolt mr-1"></i> Demo Login Cepat (1-Klik):
                </span>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <a href="{{ route('demo.login', 'super_admin') }}" class="p-2.5 rounded-xl bg-slate-800 hover:bg-emerald-800/60 border border-slate-700 hover:border-emerald-500 transition text-left flex items-center space-x-2">
                        <i class="fa-solid fa-crown text-amber-400"></i>
                        <div>
                            <span class="font-bold block text-white text-[11px]">Super Admin</span>
                            <span class="text-[9px] text-slate-400">Pengasuh</span>
                        </div>
                    </a>
                    <a href="{{ route('demo.login', 'bendahara') }}" class="p-2.5 rounded-xl bg-slate-800 hover:bg-emerald-800/60 border border-slate-700 hover:border-emerald-500 transition text-left flex items-center space-x-2">
                        <i class="fa-solid fa-wallet text-blue-400"></i>
                        <div>
                            <span class="font-bold block text-white text-[11px]">Bendahara</span>
                            <span class="text-[9px] text-slate-400">E-SPP & Kas</span>
                        </div>
                    </a>
                    <a href="{{ route('demo.login', 'kasir') }}" class="p-2.5 rounded-xl bg-slate-800 hover:bg-emerald-800/60 border border-slate-700 hover:border-emerald-500 transition text-left flex items-center space-x-2">
                        <i class="fa-solid fa-cash-register text-emerald-400"></i>
                        <div>
                            <span class="font-bold block text-white text-[11px]">Kasir Kantin</span>
                            <span class="text-[9px] text-slate-400">POS & Scan</span>
                        </div>
                    </a>
                    <a href="{{ route('demo.login', 'musyrif') }}" class="p-2.5 rounded-xl bg-slate-800 hover:bg-emerald-800/60 border border-slate-700 hover:border-emerald-500 transition text-left flex items-center space-x-2">
                        <i class="fa-solid fa-book-quran text-teal-400"></i>
                        <div>
                            <span class="font-bold block text-white text-[11px]">Ustadz / Musyrif</span>
                            <span class="text-[9px] text-slate-400">Tahfidz & Izin</span>
                        </div>
                    </a>
                    <a href="{{ route('demo.login', 'satpam') }}" class="p-2.5 rounded-xl bg-slate-800 hover:bg-emerald-800/60 border border-slate-700 hover:border-emerald-500 transition text-left flex items-center space-x-2">
                        <i class="fa-solid fa-shield-halved text-rose-400"></i>
                        <div>
                            <span class="font-bold block text-white text-[11px]">Satpam Gerbang</span>
                            <span class="text-[9px] text-slate-400">Gate Pass</span>
                        </div>
                    </a>
                    <a href="{{ route('demo.login', 'wali_santri') }}" class="p-2.5 rounded-xl bg-slate-800 hover:bg-emerald-800/60 border border-slate-700 hover:border-emerald-500 transition text-left flex items-center space-x-2">
                        <i class="fa-solid fa-mobile-screen text-purple-400"></i>
                        <div>
                            <span class="font-bold block text-white text-[11px]">Wali Santri</span>
                            <span class="text-[9px] text-slate-400">Portal HP</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Right: Login Box -->
        <div class="md:col-span-7">
            <div class="bg-slate-800/90 backdrop-blur-md rounded-2xl p-6 sm:p-8 border border-slate-700 shadow-2xl">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-white">Masuk ke SIMPES</h2>
                    <p class="text-xs text-slate-400 mt-1">Masukkan email terdaftar atau nomor WhatsApp Anda.</p>
                </div>

                @if($errors->any())
                    <div class="mb-5 p-3 rounded-xl bg-rose-950/50 border border-rose-500/50 text-rose-200 text-xs flex items-center space-x-2">
                        <i class="fa-solid fa-triangle-exclamation text-rose-400"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-5 p-3 rounded-xl bg-emerald-950/50 border border-emerald-500/50 text-emerald-200 text-xs flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check text-emerald-400"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Email / No. WhatsApp</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input type="text" name="email" value="{{ old('email', 'admin@alikhlas.sch.id') }}" required placeholder="admin@alikhlas.sch.id / 081234567890" class="w-full bg-slate-900 border border-slate-600 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 rounded-xl py-2.5 pl-10 pr-4 text-white text-sm placeholder-slate-500 transition">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-semibold text-slate-300">Password</label>
                            <span class="text-[11px] text-slate-400">Default: <code class="text-emerald-400 font-mono">password</code></span>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" name="password" value="password" required class="w-full bg-slate-900 border border-slate-600 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 rounded-xl py-2.5 pl-10 pr-4 text-white text-sm placeholder-slate-500 transition">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center text-xs text-slate-300 cursor-pointer">
                            <input type="checkbox" name="remember" checked class="rounded border-slate-600 text-emerald-500 focus:ring-emerald-400">
                            <span class="ml-2">Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black py-3 rounded-xl transition shadow-lg shadow-emerald-600/30 text-sm flex items-center justify-center space-x-2">
                        <span>Masuk ke Akun</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <div class="mt-6 pt-4 border-t border-slate-700/60 text-center text-xs text-slate-400">
                    Sistem Berbasis Multi-Tenant &bull; Data Terisolasi Mandiri
                </div>
            </div>
        </div>
    </div>

</body>
</html>
