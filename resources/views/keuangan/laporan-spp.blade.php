@extends('layouts.app')

@section('title', 'Laporan Realisasi Pembayaran E-SPP')

@section('content')
<div class="space-y-6">
    <!-- Header & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200 no-print">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Laporan Realisasi Penagihan E-SPP</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Rekapitulasi status pembayaran SPP santri per kelas, bulan, dan tahun ajaran.</p>
        </div>
        <div class="flex items-center space-x-2">
            <button onclick="window.print()" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs sm:text-sm transition flex items-center shadow-sm">
                <i class="fa-solid fa-print mr-2"></i> Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- Filter Bar (No Print) -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 no-print">
        <form method="GET" action="{{ route('keuangan.laporan.spp') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-3">
                <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Tagihan</label>
                <input type="number" name="tahun" value="{{ $tahun }}" min="2020" max="2035" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm font-semibold">
            </div>

            <div class="sm:col-span-3">
                <label class="block text-xs font-bold text-slate-700 mb-1">Bulan</label>
                <select name="bulan" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm font-semibold">
                    <option value="">Semua Bulan (Setahun)</option>
                    @foreach([1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April', 5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus', 9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'] as $num => $namaBulan)
                        <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>{{ $namaBulan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-3">
                <label class="block text-xs font-bold text-slate-700 mb-1">Filter Kelas</label>
                <select name="kelas_id" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm font-semibold">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-3">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2 px-4 rounded-xl text-xs sm:text-sm transition flex items-center justify-center">
                    <i class="fa-solid fa-filter mr-1.5"></i> Filter Laporan
                </button>
            </div>
        </form>
    </div>

    <!-- Printable Paper Sheet -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-10 space-y-6">
        
        <!-- Official Letterhead (KOP) -->
        <div class="border-b-2 border-slate-900 pb-4 text-center space-y-1">
            <div class="flex items-center justify-center space-x-3">
                <div class="w-12 h-12 rounded-xl bg-emerald-800 text-white flex items-center justify-center text-2xl font-black">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <div class="text-left">
                    <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight uppercase">{{ auth()->user()->pesantren->nama ?? 'PESANTREN TERPADU' }}</h2>
                    <p class="text-xs text-slate-500">Sistem Informasi Manajemen Pesantren Terpadu (SIMPES) - Bagian Keuangan</p>
                </div>
            </div>
            <h3 class="text-base font-black text-slate-900 uppercase tracking-widest pt-3">LAPORAN REALISASI PEMBAYARAN E-SPP</h3>
            <p class="text-xs text-slate-600 font-medium">Tahun: {{ $tahun }} {{ $bulan ? '• Bulan ' . DateTime::createFromFormat('!m', $bulan)->format('F') : '• Keseluruhan' }}</p>
        </div>

        <!-- Summary Totals Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Tagihan Terbit</span>
                <span class="text-lg font-black text-slate-900">Rp {{ number_format($totalNominal, 0, ',', '.') }}</span>
            </div>
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-center">
                <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block">Total Terbayar</span>
                <span class="text-lg font-black text-emerald-800">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</span>
            </div>
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-center">
                <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider block">Sisa Tunggakan</span>
                <span class="text-lg font-black text-rose-800">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</span>
            </div>
            <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-center">
                <span class="text-[11px] font-bold text-blue-700 uppercase tracking-wider block">Persentase Realisasi</span>
                <span class="text-lg font-black text-blue-800">{{ $persentase }}%</span>
            </div>
        </div>

        <!-- Detail Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-100 text-slate-800 uppercase text-[10px] font-bold border-y border-slate-300">
                    <tr>
                        <th class="py-2.5 px-3 w-10 text-center">No</th>
                        <th class="py-2.5 px-3">Kode Tagihan</th>
                        <th class="py-2.5 px-3">Santri / NIS</th>
                        <th class="py-2.5 px-3">Kelas</th>
                        <th class="py-2.5 px-3">Pos & Periode</th>
                        <th class="py-2.5 px-3 text-right">Nominal</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                        <th class="py-2.5 px-3">Metode / Tgl Bayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 font-medium">
                    @forelse($bills as $idx => $b)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 px-3 text-center text-slate-400 font-mono">{{ $idx + 1 }}</td>
                            <td class="py-2.5 px-3 font-mono text-slate-700 font-bold">{{ $b->kode_tagihan }}</td>
                            <td class="py-2.5 px-3">
                                <span class="font-bold text-slate-900 block">{{ $b->santri->nama ?? '-' }}</span>
                                <span class="text-[10px] font-mono text-slate-500">NIS: {{ $b->santri->nis ?? '-' }}</span>
                            </td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $b->santri->kelas->nama ?? '-' }}</td>
                            <td class="py-2.5 px-3">
                                <span class="font-semibold text-slate-800 block">{{ $b->tarif->nama_pos ?? 'SPP' }}</span>
                                <span class="text-[10px] text-slate-500">{{ $b->month_name }} {{ $b->periode_tahun }}</span>
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">
                                Rp {{ number_format($b->nominal_tagihan, 0, ',', '.') }}
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                @if($b->status === 'paid')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        LUNAS
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                        BELUM LUNAS
                                    </span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-slate-600 text-[11px]">
                                @if($b->status === 'paid')
                                    <div>{{ $b->payment_method ?? 'Cashless' }}</div>
                                    <div class="text-slate-400 text-[10px]">{{ $b->paid_at?->format('d/m/Y H:i') }}</div>
                                @else
                                    <span class="text-slate-400 italic">Jatuh Tempo: {{ $b->due_date?->format('d/m/Y') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">
                                Tidak ada data tagihan SPP untuk filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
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
