@extends('layouts.app')

@section('title', 'Absensi Sholat Jama\'ah')

@section('content')
<div class="space-y-6" x-data="{
    setAllStatus(status) {
        document.querySelectorAll('input[type=radio][value=' + status + ']').forEach(el => el.checked = true);
    }
}">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Presensi Sholat Fardhu Jama'ah</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Monitoring kedisiplinan sholat 5 waktu santri asrama & masjid pesantren.</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 border border-indigo-300">
                <i class="fa-solid fa-mosque mr-1 text-indigo-600"></i> Musyrif: {{ auth()->user()->name }}
            </span>
        </div>
    </div>

    <!-- Filter & Prayer Selector Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
        <form method="GET" action="{{ route('musyrif.sholat') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-3">
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="w-full bg-slate-50 border border-slate-300 focus:border-indigo-500 rounded-xl py-2 px-3 text-xs sm:text-sm font-semibold">
            </div>

            <div class="sm:col-span-3">
                <label class="block text-xs font-bold text-slate-700 mb-1">Waktu Sholat</label>
                <select name="waktu_sholat" class="w-full bg-slate-50 border border-slate-300 focus:border-indigo-500 rounded-xl py-2 px-3 text-xs sm:text-sm font-semibold capitalize">
                    @foreach(['subuh' => '🌅 Subuh', 'dzuhur' => '☀️ Dzuhur', 'ashar' => '🌤️ Ashar', 'maghrib' => '🌇 Maghrib', 'isya' => '🌙 Isya'] as $val => $lbl)
                        <option value="{{ $val }}" {{ $waktuSholat === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-4">
                <label class="block text-xs font-bold text-slate-700 mb-1">Filter Kamar / Asrama</label>
                <select name="kamar_id" class="w-full bg-slate-50 border border-slate-300 focus:border-indigo-500 rounded-xl py-2 px-3 text-xs sm:text-sm font-semibold">
                    <option value="">Semua Kamar / Asrama</option>
                    @foreach($kamars as $kamar)
                        <option value="{{ $kamar->id }}" {{ $kamarId == $kamar->id ? 'selected' : '' }}>{{ $kamar->nama }} (Gedung {{ $kamar->gedung }})</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 px-4 rounded-xl text-xs sm:text-sm transition flex items-center justify-center">
                    <i class="fa-solid fa-filter mr-1.5"></i> Terapkan
                </button>
            </div>
        </form>
    </div>

    <!-- Quick Stats & Fast Action Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-6 gap-3">
        <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm text-center">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Santri</span>
            <span class="text-xl font-black text-slate-800">{{ $stats['total'] }}</span>
        </div>
        <div class="bg-emerald-50 p-3.5 rounded-xl border border-emerald-200 shadow-sm text-center">
            <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block">Hadir</span>
            <span class="text-xl font-black text-emerald-800">{{ $stats['hadir'] }}</span>
        </div>
        <div class="bg-amber-50 p-3.5 rounded-xl border border-amber-200 shadow-sm text-center">
            <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider block">Masbuk</span>
            <span class="text-xl font-black text-amber-800">{{ $stats['masbuk'] }}</span>
        </div>
        <div class="bg-blue-50 p-3.5 rounded-xl border border-blue-200 shadow-sm text-center">
            <span class="text-[11px] font-bold text-blue-700 uppercase tracking-wider block">Sakit</span>
            <span class="text-xl font-black text-blue-800">{{ $stats['sakit'] }}</span>
        </div>
        <div class="bg-purple-50 p-3.5 rounded-xl border border-purple-200 shadow-sm text-center">
            <span class="text-[11px] font-bold text-purple-700 uppercase tracking-wider block">Izin</span>
            <span class="text-xl font-black text-purple-800">{{ $stats['izin'] }}</span>
        </div>
        <div class="bg-rose-50 p-3.5 rounded-xl border border-rose-200 shadow-sm text-center">
            <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider block">Alpa</span>
            <span class="text-xl font-black text-rose-800">{{ $stats['alpa'] }}</span>
        </div>
    </div>

    <!-- Attendance Form -->
    <form method="POST" action="{{ route('musyrif.sholat.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">
        <input type="hidden" name="waktu_sholat" value="{{ $waktuSholat }}">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center space-x-2">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Set Serentak:</span>
                    <button type="button" @click="setAllStatus('hadir')" class="px-2.5 py-1 text-xs font-bold rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-800 border border-emerald-300 transition">
                        Semua Hadir
                    </button>
                    <button type="button" @click="setAllStatus('masbuk')" class="px-2.5 py-1 text-xs font-bold rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-800 border border-amber-300 transition">
                        Semua Masbuk
                    </button>
                </div>
                <div class="text-xs font-semibold text-slate-600">
                    Sesi: <span class="uppercase font-black text-indigo-700">{{ $waktuSholat }}</span> | {{ \Carbon\Carbon::parse($tanggal)->isoFormat('dddd, D MMMM Y') }}
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-100 text-slate-700 uppercase text-[11px] font-bold">
                        <tr>
                            <th class="py-3 px-4 w-12 text-center">No</th>
                            <th class="py-3 px-4">Santri</th>
                            <th class="py-3 px-4">Asrama / Kelas</th>
                            <th class="py-3 px-4 min-w-[340px]">Status Kehadiran</th>
                            <th class="py-3 px-4">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($santris as $idx => $santri)
                            @php
                                $record = $existingRecords[$santri->id] ?? null;
                                $currentStatus = $record ? $record->status : 'hadir';
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3 px-4 text-center text-slate-400 font-bold">{{ $idx + 1 }}</td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-900">{{ $santri->nama }}</div>
                                    <div class="text-[11px] text-slate-500 font-mono">NIS: {{ $santri->nis }}</div>
                                </td>
                                <td class="py-3 px-4 text-slate-600 text-xs">
                                    <div><i class="fa-solid fa-bed text-indigo-500 mr-1"></i> {{ $santri->kamar->nama ?? '-' }}</div>
                                    <div class="text-slate-400"><i class="fa-solid fa-chalkboard text-slate-400 mr-1"></i> {{ $santri->kelas->nama ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center space-x-1.5 sm:space-x-2">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $santri->id }}][status]" value="hadir" {{ $currentStatus === 'hadir' ? 'checked' : '' }} class="peer sr-only">
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-lg border border-slate-300 peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:border-emerald-600 text-slate-700 hover:bg-slate-100 inline-block transition">
                                                Hadir
                                            </span>
                                        </label>

                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $santri->id }}][status]" value="masbuk" {{ $currentStatus === 'masbuk' ? 'checked' : '' }} class="peer sr-only">
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-lg border border-slate-300 peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-500 text-slate-700 hover:bg-slate-100 inline-block transition">
                                                Masbuk
                                            </span>
                                        </label>

                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $santri->id }}][status]" value="sakit" {{ $currentStatus === 'sakit' ? 'checked' : '' }} class="peer sr-only">
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-lg border border-slate-300 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 text-slate-700 hover:bg-slate-100 inline-block transition">
                                                Sakit
                                            </span>
                                        </label>

                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $santri->id }}][status]" value="izin" {{ $currentStatus === 'izin' ? 'checked' : '' }} class="peer sr-only">
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-lg border border-slate-300 peer-checked:bg-purple-600 peer-checked:text-white peer-checked:border-purple-600 text-slate-700 hover:bg-slate-100 inline-block transition">
                                                Izin
                                            </span>
                                        </label>

                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $santri->id }}][status]" value="alpa" {{ $currentStatus === 'alpa' ? 'checked' : '' }} class="peer sr-only">
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-lg border border-slate-300 peer-checked:bg-rose-600 peer-checked:text-white peer-checked:border-rose-600 text-slate-700 hover:bg-slate-100 inline-block transition">
                                                Alpa
                                            </span>
                                        </label>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <input type="text" name="attendances[{{ $santri->id }}][catatan]" value="{{ $record->catatan ?? '' }}" placeholder="Keterangan..." class="w-full bg-slate-50 border border-slate-300 rounded-lg py-1 px-2 text-xs focus:bg-white focus:border-indigo-500">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-500">
                                    <i class="fa-solid fa-users-slash text-3xl mb-2 text-slate-300"></i>
                                    <p>Tidak ada data santri ditemukan untuk filter ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Bottom Submit Button -->
            <div class="p-4 bg-slate-50 border-t border-slate-200 flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl text-sm transition shadow-sm shadow-indigo-200 flex items-center">
                    <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Presensi Sholat
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
