@extends('layouts.app')

@section('title', 'Buku Panduan Penggunaan (SOP Pengguna)')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-emerald-800 to-teal-900 text-white rounded-2xl p-6 sm:p-8 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center space-x-2 bg-emerald-700/60 text-emerald-200 text-xs font-bold px-3 py-1 rounded-full mb-3">
                <i class="fa-solid fa-book-open"></i>
                <span>Standar Operasional Prosedur (SOP)</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Buku Panduan Pengoperasian</h1>
            <p class="text-sm text-emerald-100 mt-1">Pedoman praktis penggunaan SIMPES untuk Pengasuh, Pengelola, Ustadz, dan Orang Tua Santri.</p>
        </div>
        <div class="flex items-center space-x-2">
            <button onclick="window.print()" class="px-4 py-2 bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-bold rounded-xl transition flex items-center space-x-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Panduan</span>
            </button>
        </div>
    </div>

    <!-- Quick Navigation Pills -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex flex-wrap gap-2 text-xs font-bold no-print">
        <a href="#admin" class="px-3 py-2 bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 rounded-lg transition flex items-center space-x-1.5">
            <i class="fa-solid fa-crown text-amber-500"></i> <span>1. Pengasuh / Super Admin</span>
        </a>
        <a href="#bendahara" class="px-3 py-2 bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 rounded-lg transition flex items-center space-x-1.5">
            <i class="fa-solid fa-wallet text-blue-500"></i> <span>2. Bendahara Keuangan</span>
        </a>
        <a href="#kasir" class="px-3 py-2 bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 rounded-lg transition flex items-center space-x-1.5">
            <i class="fa-solid fa-cash-register text-emerald-600"></i> <span>3. Kasir Kantin & Koperasi</span>
        </a>
        <a href="#musyrif" class="px-3 py-2 bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 rounded-lg transition flex items-center space-x-1.5">
            <i class="fa-solid fa-mosque text-teal-600"></i> <span>4. Ustadz & Pembina Asrama</span>
        </a>
        <a href="#satpam" class="px-3 py-2 bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 rounded-lg transition flex items-center space-x-1.5">
            <i class="fa-solid fa-shield-halved text-rose-600"></i> <span>5. Satpam Pos Gerbang</span>
        </a>
        <a href="#wali" class="px-3 py-2 bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 rounded-lg transition flex items-center space-x-1.5">
            <i class="fa-solid fa-mobile-screen text-purple-600"></i> <span>6. Wali Santri (Orang Tua)</span>
        </a>
    </div>

    <!-- Section 1: Super Admin -->
    <div id="admin" class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 space-y-4">
        <div class="flex items-center space-x-3 border-b border-slate-100 pb-4">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg font-black">
                <i class="fa-solid fa-crown"></i>
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">A. Panduan Pengasuh / Pimpinan (Super Admin)</h2>
                <p class="text-xs text-slate-500">Master Data Santri, Cetak Kartu Pintar CR80, dan Rapor Terpadu.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-slate-600 leading-relaxed">
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-user-plus text-emerald-600"></i>
                    <span>1. Menambah & Import Santri</span>
                </h3>
                <p class="mb-2">Buka menu <strong>Master Data Santri</strong>. Klik <em>"+ Tambah Santri Baru"</em> untuk input manual, atau klik <em>"Import CSV Santri"</em> untuk upload data santri sekaligus dari file Excel.</p>
                <div class="text-[11px] text-slate-500 bg-white p-2.5 rounded-lg border border-slate-200">
                    💡 <strong>Tips:</strong> Unduh format template CSV terlebih dahulu agar nama kolom sesuai dengan sistem.
                </div>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-id-card text-blue-600"></i>
                    <span>2. Cetak Kartu Smartcard Santri</span>
                </h3>
                <p class="mb-2">Pada tabel santri, klik tombol <strong>"Kartu"</strong>. Desain ID Card standar CR80 akan tampil lengkap dengan Foto, Barcode NIS, dan QR Code verifikasi unik. Klik <em>"Cetak Kartu"</em> untuk print ke kartu PVC.</p>
                <div class="text-[11px] text-slate-500 bg-white p-2.5 rounded-lg border border-slate-200">
                    💡 <strong>Fungsi Kartu:</strong> Digunakan santri untuk belanja di kantin dan kartu izin keluar gerbang.
                </div>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 md:col-span-2">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-file-lines text-indigo-600"></i>
                    <span>3. Cetak Lembar Rapor Perkembangan Terpadu (A4)</span>
                </h3>
                <p class="mb-2">Klik tombol <strong>"Rapor"</strong> pada nama santri. Sistem secara instan mengompilasi mutaba'ah Tahfidz Qur'an, persentase sholat 5 waktu, buku saku pelanggaran/prestasi, serta kolom tanda tangan Pengasuh, Musyrif, dan Orang Tua.</p>
            </div>
        </div>
    </div>

    <!-- Section 2: Bendahara -->
    <div id="bendahara" class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 space-y-4">
        <div class="flex items-center space-x-3 border-b border-slate-100 pb-4">
            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-lg font-black">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">B. Panduan Bagian Keuangan (Bendahara)</h2>
                <p class="text-xs text-slate-500">Penagihan E-SPP, Pengingat WhatsApp, Top-Up Dompet, dan Laporan Buku Kas.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-slate-600 leading-relaxed">
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-receipt text-emerald-600"></i>
                    <span>1. Terbitkan SPP Massal & Broadcast WA</span>
                </h3>
                <p class="mb-2">Buka menu <strong>E-SPP & Tagihan</strong> &rarr; Klik <em>"Generate Tagihan Massal"</em> &rarr; Pilih bulan dan kelas target. Tagihan otomatis terbit untuk semua santri.</p>
                <p>Klik tombol hijau <strong>"WA"</strong> pada baris santri untuk mengirimkan pesan pengingat tagihan resmi ke nomor WhatsApp orang tua.</p>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-coins text-amber-600"></i>
                    <span>2. Top-Up Saldo Uang Jajan Santri</span>
                </h3>
                <p class="mb-2">Buka menu <strong>Dompet & Top-Up</strong> &rarr; Klik <em>"+ Top-Up Saldo Dompet"</em>. Pilih nama santri dan masukkan jumlah uang tunai yang disetorkan orang tua.</p>
                <p>Saldo santri langsung bertambah detik itu juga dan siap dibelanjakan di kantin asrama.</p>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 md:col-span-2">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-print text-blue-600"></i>
                    <span>3. Cetak Rekapitulasi Kas & SPP</span>
                </h3>
                <p class="mb-1">Gunakan menu <strong>Cetak Rekap Kas</strong> untuk mencetak buku mutasi kas masuk/keluar harian & bulanan ber-Kop surat resmi.</p>
                <p>Gunakan menu <strong>Cetak Rekap E-SPP</strong> untuk melihat persentase realisasi pembayaran dan daftar tunggakan SPP per kelas.</p>
            </div>
        </div>
    </div>

    <!-- Section 3: Kasir Kantin -->
    <div id="kasir" class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 space-y-4">
        <div class="flex items-center space-x-3 border-b border-slate-100 pb-4">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg font-black">
                <i class="fa-solid fa-cash-register"></i>
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">C. Panduan Kasir Kantin & Koperasi</h2>
                <p class="text-xs text-slate-500">Transaksi Belanja Non-Tunai (Cashless), Pemindai Kamera, & Batas Jajan Harian.</p>
            </div>
        </div>

        <div class="bg-emerald-50 rounded-xl p-4 border border-emerald-200 text-xs text-emerald-900 space-y-2">
            <h3 class="font-bold text-sm">Alur Cepat Melayani Antrean Santri:</h3>
            <ol class="list-decimal list-inside space-y-1">
                <li>Buka menu <strong>Kasir POS (Sentuh)</strong>.</li>
                <li><strong>Identifikasi Santri</strong>: Klik tombol <em>"Kamera"</em> dan arahkan kartu santri ke webcam, ATAU tempelkan kartu ke reader RFID, ATAU ketik NIS santri secara manual.</li>
                <li><strong>Pilih Menu</strong>: Ketuk menu makanan/minuman yang dibeli santri pada katalog layar sentuh.</li>
                <li><strong>Bayar & Input PIN</strong>: Klik tombol hijau <em>"Bayar"</em>. Minta santri menekan 4 angka PIN rahasianya.</li>
                <li><strong>Perlindungan Limit Harian</strong>: Sistem otomatis menolak transaksi jika belanjaan melebihi batas uang jajan harian yang disetel orang tua.</li>
            </ol>
        </div>
    </div>

    <!-- Section 4: Musyrif -->
    <div id="musyrif" class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 space-y-4">
        <div class="flex items-center space-x-3 border-b border-slate-100 pb-4">
            <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center text-lg font-black">
                <i class="fa-solid fa-mosque"></i>
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">D. Panduan Musyrif & Ustadz Asrama</h2>
                <p class="text-xs text-slate-500">Pencatatan Sholat 5 Waktu, Setoran Tahfidz Kilat, Buku Disiplin, dan Surat Izin.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-slate-600 leading-relaxed">
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-person-praying text-teal-600"></i>
                    <span>1. Presensi Sholat 5 Waktu Berjama'ah</span>
                </h3>
                <p class="mb-2">Buka menu <strong>Absensi Sholat Jama'ah</strong> &rarr; Pilih tanggal dan waktu sholat (*Subuh, Dzuhur, Ashar, Maghrib, Isya*).</p>
                <p>Klik tombol <strong>"Semua Hadir"</strong>, lalu ubah santri yang berhalangan menjadi <em>Masbuk, Sakit, Izin,</em> atau <em>Alpa</em> &rarr; Simpan.</p>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-book-quran text-emerald-600"></i>
                    <span>2. Catat Setoran Tahfidz (10 Detik)</span>
                </h3>
                <p class="mb-2">Buka menu <strong>Setoran Tahfidz</strong>. Pilih nama santri, surah awal/akhir, juz, dan predikat (*Mumtaz, Jayyid*).</p>
                <p>Setelah disimpan, pesan rincian hafalan santri otomatis terkirim ke WhatsApp wali santri.</p>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-scale-balanced text-amber-600"></i>
                    <span>3. Buku Saku Disiplin & Prestasi</span>
                </h3>
                <p>Catat pelanggaran atau prestasi santri dengan tombol pintas cepat. Poin otomatis bertambah/berkurang pada rapor santri.</p>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-signature text-rose-600"></i>
                    <span>4. Persetujuan Surat Izin Santri</span>
                </h3>
                <p>Periksa permohonan izin dari orang tua di menu <strong>Approval Perizinan</strong>. Klik <em>"Setujui"</em> untuk menerbitkan surat jalan ber-QR Code.</p>
            </div>
        </div>
    </div>

    <!-- Section 5: Satpam -->
    <div id="satpam" class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 space-y-4">
        <div class="flex items-center space-x-3 border-b border-slate-100 pb-4">
            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-lg font-black">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">E. Panduan Petugas Satpam (Pos Gerbang)</h2>
                <p class="text-xs text-slate-500">Pemeriksaan Surat Jalan, Tap Keluar, Tap Kembali, dan Deteksi Keterlambatan.</p>
            </div>
        </div>

        <div class="bg-rose-50 rounded-xl p-4 border border-rose-200 text-xs text-rose-900 space-y-2">
            <ol class="list-decimal list-inside space-y-1.5">
                <li>Buka menu <strong>Scanner Pos Gerbang</strong>.</li>
                <li>Klik tombol <strong>"Kamera"</strong> dan arahkan kamera ke QR Code surat jalan pada ponsel santri/wali.</li>
                <li><strong>Saat Berangkat Keluar</strong>: Tekan tombol hijau <strong>"TAP KELUAR GERBANG"</strong>. Status santri tercatat sedang di luar kompleks.</li>
                <li><strong>Saat Kembali Masuk</strong>: Pindai kembali QR Code surat jalannya, lalu tekan tombol biru <strong>"TAP KEMBALI ASRAMA"</strong>.</li>
                <li>Jika santri pulang melewati batas waktu jam yang ditentukan, sistem otomatis menandai status <strong>"TERLAMBAT X MENIT"</strong>.</li>
            </ol>
        </div>
    </div>

    <!-- Section 6: Wali Santri -->
    <div id="wali" class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 space-y-4">
        <div class="flex items-center space-x-3 border-b border-slate-100 pb-4">
            <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-lg font-black">
                <i class="fa-solid fa-mobile-screen"></i>
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">F. Panduan Portal Wali Santri (Orang Tua)</h2>
                <p class="text-xs text-slate-500">Akses Mandiri Smartphone: Kontrol Uang Jajan, Bayar SPP, Pantau Sholat & Hafalan.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-slate-600 leading-relaxed">
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-sliders text-purple-600"></i>
                    <span>1. Atur Batas Uang Jajan Anak</span>
                </h3>
                <p>Orang tua dapat menentukan batas maksimal jajan anak per hari (misal `Rp 20.000`). Anak tidak akan bisa jajan melebihi batas ini di kantin.</p>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-credit-card text-emerald-600"></i>
                    <span>2. Bayar SPP Instan (QRIS / Transfer)</span>
                </h3>
                <p>Klik tombol <em>"Bayar Sekarang"</em> pada tagihan SPP. Cukup pindai kode QRIS dengan m-banking/e-wallet Anda. Status langsung Lunas otomatis.</p>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-chart-pie text-teal-600"></i>
                    <span>3. Pantau Hafalan & Sholat Fardhu</span>
                </h3>
                <p>Lihat ayat hafalan terakhir, nilai kelancaran dari ustadz pembina, serta presensi sholat 5 waktu ananda setiap harinya.</p>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                <h3 class="font-bold text-slate-800 text-sm mb-2 flex items-center space-x-1.5">
                    <i class="fa-solid fa-file-signature text-rose-600"></i>
                    <span>4. Ajukan Izin Santri dari Rumah</span>
                </h3>
                <p>Ajukan izin pulang atau berobat lewat tombol formulir izin di ponsel. Setelah disetujui, QR Code surat jalan otomatis muncul di layar HP.</p>
            </div>
        </div>
    </div>

</div>
@endsection
