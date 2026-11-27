@extends('layouts.app')

@section('title', 'Import Data Santri Massal')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-xl font-black text-slate-900 tracking-tight">Import Data Santri Massal</h1>
            <p class="text-xs text-slate-500 mt-0.5">Unggah data santri baru secara kolektif menggunakan format file spreadsheet CSV.</p>
        </div>
        <a href="{{ route('admin.santri.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
            &larr; Kembali
        </a>
    </div>

    <!-- Step 1: Download Template -->
    <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-xl font-black shadow-sm">
                <i class="fa-solid fa-file-csv"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">1. Unduh Template File CSV Resmi</h3>
                <p class="text-xs text-slate-600 mt-0.5">Gunakan format kolom yang telah disesuaikan dengan struktur sistem SIMPES.</p>
            </div>
        </div>
        <a href="{{ route('admin.santri.template') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition shadow-sm flex items-center justify-center space-x-2">
            <i class="fa-solid fa-download"></i>
            <span>Download Template (.CSV)</span>
        </a>
    </div>

    <!-- Step 2: Upload CSV Form -->
    <form method="POST" action="{{ route('admin.santri.import.process') }}" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-5">
        @csrf

        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center">
            <i class="fa-solid fa-upload text-emerald-600 mr-2"></i> 2. Unggah File CSV Santri
        </h3>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-2">Pilih File CSV (.csv) *</label>
            <div class="border-2 border-dashed border-slate-300 hover:border-emerald-500 rounded-2xl p-6 text-center bg-slate-50 transition cursor-pointer relative">
                <input type="file" name="csv_file" accept=".csv,text/csv" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                <i class="fa-solid fa-cloud-arrow-up text-3xl text-emerald-600 mb-2"></i>
                <span class="block text-xs font-bold text-slate-700">Pilih berkas CSV atau seret ke sini</span>
                <span class="block text-[11px] text-slate-400 mt-1">Ukuran maksimal file: 5 MB</span>
            </div>
        </div>

        <!-- Guidelines Table -->
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
            <span class="text-xs font-bold text-slate-800 uppercase block">Petunjuk Kolom CSV:</span>
            <div class="overflow-x-auto text-[11px] text-slate-600">
                <table class="w-full text-left">
                    <tr class="border-b border-slate-200"><th class="py-1">nis</th><td>Wajib unik. Contoh: 2026101</td></tr>
                    <tr class="border-b border-slate-200"><th class="py-1">nama</th><td>Nama lengkap santri. Contoh: Muhammad Bilal</td></tr>
                    <tr class="border-b border-slate-200"><th class="py-1">jenis_kelamin</th><td>L (Laki-laki) atau P (Perempuan)</td></tr>
                    <tr class="border-b border-slate-200"><th class="py-1">kelas & kamar</th><td>Nama kelas/asrama (otomatis dibuat jika belum ada)</td></tr>
                    <tr class="border-b border-slate-200"><th class="py-1">limit_harian</th><td>Batas belanja jajan (Default: 25000)</td></tr>
                    <tr><th class="py-1">pin</th><td>4-digit PIN belanja kantin (Default: 1234)</td></tr>
                </table>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
            <a href="{{ route('admin.santri.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs sm:text-sm transition shadow-sm flex items-center space-x-2">
                <i class="fa-solid fa-file-import"></i>
                <span>Mulai Proses Import</span>
            </button>
        </div>
    </form>
</div>
@endsection
