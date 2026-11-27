@extends('layouts.app')

@section('title', 'Master Data Santri')

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Master Data Santri</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Kelola identitas, kelas, asrama, kartu RFID, dan batas limit transaksi harian santri.</p>
        </div>
            <a href="{{ route('admin.santri.import') }}" class="px-3.5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs sm:text-sm transition shadow-sm flex items-center space-x-2">
                <i class="fa-solid fa-file-csv text-emerald-400"></i>
                <span>Import Massal</span>
            </a>
            <a href="{{ route('admin.santri.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs sm:text-sm transition shadow-sm flex items-center space-x-2">
                <i class="fa-solid fa-user-plus"></i>
                <span>Tambah Santri</span>
            </a>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('admin.santri.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-6 relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <i class="fa-solid fa-search"></i>
                </span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berdasarkan NIS, Nama Santri, atau ID Kartu RFID..." class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 focus:bg-white rounded-xl py-2 pl-10 pr-4 text-xs sm:text-sm text-slate-800 transition">
            </div>
            <div class="sm:col-span-4">
                <select name="kelas_id" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 focus:bg-white rounded-xl py-2 px-3 text-xs sm:text-sm text-slate-800 transition">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex space-x-2">
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 px-4 rounded-xl text-xs sm:text-sm transition">
                    Filter
                </button>
                @if(request()->anyFilled(['q', 'kelas_id']))
                    <a href="{{ route('admin.santri.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold py-2 px-3 rounded-xl text-xs flex items-center justify-center">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Santri Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-[11px] border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Santri</th>
                        <th class="py-3 px-4">Kelas & Asrama</th>
                        <th class="py-3 px-4">Kartu RFID / QR</th>
                        <th class="py-3 px-4">Saldo Dompet</th>
                        <th class="py-3 px-4">Limit Harian</th>
                        <th class="py-3 px-4">Wali Santri</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($santris as $santri)
                        <tr class="hover:bg-slate-50 transition">
                            <!-- Santri Info -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-xl bg-brand-100 text-brand-800 font-bold flex items-center justify-center text-sm shadow-sm flex-shrink-0">
                                        {{ substr($santri->nama, 0, 2) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-slate-900 block leading-tight">{{ $santri->nama }}</span>
                                        <span class="text-xs text-slate-500 font-mono">NIS: {{ $santri->nis }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Kelas & Asrama -->
                            <td class="py-3.5 px-4">
                                <span class="font-medium text-slate-800 block text-xs">{{ $santri->kelas->nama ?? '-' }}</span>
                                <span class="text-[11px] text-slate-500 block">{{ $santri->kamar->nama ?? '-' }}</span>
                            </td>

                            <!-- Kartu RFID & Token -->
                            <td class="py-3.5 px-4 font-mono text-xs">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200 block w-max font-bold">
                                    <i class="fa-solid fa-id-badge text-emerald-600 mr-1"></i>{{ $santri->rfid_card_id ?? 'Belum ada' }}
                                </span>
                            </td>

                            <!-- Saldo Dompet -->
                            <td class="py-3.5 px-4">
                                <span class="font-extrabold text-emerald-700 text-sm block">
                                    Rp {{ number_format($santri->wallet?->current_balance ?? 0, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-slate-400 font-medium">Ledger OK</span>
                            </td>

                            <!-- Limit Harian -->
                            <td class="py-3.5 px-4">
                                <span class="text-xs font-semibold text-slate-800">
                                    Rp {{ number_format($santri->daily_spending_limit, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-slate-400 block">/hari</span>
                            </td>

                            <!-- Wali -->
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-slate-800 block text-xs">{{ $santri->nama_wali }}</span>
                                <span class="text-[11px] text-emerald-700 font-medium flex items-center">
                                    <i class="fa-brands fa-whatsapp mr-1"></i> {{ $santri->no_wa_wali }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center space-x-1.5">
                                    <a href="{{ route('admin.santri.kartu', $santri->id) }}" target="_blank" class="inline-flex items-center space-x-1 px-2.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition shadow-sm" title="Cetak Kartu Santri">
                                        <i class="fa-solid fa-id-card"></i>
                                        <span>Kartu</span>
                                    </a>
                                    <a href="{{ route('admin.santri.rapor', $santri->id) }}" target="_blank" class="inline-flex items-center space-x-1 px-2.5 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-600 text-white font-bold text-xs transition shadow-sm" title="Cetak Rapor Terpadu Santri">
                                        <i class="fa-solid fa-graduation-cap"></i>
                                        <span>Rapor</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                <i class="fa-solid fa-user-slash text-2xl mb-2 block"></i>
                                Tidak ada data santri yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($santris->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $santris->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
