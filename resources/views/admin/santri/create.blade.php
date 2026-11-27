@extends('layouts.app')

@section('title', 'Tambah Santri Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-xl font-black text-slate-900 tracking-tight">Form Pendaftaran Santri Baru</h1>
            <p class="text-xs text-slate-500 mt-0.5">Lengkapi data pribadi, penempatan asrama, kartu transaksi RFID, dan informasi wali santri.</p>
        </div>
        <a href="{{ route('admin.santri.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
            &larr; Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('admin.santri.store') }}" class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-6">
        @csrf

        <!-- Section 1: Identitas Pokok Santri -->
        <div>
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center">
                <i class="fa-solid fa-id-card text-emerald-600 mr-2"></i> 1. Identitas Pokok Santri
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Induk Santri (NIS) *</label>
                    <input type="text" name="nis" value="{{ old('nis') }}" required placeholder="Contoh: 2026004" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Santri *</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Nama lengkap santri" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki (Ikhwan)</option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan (Akhwat)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Kota kelahiran" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                </div>
            </div>
        </div>

        <!-- Section 2: Penempatan Kelas & Asrama -->
        <div>
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center">
                <i class="fa-solid fa-school text-blue-600 mr-2"></i> 2. Penempatan Kelas & Asrama
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kelas Akademik</label>
                    <select name="kelas_id" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                        <option value="">Pilih Kelas</option>
                        @foreach($kelasList as $kelas)
                            <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kamar / Asrama</label>
                    <select name="kamar_id" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                        <option value="">Pilih Asrama</option>
                        @foreach($kamarList as $kamar)
                            <option value="{{ $kamar->id }}" {{ old('kamar_id') == $kamar->id ? 'selected' : '' }}>{{ $kamar->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Section 3: Smart Card Cashless & Keamanan -->
        <div>
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center">
                <i class="fa-solid fa-credit-card text-emerald-600 mr-2"></i> 3. Smart Card & Limit Belanja
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">ID Kartu RFID / Tag</label>
                    <input type="text" name="rfid_card_id" value="{{ old('rfid_card_id') }}" placeholder="Scan RFID / ketik ID" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">4-Digit PIN Transaksi *</label>
                    <input type="password" name="pin" maxlength="4" required placeholder="Default 1234" value="1234" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm font-mono tracking-widest text-center">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Limit Jajan Harian (Rp) *</label>
                    <input type="number" name="daily_spending_limit" value="{{ old('daily_spending_limit', 25000) }}" required step="5000" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                </div>
            </div>
        </div>

        <!-- Section 4: Data Orang Tua / Wali -->
        <div>
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center">
                <i class="fa-solid fa-user-group text-purple-600 mr-2"></i> 4. Data Wali & Notifikasi WhatsApp
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Wali *</label>
                    <input type="text" name="nama_wali" value="{{ old('nama_wali') }}" required placeholder="Nama orang tua/wali" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">No. WhatsApp Wali *</label>
                    <input type="text" name="no_wa_wali" value="{{ old('no_wa_wali') }}" required placeholder="Contoh: 081234567890" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Hubungan Keluarga *</label>
                    <select name="hubungan_wali" required class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm">
                        <option value="ayah">Ayah Kandung</option>
                        <option value="ibu">Ibu Kandung</option>
                        <option value="wali">Wali / Keluarga</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200 flex justify-end space-x-3">
            <a href="{{ route('admin.santri.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs sm:text-sm transition shadow-sm">
                Simpan Data Santri
            </button>
        </div>
    </form>
</div>
@endsection
