@extends('layouts.app')

@section('title', 'Approval Perizinan Santri')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Persetujuan Perizinan Keluar / Pulang</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Verifikasi surat izin santri binaan asrama sebelum surat jalan digital diterbitkan untuk pos gerbang.</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                <i class="fa-solid fa-clock mr-1 text-amber-600"></i> {{ $pendingIzin->count() }} Menunggu Persetujuan
            </span>
        </div>
    </div>

    <!-- Section 1: Permohonan Izin Menunggu Persetujuan (Pending) -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-4">
        <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center">
                <i class="fa-solid fa-hourglass-half text-amber-600 mr-2"></i> Permohonan Izin Menunggu Persetujuan
            </h2>
            <span class="text-xs text-slate-400">Tinjau & Verifikasi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($pendingIzin as $izin)
                <div class="p-4 rounded-2xl bg-amber-50/40 border border-amber-200 shadow-sm space-y-3">
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="font-black text-slate-900 text-base block">{{ $izin->santri->nama ?? 'Santri' }}</span>
                            <span class="text-xs text-slate-500 font-mono">NIS: {{ $izin->santri->nis ?? '-' }} &bull; {{ $izin->santri->kelas->nama ?? '-' }} ({{ $izin->santri->kamar->nama ?? '-' }})</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-purple-100 text-purple-800 border border-purple-300">
                            {{ str_replace('_', ' ', $izin->kategori) }}
                        </span>
                    </div>

                    <div class="p-3 rounded-xl bg-white border border-amber-100 text-xs space-y-1">
                        <div>
                            <strong class="text-slate-600">Alasan:</strong>
                            <p class="text-slate-800 mt-0.5">"{{ $izin->alasan }}"</p>
                        </div>
                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                            <span>Berangkat: <strong>{{ $izin->tgl_mulai_rencana->format('d/m/Y H:i') }}</strong></span>
                            <span>Kembali: <strong>{{ $izin->tgl_kembali_rencana->format('d/m/Y H:i') }}</strong></span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <span class="text-[10px] text-slate-400">Diajukan: {{ $izin->pemohon->name ?? 'Wali Santri' }}</span>
                        <div class="flex space-x-2">
                            <!-- Form Tolak -->
                            <form method="POST" action="{{ route('musyrif.perizinan.reject', $izin->id) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 font-bold text-xs transition">
                                    Tolak
                                </button>
                            </form>

                            <!-- Form Setujui -->
                            <form method="POST" action="{{ route('musyrif.perizinan.approve', $izin->id) }}">
                                @csrf
                                <button type="submit" class="px-4 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs transition shadow-sm flex items-center space-x-1">
                                    <i class="fa-solid fa-check"></i>
                                    <span>Setujui & Terbitkan Surat</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-2 py-8 text-center text-slate-400 text-xs">
                    <i class="fa-solid fa-clipboard-check text-2xl mb-1 text-slate-300 block"></i>
                    Tidak ada permohonan izin yang sedang menunggu persetujuan.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Section 2: Daftar Izin Aktif & Berjalan -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-4">
        <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center">
                <i class="fa-solid fa-route text-emerald-600 mr-2"></i> Monitoring Surat Jalan Aktif
            </h2>
            <span class="text-xs text-slate-400">{{ $activeIzin->total() }} Data</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-2.5 px-3">No. Surat & Santri</th>
                        <th class="py-2.5 px-3">Kategori</th>
                        <th class="py-2.5 px-3">Rencana Kembali</th>
                        <th class="py-2.5 px-3">Status Gerbang</th>
                        <th class="py-2.5 px-3">Disetujui Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($activeIzin as $row)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 px-3">
                                <span class="font-mono font-bold text-slate-400 block text-[10px]">{{ $row->nomor_surat }}</span>
                                <span class="font-bold text-slate-900 text-xs block">{{ $row->santri->nama ?? 'Santri' }}</span>
                                <span class="text-[10px] text-slate-500">{{ $row->santri->kelas->nama ?? '-' }}</span>
                            </td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 uppercase">
                                    {{ str_replace('_', ' ', $row->kategori) }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 whitespace-nowrap">
                                <span class="font-bold text-slate-800">{{ $row->tgl_kembali_rencana->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="py-2.5 px-3">
                                @if($row->status === 'berjalan')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-100 text-rose-800 border border-rose-300">
                                        <i class="fa-solid fa-person-walking-arrow-right mr-1 mt-0.5"></i> DI LUAR GERBANG
                                    </span>
                                @elseif($row->status === 'terlambat')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-black bg-red-600 text-white animate-pulse">
                                        TERLAMBAT {{ $row->durasi_terlambat_menit }} MENIT
                                    </span>
                                @elseif($row->status === 'kembali')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        SUDAH KEMBALI
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">
                                        DISETUJUI (BELUM KELUAR)
                                    </span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-slate-600">
                                {{ $row->approver->name ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400">Belum ada data izin aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($activeIzin->hasPages())
            <div class="pt-3 border-t border-slate-100">
                {{ $activeIzin->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
