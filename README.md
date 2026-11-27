# SIMPES (Sistem Informasi Manajemen Pesantren Terpadu)

> **Platform Multi-Tenant SaaS Modern untuk Digitalisasi Pesantren: Cashless Dompet Santri, E-SPP & Payment Gateway, Akademik Tahfidz, Presensi Sholat 5 Waktu, Buku Saku Kedisiplinan, & E-Perizinan Pos Gerbang.**

[![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3-blue.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-orange.svg)](https://mysql.com)
[![PWA Ready](https://img.shields.io/badge/PWA-Ready-emerald.svg)](public/manifest.json)
[![Tests](https://img.shields.io/badge/PHPUnit-9%20Passed%20(67%20Assertions)-brightgreen.svg)](tests)

---

## 📖 Buku Panduan Penggunaan Lengkap

Dokumentasi dan petunjuk langkah demi langkah per peran pengguna (Role-by-Role User Guide) telah disediakan secara lengkap dalam berkas:
👉 **[PANDUAN_PENGGUNAAN.md](file:///c:/laragon/www/simpes/PANDUAN_PENGGUNAAN.md)**

---

## 🌟 Fitur Utama & Modul Sistem

1. **Arsitektur Multi-Tenant SaaS**:
   - Isolasi data antar-pesantren secara mutlak menggunakan trait `BelongsToPesantren` dan global scope `PesantrenScope`.
2. **Master Data Santri & Cetak ID Card**:
   - Manajemen santri, kelas, asrama, cetak ID Card smart card standar CR80 dengan QR Code & Barcode.
   - Bulk CSV Import & Template Download (`/admin/santri/template`).
   - Cetak Lembar Rapor Perkembangan Terpadu Santri format A4 (`/admin/santri/{id}/rapor`).
3. **Cashless Society (Dompet Santri)**:
   - Sistem buku besar ganda (*double-entry audit ledger*), enkripsi PIN 4-digit Bcrypt, dan kontrol limit belanja harian santri (*daily spending limit*).
   - Locking anti-race condition (`lockForUpdate`).
4. **Kasir POS Kantin & Koperasi**:
   - Antarmuka sentuh katalog makanan/minuman kilat.
   - **Pemindai Kamera In-Browser WebRTC** (`html5-qrcode`) untuk membaca kartu santri langsung dari webcam/HP tanpa alat barcode fisik.
   - Verifikasi PIN keypad sentuh dan struk digital.
5. **E-SPP & Payment Gateway**:
   - Penagihan berkala massal per kelas/angkatan.
   - Tombol kirim pesan pengingat tagihan via WhatsApp (1-klik).
   - **Midtrans Payment Gateway** (QRIS & Virtual Account) via Webhook (`/api/webhook/midtrans`) dan tombol simulator 1-klik.
   - Cetak Rekap Buku Kas & Rekap Realisasi E-SPP.
6. **Pendidikan & Tahfidz Al-Qur'an**:
   - Form kilat pencatatan setoran hafalan (10 detik) Ziyadah/Muroja'ah dengan predikat (*Mumtaz, Jayyid, dll*) dan notifikasi WA otomatis.
7. **Presensi Sholat Fardhu 5 Waktu Asrama**:
   - Pencatatan kehadiran sholat Subuh, Dzuhur, Ashar, Maghrib, Isya dengan filter asrama dan tombol serentak *"Semua Hadir"*.
8. **Buku Saku Kedisiplinan & Prestasi**:
   - Pencatatan poin pelanggaran tata tertib dan prestasi santri dengan akumulasi skor real-time serta notifikasi WA ke wali santri.
9. **E-Perizinan & Keamanan Pos Gerbang**:
   - Alur pengajuan surat jalan izin santri, persetujuan musyrif, pemindai kamera QR surat jalan di pos satpam, *Tap Keluar*, *Tap Kembali*, dan kalkulasi otomatis status keterlambatan (menit).
10. **Portal Khusus Wali Santri (Mobile-First & PWA)**:
    - Akses mandiri orang tua: pantau saldo jajan, atur batas belanja harian anak, pantau hafalan Qur'an, sholat 5 waktu, skor disiplin, bayar SPP online, dan ajukan surat izin.

---

## 🚀 Cara Menjalankan Aplikasi

```powershell
# 1. Masuk ke direktori proyek
cd c:\laragon\www\simpes

# 2. Jalankan server lokal
php artisan serve --port=8000
```

Buka peramban di: **`http://127.0.0.1:8000`**

### Kredensial Demo 1-Klik di Halaman Login:
* **Super Admin**: `admin@alikhlas.sch.id` | Password: `password`
* **Bendahara**: `bendahara@alikhlas.sch.id` | Password: `password`
* **Kasir Kantin**: `kasir@alikhlas.sch.id` | Password: `password`
* **Musyrif**: `musyrif@alikhlas.sch.id` | Password: `password`
* **Satpam**: `satpam@alikhlas.sch.id` | Password: `password`
* **Wali Santri**: `wali@alikhlas.sch.id` | Password: `password`

---

## 🧪 Pengujian Otomatis (PHPUnit)

Jalankan seluruh test suite dengan:
```powershell
php vendor/phpunit/phpunit/phpunit tests/Feature/SimpesCoreTest.php tests/Feature/SimpesPhase2Test.php tests/Feature/SimpesPhase3Test.php
```
*Hasil: 9 Test Cases, 67 Assertions, 0 Failures (100% Passed).*
