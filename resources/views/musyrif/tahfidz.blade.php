@extends('layouts.app')

@section('title', 'Setoran Tahfidz Al-Qur\'an')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Monitoring & Catatan Setoran Tahfidz</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Form kilat mobile-friendly bagi Ustadz/Musyrif untuk mencatat hafalan Al-Qur'an santri.</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-teal-100 text-teal-800 border border-teal-300">
                <i class="fa-solid fa-book-open-reader mr-1 text-teal-600"></i> Musyrif: {{ auth()->user()->name }}
            </span>
        </div>
    </div>

    <!-- 2 Column Layout: Quick Form (Left) vs History Table (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left: Rapid Form -->
        <div class="lg:col-span-5 bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-4">
            <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center">
                    <i class="fa-solid fa-pen-nib text-teal-600 mr-2"></i> Form Cepat Setoran (10 Detik)
                </h2>
                <span class="text-[10px] text-teal-700 bg-teal-50 px-2 py-0.5 rounded font-bold">Auto WA Wali</span>
            </div>

            <form method="POST" action="{{ route('musyrif.tahfidz.store') }}" class="space-y-3.5 text-xs sm:text-sm">
                @csrf

                <!-- 1. Santri & Tanggal -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Santri *</label>
                    <select name="santri_id" required class="w-full bg-slate-50 border border-slate-300 focus:border-teal-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                        <option value="">-- Pilih Santri --</option>
                        @foreach($santris as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->kelas->nama ?? 'Kelas' }} - {{ $s->kamar->nama ?? 'Asrama' }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal *</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Setoran *</label>
                        <select name="jenis" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs">
                            <option value="ziyadah">Ziyadah (Hafalan Baru)</option>
                            <option value="murojaah">Muroja'ah (Pengulangan)</option>
                        </select>
                    </div>
                </div>

                <!-- 2. Juz & Halaman -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Juz Al-Qur'an *</label>
                        <select name="juz" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs">
                            @for($j = 30; $j >= 1; $j--)
                                <option value="{{ $j }}">Juz {{ $j }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Total Halaman *</label>
                        <input type="number" name="total_halaman" step="0.25" min="0.25" value="1.0" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs font-bold">
                    </div>
                </div>

                <!-- 3. Range Surah & Ayat -->
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <span class="text-[11px] font-bold text-slate-600 block uppercase">Cakupan Surah & Ayat:</span>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <span class="text-[10px] text-slate-500">Mulai:</span>
                            <select name="surah_mulai" required class="w-full bg-white border border-slate-300 rounded-lg py-1.5 px-2 text-xs">
                                @foreach($surahs as $surah)
                                    <option value="{{ $surah }}" {{ $surah === 'An-Naba\'' ? 'selected' : '' }}>{{ $surah }}</option>
                                @endforeach
                            </select>
                            <input type="number" name="ayat_mulai" min="1" value="1" placeholder="Ayat Mulai" required class="mt-1 w-full bg-white border border-slate-300 rounded-lg py-1 px-2 text-xs">
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-500">Selesai:</span>
                            <select name="surah_selesai" required class="w-full bg-white border border-slate-300 rounded-lg py-1.5 px-2 text-xs">
                                @foreach($surahs as $surah)
                                    <option value="{{ $surah }}" {{ $surah === 'An-Naba\'' ? 'selected' : '' }}>{{ $surah }}</option>
                                @endforeach
                            </select>
                            <input type="number" name="ayat_selesai" min="1" value="40" placeholder="Ayat Selesai" required class="mt-1 w-full bg-white border border-slate-300 rounded-lg py-1 px-2 text-xs">
                        </div>
                    </div>
                </div>

                <!-- 4. Predikat Kelancaran -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Predikat Kelancaran *</label>
                    <select name="predikat" required class="w-full bg-slate-50 border border-slate-300 focus:border-teal-500 rounded-xl py-2 px-3 text-xs sm:text-sm font-bold text-slate-900">
                        <option value="mumtaz" class="text-emerald-700">Mumtaz (Istimewa - A+)</option>
                        <option value="jayyid_jiddan" class="text-blue-700">Jayyid Jiddan (Sangat Baik - A)</option>
                        <option value="jayyid" class="text-teal-700">Jayyid (Baik - B)</option>
                        <option value="maqbul" class="text-amber-700">Maqbul (Cukup - C)</option>
                        <option value="dhaif" class="text-rose-700">Dhaif (Kurang Lancar - D)</option>
                    </select>
                </div>

                <!-- 5. Catatan Musyrif -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Musyrif / Koreksi Tajwid</label>
                    <input type="text" name="catatan" placeholder="Lancar, perhatikan makhraj huruf tsa & dza..." class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-teal-600 hover:bg-teal-500 text-white font-black text-xs sm:text-sm transition shadow-md shadow-teal-600/20 flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span>Simpan & Kirim Laporan ke Orang Tua</span>
                </button>
            </form>
        </div>

        <!-- Right: Riwayat Setoran -->
        <div class="lg:col-span-7 bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-4">
            <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center">
                    <i class="fa-solid fa-clock-rotate-left text-teal-600 mr-2"></i> Riwayat Setoran Hafalan Terbaru
                </h2>
                <span class="text-xs text-slate-400">{{ $recentRecords->total() }} Catatan</span>
            </div>

            <div class="space-y-3">
                @forelse($recentRecords as $rec)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 hover:border-teal-400 transition space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2.5">
                                <span class="w-8 h-8 rounded-lg bg-teal-600 text-white font-black text-xs flex items-center justify-center">
                                    J{{ $rec->juz }}
                                </span>
                                <div>
                                    <span class="font-bold text-sm text-slate-900 block leading-tight">{{ $rec->santri->nama ?? 'Santri' }}</span>
                                    <span class="text-[11px] text-slate-500">{{ $rec->santri->kelas->nama ?? '-' }} &bull; {{ $rec->tanggal->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $rec->predikat_badge }}">
                                {{ strtoupper($rec->predikat) }}
                            </span>
                        </div>

                        <div class="text-xs text-slate-700 bg-white p-2 rounded-lg border border-slate-200/60 flex items-center justify-between">
                            <span>
                                <strong class="text-teal-800 uppercase text-[10px] mr-1">[{{ $rec->jenis }}]</strong>
                                {{ $rec->surah_mulai }} (Ayat {{ $rec->ayat_mulai }}) s/d {{ $rec->surah_selesai }} (Ayat {{ $rec->ayat_selesai }})
                            </span>
                            <span class="text-[11px] font-semibold text-slate-500">{{ $rec->total_halaman }} Halaman</span>
                        </div>

                        @if($rec->catatan)
                            <p class="text-[11px] text-slate-600 italic">"{{ $rec->catatan }}"</p>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-8">Belum ada riwayat setoran tahfidz.</p>
                @endforelse
            </div>

            @if($recentRecords->hasPages())
                <div class="pt-3 border-t border-slate-100">
                    {{ $recentRecords->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
