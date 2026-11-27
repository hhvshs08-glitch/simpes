@extends('layouts.app')

@section('title', 'Laporan Rekapitulasi Kas & Mutasi Dompet')

@section('content')
<div class="space-y-6">
    <!-- Header & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200 no-print">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Laporan Rekapitulasi Kas & Dompet</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Buku kas arus dana masuk (top-up) dan keluar (belanja kantin) cashless santri.</p>
        </div>
        <div class="flex items-center space-x-2">
            <button onclick="window.print()" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs sm:text-sm transition flex items-center shadow-sm">
                <i class="fa-solid fa-print mr-2"></i> Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- Filter Bar (No Print) -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 no-print">
        <form method="GET" action="{{ route('keuangan.laporan.kas') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-4">
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm font-semibold">
            </div>

            <div class="sm:col-span-4">
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Sampai</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm font-semibold">
            </div>

            <div class="sm:col-span-4 flex space-x-2">
                <button type="submit" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2 px-4 rounded-xl text-xs sm:text-sm transition flex items-center justify-center">
                    <i class="fa-solid fa-filter mr-1.5"></i> Filter Laporan
                </button>
            </div>
        </form>
    </div>

    <!-- Report Printable Paper Sheet -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-10 space-y-6">
        
        <!-- Official Letterhead (KOP) -->
        <div class="border-b-2 border-slate-900 pb-4 text-center space-y-1">
            <div class="flex items-center justify-center space-x-3">
                <div class="w-12 h-12 rounded-xl bg-emerald-800 text-white flex items-center justify-center text-2xl font-black">
                    <i class="fa-solid fa-mosque"></i>
                </div>
                <div class="text-left">
                    <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight uppercase">{{ auth()->user()->pesantren->nama ?? 'PESANTREN TERPADU' }}</h2>
                    <p class="text-xs text-slate-500">Sistem Informasi Manajemen Pesantren Terpadu (SIMPES) - Bagian Keuangan</p>
                </div>
            </div>
            <h3 class="text-base font-black text-slate-900 uppercase tracking-widest pt-3">LAPORAN BUKU KAS & MUTASI DOMPET SANTRI</h3>
            <p class="text-xs text-slate-600 font-medium">Periode: {{ \Carbon\Carbon::parse($startDate)->isoFormat('D MMMM Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->isoFormat('D MMMM Y') }}</p>
        </div>

        <!-- Summary Totals Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Penerimaan (Top-Up)</span>
                <span class="text-xl font-black text-emerald-700">Rp {{ number_format($totalKredit, 0, ',', '.') }}</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Pengeluaran (Belanja Kantin)</span>
                <span class="text-xl font-black text-rose-700">Rp {{ number_format($totalDebit, 0, ',', '.') }}</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Sisa Saldo Tersimpan di Dompet</span>
                <span class="text-xl font-black text-slate-900">Rp {{ number_format($totalSaldoTersimpan, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Detail Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-100 text-slate-800 uppercase text-[10px] font-bold border-y border-slate-300">
                    <tr>
                        <th class="py-2.5 px-3 w-10 text-center">No</th>
                        <th class="py-2.5 px-3">Tanggal / Jam</th>
                        <th class="py-2.5 px-3">No. Ref</th>
                        <th class="py-2.5 px-3">Nama Santri</th>
                        <th class="py-2.5 px-3">Keterangan</th>
                        <th class="py-2.5 px-3 text-right">Debit (Belanja)</th>
                        <th class="py-2.5 px-3 text-right">Kredit (Top-Up)</th>
                        <th class="py-2.5 px-3 text-right">Saldo Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 font-medium">
                    @forelse($transactions as $idx => $t)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 px-3 text-center text-slate-400 font-mono">{{ $idx + 1 }}</td>
                            <td class="py-2.5 px-3 font-mono text-slate-600">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-2.5 px-3 font-mono text-[10px] text-slate-500">{{ $t->reference_no }}</td>
                            <td class="py-2.5 px-3 font-bold text-slate-900">{{ $t->santri->nama ?? '-' }}</td>
                            <td class="py-2.5 px-3 text-slate-700">{{ $t->description }}</td>
                            <td class="py-2.5 px-3 text-right font-mono text-rose-700">
                                {{ $t->type === 'debit' ? 'Rp ' . number_format($t->amount, 0, ',', '.') : '-' }}
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono text-emerald-700">
                                {{ $t->type === 'credit' ? 'Rp ' . number_format($t->amount, 0, ',', '.') : '-' }}
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">
                                Rp {{ number_format($t->balance_after, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">
                                Tidak ada data mutasi kas untuk rentang tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-50 border-t-2 border-slate-300 font-bold text-xs">
                    <tr>
                        <td colspan="5" class="py-2.5 px-3 text-right uppercase">Total Rekapitulasi:</td>
                        <td class="py-2.5 px-3 text-right font-mono text-rose-700">Rp {{ number_format($totalDebit, 0, ',', '.') }}</td>
                        <td class="py-2.5 px-3 text-right font-mono text-emerald-700">Rp {{ number_format($totalKredit, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Signature Block -->
        <div class="pt-8 grid grid-cols-2 text-center text-xs text-slate-700">
            <div>
                <p class="font-medium text-slate-500">Mengetahui,</p>
                <p class="font-bold text-slate-900 mt-0.5">Pimpinan Pesantren</p>
                <div class="h-16"></div>
                <p class="font-black text-slate-900 underline">( K.H. Abdullah Sholeh )</p>
            </div>
            <div>
                <p class="font-medium text-slate-500">Dicetak pada {{ date('d F Y') }}</p>
                <p class="font-bold text-slate-900 mt-0.5">Bendahara Pesantren</p>
                <div class="h-16"></div>
                <p class="font-black text-slate-900 underline">( {{ auth()->user()->name }} )</p>
            </div>
        </div>

    </div>
</div>
@endsection
