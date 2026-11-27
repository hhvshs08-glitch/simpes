<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\CanteenSale;
use App\Models\CanteenSaleItem;
use App\Models\Kamar;
use App\Models\Kelas;
use App\Models\PelanggaranPrestasi;
use App\Models\Perizinan;
use App\Models\Pesantren;
use App\Models\Santri;
use App\Models\SppBill;
use App\Models\SppTarif;
use App\Models\TahfidzRecord;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Pesantren Tenant Utama
        $pesantren = Pesantren::create([
            'nama' => 'Pondok Pesantren Modern Al-Ikhlas',
            'slug' => 'al-ikhlas',
            'subdomain' => 'alikhlas',
            'alamat' => 'Jl. Pesantren Luhur No. 99, Kebayoran Baru, Jakarta Selatan',
            'telepon' => '021-7890123',
            'email' => 'info@alikhlas.sch.id',
            'logo' => null,
            'midtrans_server_key' => 'SB-Mid-server-TESTKEY123',
            'midtrans_client_key' => 'SB-Mid-client-TESTKEY123',
            'midtrans_is_production' => false,
            'wa_provider' => 'fonnte',
            'wa_api_key' => 'mock-fonnte-token-12345',
            'wa_sender_number' => '081234567890',
            'status' => 'active',
            'settings' => [
                'default_daily_limit' => 25000,
                'gate_late_grace_period_minutes' => 15,
            ],
        ]);

        app()->instance('current_pesantren_id', $pesantren->id);

        // 2. Akun 6 Role (RBAC)
        $superAdmin = User::create([
            'pesantren_id' => $pesantren->id,
            'name' => 'K.H. Abdullah Sholeh (Pengasuh)',
            'email' => 'admin@alikhlas.sch.id',
            'phone' => '08111000001',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $bendahara = User::create([
            'pesantren_id' => $pesantren->id,
            'name' => 'Ustadzah Siti Aminah, S.E. (Bendahara)',
            'email' => 'bendahara@alikhlas.sch.id',
            'phone' => '08111000002',
            'password' => Hash::make('password'),
            'role' => 'bendahara',
            'status' => 'active',
        ]);

        $kasir = User::create([
            'pesantren_id' => $pesantren->id,
            'name' => 'Pak Joko Santoso (Kasir Kantin)',
            'email' => 'kasir@alikhlas.sch.id',
            'phone' => '08111000003',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'status' => 'active',
        ]);

        $musyrif = User::create([
            'pesantren_id' => $pesantren->id,
            'name' => 'Ustadz Ahmad Al-Hafidz (Musyrif)',
            'email' => 'musyrif@alikhlas.sch.id',
            'phone' => '08111000004',
            'password' => Hash::make('password'),
            'role' => 'musyrif',
            'status' => 'active',
        ]);

        $satpam = User::create([
            'pesantren_id' => $pesantren->id,
            'name' => 'Pak Bambang Setyadi (Satpam Gerbang)',
            'email' => 'satpam@alikhlas.sch.id',
            'phone' => '08111000005',
            'password' => Hash::make('password'),
            'role' => 'satpam',
            'status' => 'active',
        ]);

        $wali = User::create([
            'pesantren_id' => $pesantren->id,
            'name' => 'Bapak Rahmat Hidayat (Wali Santri)',
            'email' => 'wali@alikhlas.sch.id',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'role' => 'wali_santri',
            'status' => 'active',
        ]);

        // 3. Master Data Kelas & Kamar
        $kelas7A = Kelas::create([
            'pesantren_id' => $pesantren->id,
            'nama' => '7A - Tahfidz Unggulan',
            'tingkat' => 'SMP / MTs',
            'wali_kelas_id' => $musyrif->id,
        ]);

        $kelas8A = Kelas::create([
            'pesantren_id' => $pesantren->id,
            'nama' => '8A - Bahasa & Kitab',
            'tingkat' => 'SMP / MTs',
            'wali_kelas_id' => $musyrif->id,
        ]);

        $kamar1 = Kamar::create([
            'pesantren_id' => $pesantren->id,
            'nama' => 'Asrama Abu Bakar 01',
            'gedung' => 'Gedung A (Putra)',
            'kapasitas' => 20,
            'musyrif_id' => $musyrif->id,
        ]);

        $kamar2 = Kamar::create([
            'pesantren_id' => $pesantren->id,
            'nama' => 'Asrama Umar bin Khattab 02',
            'gedung' => 'Gedung A (Putra)',
            'kapasitas' => 20,
            'musyrif_id' => $musyrif->id,
        ]);

        // 4. Data Santri
        $santri1 = Santri::create([
            'pesantren_id' => $pesantren->id,
            'nis' => '2026001',
            'nisn' => '0089123456',
            'nama' => 'Ahmad Fauzi Hidayat',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2012-05-14',
            'kelas_id' => $kelas7A->id,
            'kamar_id' => $kamar1->id,
            'foto' => null,
            'status' => 'aktif',
            'rfid_card_id' => 'RFID-001',
            'qr_code_token' => 'CARD-ALIKHLAS-2026001',
            'pin_hash' => Hash::make('1234'), // PIN 1234
            'daily_spending_limit' => 30000.00,
            'wali_user_id' => $wali->id,
            'nama_wali' => 'Bapak Rahmat Hidayat',
            'no_wa_wali' => '081234567890',
            'hubungan_wali' => 'ayah',
        ]);

        $santri2 = Santri::create([
            'pesantren_id' => $pesantren->id,
            'nis' => '2026002',
            'nisn' => '0089123457',
            'nama' => 'Muhammad Rizky Pratama',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2011-08-20',
            'kelas_id' => $kelas7A->id,
            'kamar_id' => $kamar1->id,
            'foto' => null,
            'status' => 'aktif',
            'rfid_card_id' => 'RFID-002',
            'qr_code_token' => 'CARD-ALIKHLAS-2026002',
            'pin_hash' => Hash::make('1234'),
            'daily_spending_limit' => 25000.00,
            'wali_user_id' => null,
            'nama_wali' => 'Ibu Nurhayati',
            'no_wa_wali' => '081298765432',
            'hubungan_wali' => 'ibu',
        ]);

        $santri3 = Santri::create([
            'pesantren_id' => $pesantren->id,
            'nis' => '2026003',
            'nisn' => '0089123458',
            'nama' => 'Zaid bin Tsabit Al-Farisi',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Surabaya',
            'tanggal_lahir' => '2012-01-10',
            'kelas_id' => $kelas8A->id,
            'kamar_id' => $kamar2->id,
            'foto' => null,
            'status' => 'aktif',
            'rfid_card_id' => 'RFID-003',
            'qr_code_token' => 'CARD-ALIKHLAS-2026003',
            'pin_hash' => Hash::make('1234'),
            'daily_spending_limit' => 20000.00,
            'wali_user_id' => null,
            'nama_wali' => 'Bapak Farisi',
            'no_wa_wali' => '081345678901',
            'hubungan_wali' => 'ayah',
        ]);

        // 5. Dompet & Ledger Transaksi
        $wallet1 = Wallet::create([
            'pesantren_id' => $pesantren->id,
            'santri_id' => $santri1->id,
            'current_balance' => 140000.00,
            'status' => 'active',
        ]);

        $wallet2 = Wallet::create([
            'pesantren_id' => $pesantren->id,
            'santri_id' => $santri2->id,
            'current_balance' => 85000.00,
            'status' => 'active',
        ]);

        $wallet3 = Wallet::create([
            'pesantren_id' => $pesantren->id,
            'santri_id' => $santri3->id,
            'current_balance' => 50000.00,
            'status' => 'active',
        ]);

        // Catat transaksi ledger awal untuk Santri 1
        $topupTrx = WalletTransaction::create([
            'pesantren_id' => $pesantren->id,
            'wallet_id' => $wallet1->id,
            'santri_id' => $santri1->id,
            'reference_no' => 'TOP-20261120-0001',
            'type' => 'credit',
            'category' => 'topup',
            'amount' => 150000.00,
            'balance_before' => 0.00,
            'balance_after' => 150000.00,
            'description' => 'Top-up saldo jajan via Midtrans QRIS',
            'payment_method' => 'midtrans_qris',
            'payment_status' => 'success',
            'created_by' => $bendahara->id,
        ]);

        $canteenTrx = WalletTransaction::create([
            'pesantren_id' => $pesantren->id,
            'wallet_id' => $wallet1->id,
            'santri_id' => $santri1->id,
            'reference_no' => 'POS-20261125-0012',
            'type' => 'debit',
            'category' => 'canteen',
            'amount' => 10000.00,
            'balance_before' => 150000.00,
            'balance_after' => 140000.00,
            'description' => 'Belanja Kantin Santri an. Ahmad Fauzi',
            'payment_method' => 'wallet_deduction',
            'payment_status' => 'success',
            'created_by' => $kasir->id,
        ]);

        $sale = CanteenSale::create([
            'pesantren_id' => $pesantren->id,
            'invoice_no' => 'INV-20261125-001',
            'kasir_id' => $kasir->id,
            'santri_id' => $santri1->id,
            'wallet_transaction_id' => $canteenTrx->id,
            'total_amount' => 10000.00,
            'status' => 'paid',
        ]);

        CanteenSaleItem::create([
            'canteen_sale_id' => $sale->id,
            'item_name' => 'Susu UHT Cokelat & Roti Bakar',
            'qty' => 1,
            'unit_price' => 10000.00,
            'subtotal' => 10000.00,
        ]);

        // 6. SPP Tarif & Tagihan
        $tarifSpp = SppTarif::create([
            'pesantren_id' => $pesantren->id,
            'nama_pos' => 'SPP & Uang Makan Santri Reguler',
            'tingkat' => 'SMP / MTs',
            'nominal' => 750000.00,
        ]);

        // Tagihan bulan lalu (Lunas)
        SppBill::create([
            'pesantren_id' => $pesantren->id,
            'santri_id' => $santri1->id,
            'spp_tarif_id' => $tarifSpp->id,
            'kode_tagihan' => 'SPP-202610-0001',
            'periode_bulan' => 10,
            'periode_tahun' => 2026,
            'nominal_tagihan' => 750000.00,
            'nominal_terbayar' => 750000.00,
            'status' => 'paid',
            'due_date' => '2026-10-10',
            'paid_at' => '2026-10-05 09:30:00',
            'payment_method' => 'Midtrans VA BCA',
        ]);

        // Tagihan bulan ini (Belum Lunas)
        SppBill::create([
            'pesantren_id' => $pesantren->id,
            'santri_id' => $santri1->id,
            'spp_tarif_id' => $tarifSpp->id,
            'kode_tagihan' => 'SPP-202611-0001',
            'periode_bulan' => 11,
            'periode_tahun' => 2026,
            'nominal_tagihan' => 750000.00,
            'nominal_terbayar' => 0.00,
            'status' => 'unpaid',
            'due_date' => '2026-11-10',
        ]);

        // Tagihan Santri 2
        SppBill::create([
            'pesantren_id' => $pesantren->id,
            'santri_id' => $santri2->id,
            'spp_tarif_id' => $tarifSpp->id,
            'kode_tagihan' => 'SPP-202611-0002',
            'periode_bulan' => 11,
            'periode_tahun' => 2026,
            'nominal_tagihan' => 750000.00,
            'nominal_terbayar' => 0.00,
            'status' => 'unpaid',
            'due_date' => '2026-11-10',
        ]);

        // 7. Catatan Setoran Tahfidz
        TahfidzRecord::create([
            'pesantren_id' => $pesantren->id,
            'santri_id' => $santri1->id,
            'musyrif_id' => $musyrif->id,
            'tanggal' => '2026-11-24',
            'jenis' => 'ziyadah',
            'surah_mulai' => 'An-Naba',
            'ayat_mulai' => 1,
            'surah_selesai' => 'An-Naba',
            'ayat_selesai' => 40,
            'juz' => 30,
            'total_halaman' => 2.00,
            'predikat' => 'mumtaz',
            'catatan' => 'Makharijul huruf sangat fasih, tajwid mantap.',
        ]);

        TahfidzRecord::create([
            'pesantren_id' => $pesantren->id,
            'santri_id' => $santri1->id,
            'musyrif_id' => $musyrif->id,
            'tanggal' => '2026-11-25',
            'jenis' => 'ziyadah',
            'surah_mulai' => 'An-Nazi\'at',
            'ayat_mulai' => 1,
            'surah_selesai' => 'An-Nazi\'at',
            'ayat_selesai' => 26,
            'juz' => 30,
            'total_halaman' => 1.00,
            'predikat' => 'jayyid_jiddan',
            'catatan' => 'Lancarr, perhatikan mad jaiz munfashil di ayat 15.',
        ]);

        TahfidzRecord::create([
            'pesantren_id' => $pesantren->id,
            'santri_id' => $santri1->id,
            'musyrif_id' => $musyrif->id,
            'tanggal' => '2026-11-26',
            'jenis' => 'murojaah',
            'surah_mulai' => 'An-Naba',
            'ayat_mulai' => 1,
            'surah_selesai' => 'An-Nazi\'at',
            'ayat_selesai' => 46,
            'juz' => 30,
            'total_halaman' => 3.50,
            'predikat' => 'mumtaz',
            'catatan' => 'Murojaah juz 30 lancar tanpa cela.',
        ]);

        // 8. Pelanggaran & Prestasi
        PelanggaranPrestasi::create([
            'pesantren_id' => $pesantren->id,
            'santri_id' => $santri1->id,
            'pencatat_id' => $musyrif->id,
            'kategori' => 'prestasi',
            'nama_kegiatan' => 'Juara 1 Musabaqah Hifdzil Qur\'an (MHQ) Tingkat Kabupaten',
            'poin' => 50,
            'tindakan_hukuman' => null,
            'tanggal' => '2026-11-15',
            'catatan' => 'Mendapatkan piala dan sertifikat penghargaan bupati.',
        ]);

        // 9. Data E-Perizinan & Surat Jalan
        // Izin 1: Disetujui dan sedang di luar kompleks (Status: berjalan, siap scan kembali)
        Perizinan::create([
            'pesantren_id' => $pesantren->id,
            'santri_id' => $santri1->id,
            'diajukan_oleh' => $wali->id,
            'nomor_surat' => 'SJ-202611-001',
            'qr_token' => 'PASS-ALIKHLAS-SJ001',
            'kategori' => 'keluar_kompleks',
            'alasan' => 'Periksa gigi ke dokter spesialis didampingi orang tua',
            'tgl_mulai_rencana' => now()->subHours(2),
            'tgl_kembali_rencana' => now()->addHours(3),
            'status' => 'berjalan',
            'disetujui_oleh' => $musyrif->id,
            'tgl_disetujui' => now()->subHours(3),
            'satpam_keluar_id' => $satpam->id,
            'waktu_keluar_aktual' => now()->subHours(2),
            'catatan_satpam' => 'Santri keluar dijemput ayah kandung.',
        ]);

        // Izin 2: Masih pending approval ustadz
        Perizinan::create([
            'pesantren_id' => $pesantren->id,
            'santri_id' => $santri2->id,
            'diajukan_oleh' => $superAdmin->id,
            'nomor_surat' => 'SJ-202611-002',
            'qr_token' => 'PASS-ALIKHLAS-SJ002',
            'kategori' => 'pulang',
            'alasan' => 'Acara pernikahan kakak kandung di Bandung',
            'tgl_mulai_rencana' => now()->addDays(2),
            'tgl_kembali_rencana' => now()->addDays(4),
            'status' => 'pending',
        ]);

        // 10. Audit Log
        AuditLog::create([
            'pesantren_id' => $pesantren->id,
            'user_id' => $superAdmin->id,
            'action' => 'system.seed',
            'auditable_type' => Pesantren::class,
            'auditable_id' => $pesantren->id,
            'old_values' => null,
            'new_values' => ['status' => 'ready'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'SystemSeeder',
            'created_at' => now(),
        ]);
    }
}
