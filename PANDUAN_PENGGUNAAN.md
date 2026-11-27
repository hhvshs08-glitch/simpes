# BUKU PANDUAN PENGOPERASIAN APLIKASI (SOP PENGGUNA)
## SIMPES (Sistem Informasi Manajemen Pesantren Terpadu)
*Pedoman Praktis Penggunaan Sistem untuk Pengasuh, Pengelola, Ustadz, dan Orang Tua Santri*

---

## 📌 DAFTAR ISI
1. [Pengantar & Akses Sistem](#1-pengantar--akses-sistem)
2. [Hak Akses Pengguna (Peran & Wewenang)](#2-hak-akses-pengguna-peran--wewenang)
3. [Panduan Operasional Per Bagian](#3-panduan-operasional-per-bagian)
   - [A. Pengasuh & Pimpinan Pesantren (Super Admin)](#a-pengasuh--pimpinan-pesantren-super-admin)
   - [B. Bagian Keuangan (Bendahara)](#b-bagian-keuangan-bendahara)
   - [C. Petugas Kasir Kantin & Koperasi](#c-petugas-kasir-kantin--koperasi)
   - [D. Musyrif & Ustadz Pembina Asrama](#d-musyrif--ustadz-pembina-asrama)
   - [E. Petugas Keamanan Pos Gerbang (Satpam)](#e-petugas-keamanan-pos-gerbang-satpam)
   - [F. Wali Santri (Orang Tua)](#f-wali-santri-orang-tua)
4. [Petunjuk Penggunaan Kamera & Pemindai QR](#4-petunjuk-penggunaan-kamera--pemindai-qr)
5. [Tanya Jawab Penggunaan Sehari-hari (FAQ)](#5-tanya-jawab-penggunaan-sehari-hari-faq)

---

## 1. PENGANTAR & AKSES SISTEM

**SIMPES** adalah aplikasi manajemen pesantren terpadu berbasis web yang dirancang untuk mempermudah pelayanan operasional, transparansi keuangan, pemantauan hafalan Al-Qur'an, kedisiplinan ibadah, serta keamanan santri.

### Cara Membuka Aplikasi
1. Buka peramban internet (*Google Chrome, Safari, Mozilla Firefox,* atau *Microsoft Edge*) pada komputer, laptop, tablet, atau smartphone Anda.
2. Ketikkan alamat tautan resmi sistem pesantren yang telah diberikan oleh pihak pengelola.
3. Anda akan diarahkan ke halaman login utama SIMPES.

### Menambahkan Aplikasi ke Layar Ponsel (PWA)
Bagi Ustadz, Kasir, Satpam, dan Orang Tua Santri, aplikasi ini dapat diinstal di smartphone tanpa perlu mengunduh dari toko aplikasi:
* **Pada HP Android (Chrome)**: Buka tautan sistem &rarr; Ketuk ikon titik tiga di pojok kanan atas &rarr; Pilih **"Tambahkan ke Layar Utama" (Add to Home screen)**.
* **Pada iPhone / iPad (Safari)**: Buka tautan sistem &rarr; Ketuk tombol **Bagikan (Share)** &rarr; Pilih **"Tambah ke Layar Utama" (Add to Home Screen)**.

---

## 2. HAK AKSES PENGGUNA (PERAN & WEWENANG)

Setiap pengguna memiliki akun dan wewenang khusus sesuai tugas masing-masing:

| No | Peran / Jabatan | Halaman Awal | Tugas Utama |
|:---:|---|---|---|
| 1 | **Pengasuh / Pimpinan** | `/admin/dashboard` | Memantau seluruh aktivitas, data santri, cetak kartu, dan rapor santri. |
| 2 | **Bendahara Keuangan** | `/keuangan/dashboard` | Penagihan SPP, broadcast WA tagihan, kas dompet santri, dan laporan buku kas. |
| 3 | **Kasir Kantin & Koperasi** | `/pos` | Melayani transaksi belanja non-tunai (cashless), scan kartu, dan cek limit harian. |
| 4 | **Musyrif / Ustadz Asrama** | `/musyrif/sholat` | Pencatatan sholat berjama'ah, setoran tahfidz, buku saku disiplin, & persetujuan izin. |
| 5 | **Satpam Pos Gerbang** | `/gate` | Pemindaian surat jalan santri saat keluar & kembali ke kompleks pesantren. |
| 6 | **Wali Santri (Orang Tua)** | `/portal` | Cek saldo jajan anak, atur batas belanja harian, bayar SPP online, & pantau hafalan. |

---

## 3. PANDUAN OPERASIONAL PER BAGIAN

---

### A. PENGASUH & PIMPINAN PESANTREN (SUPER ADMIN)

#### 1. Memantau Dashboard Utama
* Setelah masuk ke sistem, Anda akan melihat ringkasan menyeluruh:
  * Jumlah seluruh santri aktif.
  * Total saldo uang saku santri di dalam sistem.
  * Realisasi persentase SPP bulan berjalan.
  * Jumlah santri yang sedang berizin di luar kompleks pesantren saat ini.

#### 2. Menambah Santri Baru
1. Masuk ke menu **Master Data Santri** di panel samping.
2. Klik tombol **"+ Tambah Santri Baru"**.
3. Lengkapi formulir pendaftaran:
   - **Data Pribadi**: Nama Santri, NIS (Nomor Induk Santri), Kelas, dan Kamar/Asrama.
   - **Data Orang Tua**: Nama Wali Santri dan Nomor WhatsApp aktif (format `0812...`).
   - **Pengaturan Dompet**: Limit belanja jajan harian anak (misal: `Rp 25.000`) dan 4 digit PIN dompet santri.
4. Klik **"Simpan Data Santri"**.

#### 3. Memasukkan Data Santri Massal (Import Excel / CSV)
1. Buka menu **Master Data Santri** &rarr; Klik tombol **"Import CSV Santri"**.
2. Klik tautan **"Unduh Format CSV"** untuk mendapatkan berkas contoh.
3. Buka berkas contoh tersebut di Microsoft Excel, isi data santri-santri Anda sesuai kolom yang tersedia, lalu pilih *Save As* dengan format **CSV (.csv)**.
4. Klik tombol **"Pilih Berkas"**, pilih file yang sudah diisi, lalu klik **"Unggah & Proses Data"**. Seluruh santri, kelas, dan dompet otomatis dibuatkan oleh sistem.

#### 4. Mencetak Kartu Santri Digital (Smartcard ID Card)
1. Pada tabel santri, temukan nama santri yang diinginkan, lalu klik tombol **"Kartu"**.
2. Sistem akan menampilkan desain kartu resmi ukuran standar ID Card yang memuat:
   - Foto Santri.
   - Nomor Induk Santri (NIS) & Barcode.
   - QR Code verifikasi unik.
   - Asrama dan nomor kartu RFID.
3. Klik tombol **"Cetak Kartu Santri"** untuk mencetak langsung ke kertas PVC ID Card.

#### 5. Mencetak Lembar Rapor Perkembangan Terpadu Santri
1. Pada tabel santri, klik tombol **"Rapor"**.
2. Sistem akan menyusun laporan komprehensif ukuran kertas A4 siap cetak yang berisi:
   - Profil santri dan asrama binaan.
   - Ringkasan mutaba'ah hafalan Al-Qur'an (total juz & riwayat setoran terakhir).
   - Rekapitulasi absensi sholat fardhu berjama'ah 5 waktu.
   - Buku saku catatan kedisiplinan dan capaian prestasi beserta akumulasi poin.
   - Kolom tanda tangan resmi Pengasuh Pesantren, Musyrif Pembina, dan Orang Tua Santri.
3. Klik tombol **"Cetak / Simpan PDF Rapor"**.

---

### B. BAGIAN KEUANGAN (BENDAHARA)

#### 1. Menerbitkan Tagihan E-SPP Massal Bulanan
1. Buka menu **E-SPP & Tagihan**.
2. Klik tombol **"Generate Tagihan Massal"**.
3. Pilih Tahun Pelajaran, Bulan Tagihan (contoh: *November 2026*), Pos Tarif, dan Tingkat Kelas target.
4. Klik **"Generate Sekarang"**. Seluruh santri di kelas tersebut otomatis menerima lembar tagihan resmi di sistem.

#### 2. Mengirim Pengingat Tagihan SPP via WhatsApp
1. Pada daftar tagihan yang berstatus **"BELUM LUNAS"**, klik tombol hijau berlogo WhatsApp **"WA"**.
2. Sistem secara otomatis menyiapkan dan mengirimkan pesan rincian tagihan beserta tata cara pembayaran ke nomor WhatsApp wali santri terkait.

#### 3. Penerimaan Pembayaran Tagihan SPP
* **Otomatis (QRIS / Virtual Account)**: Jika wali santri membayar melalui QRIS atau Virtual Account bank, sistem akan langsung menandai tagihan menjadi **"LUNAS"** tanpa perlu konfirmasi manual.
* **Manual (Tunai di Kantor)**: Jika wali santri membayar tunai di meja bendahara, bendahara cukup membuka baris tagihan lalu mengklik tombol pelunasan. Kuitansi digital otomatis terbit.

#### 4. Pengisian Saldo Uang Jajan (Top-Up Dompet Santri)
1. Buka menu **Dompet & Top-Up**.
2. Klik tombol **"+ Top-Up Saldo Dompet"**.
3. Pilih nama santri, masukkan nominal uang tunai yang disetorkan (contoh: `Rp 100.000`), lalu klik simpan.
4. Saldo santri langsung bertambah seketika dan dapat digunakan belanja di kantin pesantren.

#### 5. Mencetak Laporan Rekapitulasi Kas & SPP
* **Laporan Buku Kas Masuk & Keluar**: Buka menu **Cetak Rekap Kas**, pilih rentang tanggal, lalu klik cetak untuk melihat mutasi setoran uang saku, belanja kantin, dan sisa kas riil.
* **Laporan Realisasi SPP**: Buka menu **Cetak Rekap E-SPP**, pilih bulan dan kelas untuk mengetahui daftar santri yang sudah melunasi dan yang masih memiliki tunggakan.

---

### C. PETUGAS KASIR KANTIN & KOPERASI

Sistem kasir dirancang dengan tombol layar sentuh besar (*touch-friendly*) agar pelayanan antrean santri berlangsung cepat dan tertib.

#### 1. Memulai Transaksi Belanja
1. Buka menu **Kasir POS (Sentuh)**.
2. Identifikasi santri yang berbelanja menggunakan salah satu cara berikut:
   * **Menggunakan Kamera HP / Webcam**: Klik tombol ungu **"Kamera"**, lalu arahkan QR Code pada kartu santri ke depan kamera.
   * **Menggunakan Kartu Tempel (RFID)**: Tempelkan kartu santri ke alat pembaca kartu (reader).
   * **Ketik NIS**: Ketikkan nomor NIS santri pada kolom pencarian lalu klik **"Cari"**.
3. Foto santri, nama, sisa saldo uang jajan, dan sisa limit belanja hari ini akan muncul di layar kasir.

#### 2. Memasukkan Menu Makanan / Barang
1. Ketuk gambar atau nama barang yang dibeli oleh santri pada katalog layar sentuh.
2. Tekan tombol `+` atau `-` untuk mengubah jumlah pesanan.
3. Total biaya belanja akan terhitung otomatis di sisi kanan layar.

#### 3. Pembayaran & Pengecekan PIN Santri
1. Klik tombol hijau besar **"Bayar (Rp ...)"**.
2. Kotak angka PIN 4-digit akan muncul di layar.
3. Minta santri menekan 4 angka PIN rahasianya.
4. Perlindungan otomatis sistem:
   - **Jika PIN salah**: Transaksi dibatalkan demi keamanan uang santri.
   - **Jika Saldo Kurang**: Transaksi ditolak dan sisa saldo ditampilkan.
   - **Jika Melebihi Batas Jajan Harian**: Transaksi ditolak. Sistem mengunci belanja agar jajan anak tidak melebihi batas yang ditentukan orang tuanya.
5. Jika pembayaran berhasil, struk bukti belanja digital langsung diterbitkan.

---

### D. MUSYRIF & USTADZ PEMBINA ASRAMA

#### 1. Mencatat Kehadiran Sholat Fardhu 5 Waktu
1. Buka menu **Absensi Sholat Jama'ah**.
2. Pilih Tanggal hari ini dan Waktu Sholat yang dipresensi (*Subuh, Dzuhur, Ashar, Maghrib,* atau *Isya*).
3. Anda dapat menyaring daftar berdasarkan Asrama atau Kamar binaan Anda.
4. Klik tombol **"Semua Hadir"** jika mayoritas santri hadir di shaf jama'ah.
5. Untuk santri yang terlambat atau berhalangan, cukup ubah status nama yang bersangkutan menjadi:
   - **Masbuk** (terlambat mengikuti imam)
   - **Sakit** (istirahat di kamar/poskestren)
   - **Izin** (sedang ada tugas atau izin keluar)
   - **Alpa** (tidak hadir tanpa keterangan)
6. Klik **"Simpan Presensi Sholat"**.

#### 2. Mencatat Setoran Hafalan Al-Qur'an (Tahfidz Kilat)
Pencatatan didesain sangat ringkas sehingga selesai dalam waktu kurang dari 10 detik per santri:
1. Buka menu **Setoran Tahfidz**.
2. Pada formulir setoran di sisi kiri layar:
   - Pilih nama santri.
   - Pilih jenis: **Ziyadah** (setoran hafalan baru) atau **Muroja'ah** (pengulangan hafalan lama).
   - Masukkan nama Surah dan Ayat awal s/d Surah dan Ayat akhir.
   - Masukkan nomor Juz dan jumlah halaman yang disetorkan.
   - Pilih nilai kelancaran: **Mumtaz (Istimewa/A+)**, **Jayyid Jiddan (Sangat Baik/A)**, atau **Jayyid (Cukup/B)**.
   - Berikan catatan singkat pembina (contoh: *"Tajwid mantap, makhorijul huruf 'ain perlu ditebalkan"*).
3. Klik **"Simpan Setoran Santri"**.
4. Rincian hafalan dan nilai kelancaran otomatis dikirimkan ke WhatsApp orang tua santri.

#### 3. Mencatat Kedisiplinan & Prestasi (Buku Saku Digital)
1. Buka menu **Buku Saku Disiplin**.
2. Gunakan tombol pintas yang sudah tersedia untuk kejadian umum, misalnya:
   - *Terlambat Masuk Kelas (-5 Poin)*
   - *Membawa Barang Terlarang (-25 Poin)*
   - *Juara Lomba Tahfidz / Pidato (+25 Poin)*
   - *Kamar Terbersih & Rapi (+15 Poin)*
3. Atau isi formulir secara manual: pilih nama santri, ketikkan bentuk pelanggaran atau prestasi, bobot skor (+ atau -), serta tindakan sanksi atau penghargaan yang diberikan.
4. Klik simpan. Informasi buku saku ini akan langsung tersambung ke rapor berkala santri.

#### 4. Menyetujui Permohonan Surat Izin Santri
1. Buka menu **Approval Perizinan**.
2. Periksa daftar permohonan yang diajukan oleh wali santri atau santri.
3. Tinjau alasan izin, waktu keberangkatan, dan tanggal rencana kembali ke pondok.
4. Klik tombol hijau **"Setujui & Terbitkan Surat"** untuk menerbitkan surat jalan resmi ber-QR Code, atau klik tombol merah **"Tolak"** jika alasan izin belum dapat diterima.

---

### E. PETUGAS KEAMANAN POS GERBANG (SATPAM)

Petugas keamanan memastikan ketertiban santri yang keluar maupun kembali ke kompleks pesantren.

#### 1. Menyiapkan Pemindai di Pos Gerbang
1. Buka menu **Scanner Pos Gerbang** di komputer, tablet, atau ponsel pos satpam.

#### 2. Saat Santri Hendak Keluar Gerbang (TAP KELUAR)
1. Minta santri atau wali penjemput menunjukkan surat jalan izin di layar ponselnya.
2. Klik tombol ungu **"Kamera"** di layar scanner, lalu arahkan kamera ke QR Code surat jalan (atau ketikkan nomor surat izin pada kotak pencarian).
3. Layar akan menampilkan rincian: Foto Santri, Nama Penjemput, Keperluan Izin, dan Batas Waktu Wajib Kembali ke Pondok.
4. Klik tombol hijau besar **"TAP KELUAR GERBANG"**.
5. Waktu keluar aktual tercatat di sistem, dan status santri resmi menjadi *"Sedang di Luar Kompleks"*.

#### 3. Saat Santri Kembali Masuk ke Pondok (TAP KEMBALI)
1. Saat santri tiba kembali di pos gerbang pesantren, pindai kembali QR Code surat jalannya.
2. Klik tombol biru besar **"TAP KEMBALI ASRAMA"**.
3. **Pengecekan Keterlambatan Otomatis**:
   - Jika santri kembali tepat waktu, sistem mencatat kepulangan dengan tanda sukses hijau.
   - Jika santri kembali melewati batas jam yang telah disetujui, sistem secara otomatis menghitung menit keterlambatannya (contoh: *"TERLAMBAT 45 MENIT"*) dengan tanda peringatan merah sebagai catatan bagi ustadz asrama.

---

### F. WALI SANTRI (ORANG TUA)

Orang tua dapat mendampingi proses belajar ananda dari rumah melalui smartphone.

#### 1. Membuka Portal Mandiri Orang Tua
1. Buka tautan sistem SIMPES pada peramban smartphone Anda.
2. Masuk menggunakan nomor ponsel atau akun wali santri yang terdaftar di pesantren.

#### 2. Mengatur Batas Uang Jajan Harian Anak (Kontrol Orang Tua)
1. Pada halaman depan portal, Anda dapat melihat sisa **Saldo Uang Saku** ananda secara langsung.
2. Pada kotak **"Kontrol Batas Belanja"**, Anda dapat menentukan batas maksimal uang jajan per hari (misalnya: `Rp 20.000 / hari`).
3. Klik **"Simpan Batas"**.
4. Dengan pengaturan ini, anak tidak akan bisa jajan di kantin melebihi batas tersebut meskipun saldo uang sakunya masih banyak, sehingga anak terbiasa berhemat.
5. Anda juga dapat melihat daftar riwayat belanja kantin ananda secara rinci.

#### 3. Memantau Capaian Hafalan Al-Qur'an & Ibadah Sholat
* **Bagian Hafalan Al-Qur'an**: Melihat surah apa yang baru dihafal ananda, jumlah halaman, nilai predikat, dan pesan evaluasi dari ustadz pembina.
* **Bagian Sholat Jama'ah**: Memantau apakah ananda tertib sholat 5 waktu berjama'ah di masjid ataukah terlambat (masbuk).

#### 4. Memantau Buku Saku Kedisiplinan & Prestasi
* Melihat perolehan poin tata tertib ananda, apakah mendapatkan poin prestasi atas keaktifan di pesantren ataukah memiliki poin sanksi.

#### 5. Membayar Tagihan SPP Secara Online
1. Pada daftar tagihan SPP, klik tombol **"Bayar Sekarang"** pada bulan yang belum lunas.
2. Anda dapat memilih metode pembayaran instan:
   - **QRIS**: Cukup pindai kode QR menggunakan aplikasi mobile banking apa saja atau dompet digital (GoPay, OVO, Dana, ShopeePay, LinkAja).
   - **Virtual Account**: Salin nomor rekening Virtual Account bank yang tersedia untuk transfer dari ATM atau mobile banking.
3. Setelah transfer berhasil, sistem langsung mencatat lunas secara otomatis tanpa perlu mengirim bukti transfer ke bendahara.

#### 6. Mengajukan Surat Izin Pulang / Keluar
1. Klik tombol **"Ajukan Izin Santri"**.
2. Pilih keperluan: *Pulang ke Rumah, Periksa Dokter / Berobat, Sambangan Wali, atau Keperluan Khusus*.
3. Tentukan tanggal keberangkatan dan tanggal rencana kepulangan ke asrama.
4. Tuliskan alasan izin dan nama orang yang akan menjemput.
5. Klik **"Kirim Pengajuan Izin"**.
6. Anda dapat memantau status persetujuan dari Musyrif langsung di layar ponsel Anda. Setelah disetujui, QR Code surat jalan akan otomatis muncul untuk ditunjukkan ke satpam di gerbang.

---

## 4. PETUNJUK PENGGUNAAN KAMERA & PEMINDAI QR

Pada menu **Kasir POS** dan **Pos Satpam**, pemindaian dapat dilakukan langsung menggunakan kamera bawaan perangkat (laptop, komputer, tablet, atau smartphone):

1. Klik tombol **"Kamera"** pada layar sistem.
2. Saat pertama kali digunakan, peramban akan menampilkan jendela izin:
   > *"Situs ini meminta izin untuk menggunakan kamera Anda"*
3. Klik tombol **"Izinkan" (Allow)**.
4. Arahkan kartu santri atau ponsel wali ke sorotan kamera.
5. Sistem akan membaca kode secara otomatis dalam hitungan detik tanpa perlu menekan tombol apa pun.
6. Untuk menutup kamera, klik tombol **"Tutup Kamera"**.

---

## 5. TANYA JAWAB PENGGUNAAN SEHARI-HARI (FAQ)

**T: Bagaimana jika kartu santri hilang atau tertinggal di asrama?**
> **J:** Santri tetap dapat berbelanja di kantin atau diidentifikasi di pos gerbang. Kasir atau satpam cukup mengetikkan nomor NIS santri secara manual pada kolom pencarian, lalu meminta santri memasukkan PIN keamanannya saat bertransaksi.

**T: Bagaimana jika santri lupa 4 angka PIN dompetnya?**
> **J:** Santri dapat melapor ke bagian Tata Usaha / Super Admin. Pihak admin dapat membuka menu data santri dan memperbarui PIN baru sesuai permintaan santri atau orang tua.

**T: Mengapa kamera pemindai tidak menyala di komputer kasir / satpam?**
> **J:** Pastikan kamera (webcam) sudah terpasang dengan baik pada komputer. Periksa apakah Anda sudah mengklik tombol **"Allow / Izinkan"** pada jendela izin peramban. Jika jendela izin terlewat, klik ikon gembok kecil di sebelah kiri bilah alamat peramban (URL) &rarr; pilih izin kamera &rarr; ubah ke **"Izinkan" (Allow)** &rarr; lalu muat ulang halaman (*Refresh*).

**T: Apakah wali santri yang memiliki ponsel biasa (bukan smartphone) tetap mendapatkan informasi?**
> **J:** Ya. Notifikasi setoran hafalan Al-Qur'an, rincian tagihan SPP, dan pengumuman penting dikirimkan langsung oleh sistem ke nomor WhatsApp wali santri dalam bentuk pesan teks yang mudah dibaca di ponsel mana pun.

**T: Apakah pembayaran SPP lewat transfer bank membutuhkan konfirmasi manual ke bendahara?**
> **J:** Tidak perlu. Jika menggunakan metode pembayaran online (QRIS atau Virtual Account resmi sistem), sistem langsung memverifikasi pembayaran secara otomatis detik itu juga dan status tagihan langsung berubah menjadi Lunas.

---
*Buku panduan ini disusun sebagai standar operasional prosedur resmi pemanfaatan SIMPES bagi seluruh civitas pesantren.*
