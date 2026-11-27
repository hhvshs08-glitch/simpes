@extends('layouts.app')

@section('title', 'Dashboard Super Admin')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Dashboard Eksekutif Pengasuhan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Pemantauan sentral seluruh aktivitas santri, keuangan, tahfidz, dan gerbang keamanan.</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                Tenant: PP Al-Ikhlas
            </span>
        </div>
    </div>

    <!-- Stat Metric Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
        <!-- Santri Aktif -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase">Santri Aktif</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div class="mt-2 text-2xl font-black text-slate-900">{{ $santriCount }}</div>
            <span class="text-[11px] text-emerald-600 font-semibold flex items-center mt-1">
                <i class="fa-solid fa-check-circle mr-1"></i> Data Terdaftar
            </span>
        </div>

        <!-- Total Saldo Dompet -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase">Kas Dompet Santri</span>
                <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div class="mt-2 text-xl sm:text-2xl font-black text-slate-900 truncate">Rp {{ number_format($totalBalance, 0, ',', '.') }}</div>
            <span class="text-[11px] text-blue-600 font-semibold flex items-center mt-1">
                <i class="fa-solid fa-shield-halved mr-1"></i> Ledger Terverifikasi
            </span>
        </div>

        <!-- Tunggakan SPP -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase">Tagihan SPP Aktif</span>
                <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
            </div>
            <div class="mt-2 text-2xl font-black text-slate-900">{{ $sppUnpaidCount }} <span class="text-xs font-normal text-slate-500">Santri</span></div>
            <span class="text-[11px] text-amber-600 font-semibold flex items-center mt-1">
                <i class="fa-solid fa-bell mr-1"></i> Perlu Tindak Lanjut
            </span>
        </div>

        <!-- Setoran Tahfidz Hari Ini -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase">Tahfidz Hari Ini</span>
                <div class="w-8 h-8 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-book-quran"></i>
                </div>
            </div>
            <div class="mt-2 text-2xl font-black text-slate-900">{{ $tahfidzTodayCount }} <span class="text-xs font-normal text-slate-500">Setoran</span></div>
            <span class="text-[11px] text-teal-600 font-semibold flex items-center mt-1">
                <i class="fa-solid fa-arrow-trend-up mr-1"></i> Ziyadah & Murojaah
            </span>
        </div>

        <!-- Santri di Luar Gerbang -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-200 col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase">Santri di Luar</span>
                <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-person-walking-arrow-right"></i>
                </div>
            </div>
            <div class="mt-2 text-2xl font-black text-slate-900">{{ $santriKeluarCount }} <span class="text-xs font-normal text-slate-500">Izin</span></div>
            <span class="text-[11px] text-rose-600 font-semibold flex items-center mt-1">
                <i class="fa-solid fa-location-dot mr-1"></i> Pos Gerbang Aktif
            </span>
        </div>
    </div>

    <!-- 2 Column Section: Activity & Audits -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Transaksi Dompet & POS Terbaru -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-receipt text-emerald-600 mr-2"></i> Mutasi Dompet Terkini
                </h2>
                <a href="{{ route('keuangan.wallet.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900">Lihat Semua &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse($recentTransactions as $trx)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-slate-100 transition border border-slate-100">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-sm font-bold {{ $trx->type === 'credit' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                <i class="fa-solid {{ $trx->type === 'credit' ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
                            </div>
                            <div>
                                <span class="font-bold text-sm text-slate-900 block">{{ $trx->santri->nama ?? 'Santri' }}</span>
                                <span class="text-xs text-slate-500">{{ $trx->description }} &bull; {{ $trx->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-extrabold text-sm block {{ $trx->type === 'credit' ? 'text-emerald-700' : 'text-slate-900' }}">
                                {{ $trx->type === 'credit' ? '+' : '-' }}Rp {{ number_format($trx->amount, 0, ',', '.') }}
                            </span>
                            <span class="text-[10px] font-semibold text-slate-400 uppercase">{{ $trx->payment_method }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada transaksi dompet.</p>
                @endforelse
            </div>
        </div>

        <!-- Setoran Tahfidz Terbaru -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-book-quran text-teal-600 mr-2"></i> Setoran Tahfidz Terkini
                </h2>
                <a href="{{ route('musyrif.tahfidz') }}" class="text-xs font-bold text-teal-700 hover:text-teal-900">Input Setoran &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse($recentTahfidz as $rec)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-slate-100 transition border border-slate-100">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center font-black text-sm">
                                J{{ $rec->juz }}
                            </div>
                            <div>
                                <span class="font-bold text-sm text-slate-900 block">{{ $rec->santri->nama ?? 'Santri' }}</span>
                                <span class="text-xs text-slate-600 font-medium">
                                    {{ $rec->surah_mulai }} ({{ $rec->ayat_mulai }}) - {{ $rec->surah_selesai }} ({{ $rec->ayat_selesai }})
                                </span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $rec->predikat_badge }}">
                                {{ strtoupper($rec->predikat) }}
                            </span>
                            <span class="text-[10px] text-slate-400 block mt-0.5">{{ $rec->tanggal->format('d/m/Y') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada setoran tahfidz.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Security & Audit Trail Section -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
        <h2 class="text-base font-bold text-slate-900 mb-3 flex items-center">
            <i class="fa-solid fa-shield-halved text-brand-700 mr-2"></i> Audit Trail & Catatan Keamanan Sistem
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-2.5 px-3">Waktu</th>
                        <th class="py-2.5 px-3">Pengguna</th>
                        <th class="py-2.5 px-3">Aksi (Action)</th>
                        <th class="py-2.5 px-3">IP Address</th>
                        <th class="py-2.5 px-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentAudits as $log)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $log->user->name ?? 'System' }}</td>
                            <td class="py-2.5 px-3 font-mono text-emerald-800">{{ $log->action }}</td>
                            <td class="py-2.5 px-3 text-slate-500 font-mono">{{ $log->ip_address }}</td>
                            <td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[10px]">VERIFIED</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-3 text-center text-slate-400">Belum ada log audit.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
