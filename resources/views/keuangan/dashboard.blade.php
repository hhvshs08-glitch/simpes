@extends('layouts.app')

@section('title', 'Dashboard Keuangan & Bendahara')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Sentral Kas Keuangan & E-SPP</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Audit saldo dompet digital santri, rekonsiliasi SPP, dan penerimaan transaksi kantin.</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ route('keuangan.wallet.index') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs sm:text-sm transition flex items-center space-x-2">
                <i class="fa-solid fa-plus-circle"></i>
                <span>Top-Up Saldo Santri</span>
            </a>
            <a href="{{ route('keuangan.spp.index') }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs sm:text-sm transition flex items-center space-x-2">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <span>Tagihan SPP</span>
            </a>
        </div>
    </div>

    <!-- Financial Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Saldo Dompet Santri -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase">Kas Dompet Digital</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div class="mt-2 text-2xl font-black text-slate-900">Rp {{ number_format($totalWalletBalance, 0, ',', '.') }}</div>
            <span class="text-[11px] text-emerald-600 font-semibold flex items-center mt-1">
                <i class="fa-solid fa-shield-halved mr-1"></i> Dana Titipan Santri Aktif
            </span>
        </div>

        <!-- SPP Terbayar Bulan Ini -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase">SPP Masuk (Bulan Ini)</span>
                <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
            <div class="mt-2 text-2xl font-black text-slate-900">Rp {{ number_format($totalSppPaidThisMonth, 0, ',', '.') }}</div>
            <span class="text-[11px] text-blue-600 font-semibold flex items-center mt-1">
                <i class="fa-solid fa-calendar-check mr-1"></i> Penerimaan Lunas
            </span>
        </div>

        <!-- Piutang / Tunggakan SPP -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase">Tunggakan SPP Belum Bayar</span>
                <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <div class="mt-2 text-2xl font-black text-slate-900">Rp {{ number_format($totalSppUnpaid, 0, ',', '.') }}</div>
            <span class="text-[11px] text-amber-600 font-semibold flex items-center mt-1">
                <i class="fa-solid fa-paper-plane mr-1"></i> Kirim Notifikasi WA
            </span>
        </div>

        <!-- Perputaran Kantin Hari Ini -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase">Omzet Kantin Hari Ini</span>
                <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-store"></i>
                </div>
            </div>
            <div class="mt-2 text-2xl font-black text-slate-900">Rp {{ number_format($canteenTurnoverToday, 0, ',', '.') }}</div>
            <span class="text-[11px] text-purple-600 font-semibold flex items-center mt-1">
                <i class="fa-solid fa-cash-register mr-1"></i> Transaksi POS Cashless
            </span>
        </div>
    </div>

    <!-- 2 Column Section: Latest Mutations & Pending Bills -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Mutasi Kas Ledger Dompet -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-receipt text-emerald-600 mr-2"></i> Mutasi Kas Ledger Terkini
                </h2>
                <a href="{{ route('keuangan.wallet.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900">Audit Ledger &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse($latestTransactions as $trx)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-xs {{ $trx->type === 'credit' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                <i class="fa-solid {{ $trx->type === 'credit' ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
                            </div>
                            <div>
                                <span class="font-bold text-xs sm:text-sm text-slate-900 block">{{ $trx->santri->nama ?? 'Santri' }}</span>
                                <span class="text-[11px] text-slate-500 font-mono">{{ $trx->reference_no }} &bull; {{ $trx->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-extrabold text-sm block {{ $trx->type === 'credit' ? 'text-emerald-700' : 'text-slate-900' }}">
                                {{ $trx->type === 'credit' ? '+' : '-' }}Rp {{ number_format($trx->amount, 0, ',', '.') }}
                            </span>
                            <span class="text-[10px] text-slate-400 uppercase font-semibold">{{ $trx->category }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada mutasi keuangan.</p>
                @endforelse
            </div>
        </div>

        <!-- Tagihan SPP Belum Lunas -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-clock text-amber-600 mr-2"></i> Tagihan SPP Perlu Diingatkan
                </h2>
                <a href="{{ route('keuangan.spp.index') }}" class="text-xs font-bold text-amber-700 hover:text-amber-900">Kelola Tagihan &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse($unpaidBills as $bill)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-amber-50/50 border border-amber-200/60">
                        <div>
                            <span class="font-bold text-xs sm:text-sm text-slate-900 block">{{ $bill->santri->nama ?? 'Santri' }}</span>
                            <span class="text-[11px] text-slate-500">
                                Periode: {{ $bill->month_name }} {{ $bill->periode_tahun }} &bull; Jatuh Tempo: {{ $bill->due_date->format('d/m/Y') }}
                            </span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="font-extrabold text-xs sm:text-sm text-amber-900">Rp {{ number_format($bill->nominal_tagihan, 0, ',', '.') }}</span>
                            <form method="POST" action="{{ route('keuangan.spp.reminder', $bill->id) }}">
                                @csrf
                                <button type="submit" title="Kirim WA Pengingat" class="p-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs transition">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Seluruh tagihan SPP telah lunas.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
