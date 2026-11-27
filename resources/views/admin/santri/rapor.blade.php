@extends('layouts.app')

@section('title', 'Rapor Perkembangan Terpadu - ' . $santri->nama)

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar (No Print) -->
    <div class="flex items-center justify-between bg-white p-4 rounded-2xl shadow-sm border border-slate-200 no-print">
        <a href="{{ route('admin.santri.index') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 flex items-center">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar Santri
        </a>
        <div class="flex items-center space-x-2">
            <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs sm:text-sm transition flex items-center shadow-md shadow-emerald-600/20">
                <i class="fa-solid fa-print mr-2"></i> Cetak / Simpan PDF Rapor
            </button>
        </div>
    </div>

    <!-- Official Printable Report Sheet (A4 Styling) -->
    <div class="bg-white rounded-3xl shadow-lg border border-slate-200 p-8 sm:p-12 space-y-6 max-w-4xl mx-auto print:shadow-none print:border-none print:p-0">
        
        <!-- KOP Surat Resmi Pesantren -->
        <div class="border-b-4 border-double border-slate-900 pb-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-2xl bg-emerald-800 text-white flex items-center justify-center text-3xl font-black shadow-inner">
                    <i class="fa-solid fa-mosque"></i>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight uppercase leading-tight">
                        {{ $santri->pesantren->nama ?? 'PONDOK PESANTREN MODERN' }}
                    </h1>
                    <p class="text-xs text-slate-600 font-medium">Biro Pendidikan, Pengasuhan Santri & Tahfidzul Qur'an</p>
                    <p class="text-[11px] text-slate-400">Jl. Pesantren Terpadu No. 01 &bull; Website: simpes.pesantren.id</p>
                </div>
            </div>
            <div class="text-right hidden sm:block">
                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-100 text-emerald-800 border border-emerald-300">
                    STATUS: AKTIF
                </span>
                <span class="text-[10px] text-slate-400 block mt-1 font-mono">ID: {{ $santri->nis }}</span>
            </div>
        </div>

        <!-- Judul Rapor -->
        <div class="text-center pt-2">
            <h2 class="text-base sm:text-lg font-black text-slate-900 uppercase tracking-wider">
                LEMBAR RAPOR PERKEMBANGAN SANTRI TERPADU
            </h2>
            <p class="text-xs text-slate-500 font-medium">Evaluasi Tahfidz Al-Qur'an, Ibadah Sholat Fardhu, & Catatan Kedisiplinan</p>
        </div>

        <!-- Identitas Santri -->
        <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Nama Lengkap:</span>
                <span class="font-black text-slate-900 text-sm block">{{ $santri->nama }}</span>
            </div>
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">NIS / NISN:</span>
                <span class="font-bold text-slate-800 font-mono">{{ $santri->nis }} / {{ $santri->nisn ?? '-' }}</span>
            </div>
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Kelas & Asrama:</span>
                <span class="font-bold text-slate-800">{{ $santri->kelas->nama ?? '-' }} &bull; {{ $santri->kamar->nama ?? '-' }}</span>
            </div>
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Wali Santri:</span>
                <span class="font-bold text-slate-800">{{ $santri->nama_wali ?? '-' }} ({{ $santri->no_wa_wali ?? '-' }})</span>
            </div>
        </div>

        <!-- Bagian I: Capaian Tahfidz Al-Qur'an -->
        <div class="space-y-3">
            <div class="flex items-center justify-between pb-1.5 border-b-2 border-slate-200">
                <h3 class="text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider flex items-center">
                    <i class="fa-solid fa-book-quran text-teal-600 mr-2"></i> I. Capaian & Mutaba'ah Tahfidz Al-Qur'an
                </h3>
                <span class="text-xs font-bold text-teal-800 bg-teal-50 px-2.5 py-0.5 rounded-lg border border-teal-200">
                    Total Hafalan: {{ $totalHalaman }} Halaman (Posisi Juz {{ $lastJuz }})
                </span>
            </div>

            <table class="w-full text-left text-xs">
                <thead class="bg-slate-100 text-slate-700 uppercase text-[10px] font-bold">
                    <tr>
                        <th class="py-2 px-3">Tanggal</th>
                        <th class="py-2 px-3">Jenis</th>
                        <th class="py-2 px-3">Surah & Ayat</th>
                        <th class="py-2 px-3">Juz / Hal</th>
                        <th class="py-2 px-3">Predikat</th>
                        <th class="py-2 px-3">Catatan Musyrif</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($tahfidzRecords->take(5) as $t)
                        <tr>
                            <td class="py-2 px-3 font-mono text-slate-600">{{ $t->tanggal->format('d/m/Y') }}</td>
                            <td class="py-2 px-3 uppercase text-[10px] font-bold text-teal-700">{{ $t->jenis }}</td>
                            <td class="py-2 px-3 font-bold text-slate-800">{{ $t->surah_mulai }} ({{ $t->ayat_mulai }}) - {{ $t->surah_selesai }} ({{ $t->ayat_selesai }})</td>
                            <td class="py-2 px-3">Juz {{ $t->juz }} ({{ $t->total_halaman }} hal)</td>
                            <td class="py-2 px-3 uppercase font-bold text-[10px] {{ $t->predikat === 'mumtaz' ? 'text-emerald-700' : 'text-slate-800' }}">
                                {{ strtoupper($t->predikat) }}
                            </td>
                            <td class="py-2 px-3 text-slate-500 italic">{{ $t->catatan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-slate-400">Belum ada riwayat setoran tahfidz.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Bagian II: Kedisiplinan Sholat 5 Waktu -->
        <div class="space-y-3">
            <div class="flex items-center justify-between pb-1.5 border-b-2 border-slate-200">
                <h3 class="text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider flex items-center">
                    <i class="fa-solid fa-mosque text-indigo-600 mr-2"></i> II. Presensi Sholat Fardhu Jama'ah
                </h3>
                <span class="text-xs text-slate-500 font-medium">Total Sesi Tercatat: {{ $sholatStats['total'] }} Kali</span>
            </div>

            <div class="grid grid-cols-5 gap-2 text-center text-xs">
                <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200">
                    <span class="text-[10px] font-bold text-emerald-700 uppercase block">Hadir Tepat</span>
                    <span class="text-base font-black text-emerald-800">{{ $sholatStats['hadir'] }}</span>
                </div>
                <div class="p-2.5 rounded-xl bg-amber-50 border border-amber-200">
                    <span class="text-[10px] font-bold text-amber-700 uppercase block">Masbuk</span>
                    <span class="text-base font-black text-amber-800">{{ $sholatStats['masbuk'] }}</span>
                </div>
                <div class="p-2.5 rounded-xl bg-blue-50 border border-blue-200">
                    <span class="text-[10px] font-bold text-blue-700 uppercase block">Sakit</span>
                    <span class="text-base font-black text-blue-800">{{ $sholatStats['sakit'] }}</span>
                </div>
                <div class="p-2.5 rounded-xl bg-purple-50 border border-purple-200">
                    <span class="text-[10px] font-bold text-purple-700 uppercase block">Izin</span>
                    <span class="text-base font-black text-purple-800">{{ $sholatStats['izin'] }}</span>
                </div>
                <div class="p-2.5 rounded-xl bg-rose-50 border border-rose-200">
                    <span class="text-[10px] font-bold text-rose-700 uppercase block">Alpa</span>
                    <span class="text-base font-black text-rose-800">{{ $sholatStats['alpa'] }}</span>
                </div>
            </div>
        </div>

        <!-- Bagian III: Buku Saku Kedisiplinan & Prestasi -->
        <div class="space-y-3">
            <div class="flex items-center justify-between pb-1.5 border-b-2 border-slate-200">
                <h3 class="text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider flex items-center">
                    <i class="fa-solid fa-scale-balanced text-amber-600 mr-2"></i> III. Catatan Kedisiplinan & Prestasi Santri
                </h3>
                <span class="text-xs font-black px-2.5 py-0.5 rounded-lg border {{ $totalPoin >= 0 ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-rose-100 text-rose-800 border-rose-300' }}">
                    Skor Poin: {{ $totalPoin > 0 ? "+{$totalPoin}" : $totalPoin }} Poin
                </span>
            </div>

            <table class="w-full text-left text-xs">
                <thead class="bg-slate-100 text-slate-700 uppercase text-[10px] font-bold">
                    <tr>
                        <th class="py-2 px-3">Tanggal</th>
                        <th class="py-2 px-3">Kategori</th>
                        <th class="py-2 px-3">Uraian Kegiatan / Perilaku</th>
                        <th class="py-2 px-3">Poin</th>
                        <th class="py-2 px-3">Tindakan / Sanksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($kedisiplinanRecords->take(5) as $d)
                        <tr>
                            <td class="py-2 px-3 font-mono text-slate-600">{{ $d->tanggal->format('d/m/Y') }}</td>
                            <td class="py-2 px-3 uppercase text-[10px] font-bold {{ $d->kategori === 'prestasi' ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $d->kategori }}
                            </td>
                            <td class="py-2 px-3 font-bold text-slate-800">{{ $d->nama_kegiatan }}</td>
                            <td class="py-2 px-3 font-bold {{ $d->poin >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $d->poin > 0 ? "+{$d->poin}" : $d->poin }}
                            </td>
                            <td class="py-2 px-3 text-slate-600">{{ $d->tindakan_hukuman ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-slate-400">Tidak ada catatan pelanggaran / prestasi tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Bagian IV: Lembar Pengesahan & Tanda Tangan -->
        <div class="pt-6 border-t-2 border-slate-300 grid grid-cols-3 text-center text-xs text-slate-700">
            <div>
                <p class="font-medium text-slate-500">Wali Santri,</p>
                <div class="h-20"></div>
                <p class="font-black text-slate-900 underline">( {{ $santri->nama_wali ?? 'Orang Tua / Wali' }} )</p>
            </div>
            <div>
                <p class="font-medium text-slate-500">Musyrif / Pembina Asrama,</p>
                <div class="h-20"></div>
                <p class="font-black text-slate-900 underline">( Ustadz Asrama )</p>
            </div>
            <div>
                <p class="font-medium text-slate-500">Pimpinan Pesantren,</p>
                <div class="h-20"></div>
                <p class="font-black text-slate-900 underline">( K.H. Abdullah Sholeh )</p>
            </div>
        </div>

    </div>
</div>
@endsection
