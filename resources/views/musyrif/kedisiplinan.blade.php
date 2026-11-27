@extends('layouts.app')

@section('title', 'Buku Saku Kedisiplinan & Prestasi')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Buku Saku Disiplin & Prestasi Santri</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Catatan poin pelanggaran tata tertib dan pencapaian prestasi santri terintegrasi notifikasi WA.</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                <i class="fa-solid fa-award mr-1 text-amber-600"></i> Musyrif: {{ auth()->user()->name }}
            </span>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-lg">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Pelanggaran</span>
                <span class="text-xl font-black text-slate-900">{{ $stats['total_pelanggaran'] }} Kasus</span>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-lg">
                <i class="fa-solid fa-trophy"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Prestasi</span>
                <span class="text-xl font-black text-slate-900">{{ $stats['total_prestasi'] }} Prestasi</span>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-lg">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Sistem Poin</span>
                <span class="text-xs font-bold text-slate-700">Akumulatif & Real-time</span>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-lg">
                <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Lapor Wali</span>
                <span class="text-xs font-bold text-emerald-600">Auto Kirim WhatsApp</span>
            </div>
        </div>
    </div>

    <!-- Main Grid: Input Form (Left) vs History Table (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6" x-data="{
        kategori: 'pelanggaran',
        poin: -10,
        setPelanggaran(nama, p, hukuman) {
            this.kategori = 'pelanggaran';
            this.poin = p;
            $refs.namaKegiatan.value = nama;
            $refs.tindakanHukuman.value = hukuman;
        },
        setPrestasi(nama, p, reward) {
            this.kategori = 'prestasi';
            this.poin = p;
            $refs.namaKegiatan.value = nama;
            $refs.tindakanHukuman.value = reward;
        }
    }">
        <!-- Left: Rapid Form -->
        <div class="lg:col-span-5 bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-4">
            <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center">
                    <i class="fa-solid fa-pen-to-square text-amber-600 mr-2"></i> Input Catatan Baru
                </h2>
                <span class="text-[10px] text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded font-bold">Auto WA Wali</span>
            </div>

            <!-- Quick Template Chips -->
            <div class="space-y-1.5">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Template Cepat:</span>
                <div class="flex flex-wrap gap-1.5 text-[11px]">
                    <button type="button" @click="setPelanggaran('Terlambat Masuk Jam Belajar', -5, 'Teguran lisan & mencatat materi')" class="px-2 py-0.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition">
                        Telat Belajar (-5)
                    </button>
                    <button type="button" @click="setPelanggaran('Membawa HP / Elektronik Tanpa Izin', -25, 'Penyitaan HP 1 bulan')" class="px-2 py-0.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition">
                        Bawa HP (-25)
                    </button>
                    <button type="button" @click="setPrestasi('Juara Tahfidz Qur\'an Bulanan', 25, 'Sertifikat & Uang Pembinaan')" class="px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition">
                        🏆 Juara Tahfidz (+25)
                    </button>
                    <button type="button" @click="setPrestasi('Santri Teladan Asrama Terbersih', 15, 'Penghargaan Mingguan')" class="px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition">
                        ⭐ Asrama Bersih (+15)
                    </button>
                </div>
            </div>

            <form method="POST" action="{{ route('musyrif.kedisiplinan.store') }}" class="space-y-3.5 text-xs sm:text-sm">
                @csrf

                <!-- Santri & Tanggal -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Santri *</label>
                    <select name="santri_id" required class="w-full bg-slate-50 border border-slate-300 focus:border-amber-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                        <option value="">-- Pilih Santri --</option>
                        @foreach($santris as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->kelas->nama ?? 'Kelas' }} - {{ $s->kamar->nama ?? 'Asrama' }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                        <select name="kategori" x-model="kategori" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs font-bold" :class="kategori === 'pelanggaran' ? 'text-rose-600' : 'text-emerald-600'">
                            <option value="pelanggaran">⚠️ Pelanggaran</option>
                            <option value="prestasi">🏆 Prestasi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Poin (+ / -) *</label>
                        <input type="number" name="poin" x-model="poin" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs font-black" :class="poin < 0 ? 'text-rose-600' : 'text-emerald-600'">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kegiatan / Uraian Pelanggaran *</label>
                    <input type="text" name="nama_kegiatan" x-ref="namaKegiatan" required placeholder="Contoh: Terlambat Sholat Subuh / Juara 1 Pidato..." class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tindakan / Sanksi / Penghargaan</label>
                    <input type="text" name="tindakan_hukuman" x-ref="tindakanHukuman" placeholder="Contoh: Bersih asrama / Piagam penghargaan..." class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal *</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan</label>
                        <input type="text" name="catatan" placeholder="Keterangan..." class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs">
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs sm:text-sm transition flex items-center justify-center space-x-1.5 shadow-sm">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan & Kirim Notif WhatsApp</span>
                </button>
            </form>
        </div>

        <!-- Right: History List -->
        <div class="lg:col-span-7 bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-4 flex flex-col">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-slate-100 gap-2">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center">
                    <i class="fa-solid fa-clock-rotate-left text-slate-400 mr-2"></i> Riwayat Buku Saku
                </h2>

                <!-- Filters -->
                <form method="GET" action="{{ route('musyrif.kedisiplinan') }}" class="flex items-center space-x-2">
                    <select name="kategori" onchange="this.form.submit()" class="bg-slate-50 border border-slate-300 rounded-xl py-1 px-2.5 text-xs font-semibold">
                        <option value="">Semua Kategori</option>
                        <option value="pelanggaran" {{ $kategori === 'pelanggaran' ? 'selected' : '' }}>Pelanggaran</option>
                        <option value="prestasi" {{ $kategori === 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-700 uppercase font-bold text-[10px]">
                        <tr>
                            <th class="py-2.5 px-3">Santri</th>
                            <th class="py-2.5 px-3">Kategori & Poin</th>
                            <th class="py-2.5 px-3">Uraian / Sanksi</th>
                            <th class="py-2.5 px-3">Tanggal / Musyrif</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($records as $rec)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3 px-3">
                                    <div class="font-bold text-slate-900">{{ $rec->santri->nama ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $rec->santri->kelas->nama ?? '-' }} &bull; {{ $rec->santri->kamar->nama ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="flex items-center space-x-1.5">
                                        @if($rec->kategori === 'prestasi')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase bg-emerald-100 text-emerald-800 border border-emerald-300">
                                                🏆 PRESTASI
                                            </span>
                                            <span class="font-black text-emerald-700 text-xs">+{{ $rec->poin }}</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase bg-rose-100 text-rose-800 border border-rose-300">
                                                ⚠️ PELANGGARAN
                                            </span>
                                            <span class="font-black text-rose-700 text-xs">{{ $rec->poin }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="font-bold text-slate-800">{{ $rec->nama_kegiatan }}</div>
                                    @if($rec->tindakan_hukuman)
                                        <div class="text-[11px] text-slate-500 italic">Sanksi: {{ $rec->tindakan_hukuman }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-slate-500 text-[11px]">
                                    <div>{{ $rec->tanggal->format('d/m/Y') }}</div>
                                    <div class="text-slate-400 text-[10px]">{{ $rec->pencatat->name ?? 'Ustadz' }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400">
                                    <i class="fa-solid fa-folder-open text-2xl mb-1 block"></i>
                                    Belum ada data pelanggaran / prestasi santri.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pt-3 border-t border-slate-100">
                {{ $records->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
