<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kelas;
use App\Models\PelanggaranPrestasi;
use App\Models\Pesantren;
use App\Models\Santri;
use App\Models\SppBill;
use App\Models\SppTarif;
use App\Models\TahfidzRecord;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SimpesPhase3Test extends TestCase
{
    use RefreshDatabase;

    protected Pesantren $pesantren;
    protected User $superAdmin;
    protected User $musyrif;
    protected User $bendahara;
    protected Santri $santri;
    protected Kelas $kelas;
    protected Kamar $kamar;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup Tenant
        $this->pesantren = Pesantren::firstOrCreate(
            ['slug' => 'fase3-pesantren'],
            [
                'nama' => 'Pesantren Fase 3 Test',
                'subdomain' => 'fase3',
                'status' => 'active',
            ]
        );

        app()->instance('current_pesantren_id', $this->pesantren->id);

        // 2. Setup Persona Users
        $this->superAdmin = User::create([
            'pesantren_id' => $this->pesantren->id,
            'name' => 'Admin Fase 3',
            'email' => 'admin.f3@simpes.id',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        $this->musyrif = User::create([
            'pesantren_id' => $this->pesantren->id,
            'name' => 'Musyrif Fase 3',
            'email' => 'musyrif.f3@simpes.id',
            'password' => Hash::make('password'),
            'role' => 'musyrif',
        ]);

        $this->bendahara = User::create([
            'pesantren_id' => $this->pesantren->id,
            'name' => 'Bendahara Fase 3',
            'email' => 'bendahara.f3@simpes.id',
            'password' => Hash::make('password'),
            'role' => 'bendahara',
        ]);

        // 3. Classes and Dorms
        $this->kelas = Kelas::create([
            'pesantren_id' => $this->pesantren->id,
            'nama' => '11-IPA-A',
            'tingkat' => 'SMA',
        ]);

        $this->kamar = Kamar::create([
            'pesantren_id' => $this->pesantren->id,
            'nama' => 'Umar Bin Khattab 01',
            'gedung' => 'Gedung B',
            'kapasitas' => 15,
        ]);

        $this->santri = Santri::create([
            'pesantren_id' => $this->pesantren->id,
            'nis' => 'NIS-F3-001',
            'nama' => 'Zaid Bin Tsabit',
            'jenis_kelamin' => 'L',
            'kelas_id' => $this->kelas->id,
            'kamar_id' => $this->kamar->id,
            'nama_wali' => 'Bpk. Zaid',
            'no_wa_wali' => '081288887777',
            'daily_spending_limit' => 30000,
            'rfid_card_id' => 'RFID-F3-001',
            'status' => 'aktif',
        ]);

        Wallet::create([
            'pesantren_id' => $this->pesantren->id,
            'santri_id' => $this->santri->id,
            'current_balance' => 150000,
            'status' => 'active',
            'pin_hash' => Hash::make('1234'),
        ]);
    }

    /**
     * Test 1: Musyrif can record pelanggaran & prestasi and view in Buku Saku.
     */
    public function test_musyrif_can_record_pelanggaran_and_prestasi(): void
    {
        $this->actingAs($this->musyrif);

        // A. View Buku Saku page
        $viewResponse = $this->get(route('musyrif.kedisiplinan'));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Buku Saku Disiplin');

        // B. Store a Pelanggaran record (-10 points)
        $pelanggaranResponse = $this->post(route('musyrif.kedisiplinan.store'), [
            'santri_id' => $this->santri->id,
            'kategori' => 'pelanggaran',
            'nama_kegiatan' => 'Terlambat Masuk Jam Belajar',
            'poin' => -10,
            'tindakan_hukuman' => 'Teguran lisan & mencatat materi',
            'tanggal' => date('Y-m-d'),
            'catatan' => 'Terlambat 15 menit',
        ]);
        $pelanggaranResponse->assertRedirect(route('musyrif.kedisiplinan'));
        $pelanggaranResponse->assertSessionHas('success');

        $this->assertDatabaseHas('pelanggaran_prestasis', [
            'santri_id' => $this->santri->id,
            'kategori' => 'pelanggaran',
            'nama_kegiatan' => 'Terlambat Masuk Jam Belajar',
            'poin' => -10,
        ]);

        // C. Store a Prestasi record (+25 points)
        $prestasiResponse = $this->post(route('musyrif.kedisiplinan.store'), [
            'santri_id' => $this->santri->id,
            'kategori' => 'prestasi',
            'nama_kegiatan' => 'Juara 1 Tahfidz 5 Juz',
            'poin' => 25,
            'tindakan_hukuman' => 'Piagam Penghargaan & Beasiswa',
            'tanggal' => date('Y-m-d'),
            'catatan' => 'Lancar mumtaz',
        ]);
        $prestasiResponse->assertRedirect(route('musyrif.kedisiplinan'));
        $prestasiResponse->assertSessionHas('success');

        $this->assertDatabaseHas('pelanggaran_prestasis', [
            'santri_id' => $this->santri->id,
            'kategori' => 'prestasi',
            'nama_kegiatan' => 'Juara 1 Tahfidz 5 Juz',
            'poin' => 25,
        ]);

        // D. Verify in Parent Portal: Net score should be (-10 + 25 = +15)
        $this->actingAs($this->superAdmin);
        $portalResponse = $this->get(route('portal.index', ['santri_id' => $this->santri->id]));
        $portalResponse->assertStatus(200);
        $portalResponse->assertSee('+15 Poin');
        $portalResponse->assertSee('Juara 1 Tahfidz 5 Juz');
        $portalResponse->assertSee('Terlambat Masuk Jam Belajar');
    }

    /**
     * Test 2: PWA Web App Manifest is available and properly configured.
     */
    public function test_pwa_manifest_is_accessible(): void
    {
        $manifestPath = public_path('manifest.json');
        $this->assertFileExists($manifestPath);

        $json = json_decode(file_get_contents($manifestPath), true);
        $this->assertIsArray($json);
        $this->assertEquals('SIMPES', $json['short_name']);
        $this->assertEquals('standalone', $json['display']);
        $this->assertNotEmpty($json['shortcuts']);
    }

    /**
     * Test 3: Financial reports and comprehensive student report render successfully.
     */
    public function test_financial_and_student_reports_render(): void
    {
        // A. Setup test data for reports
        WalletTransaction::create([
            'pesantren_id' => $this->pesantren->id,
            'santri_id' => $this->santri->id,
            'wallet_id' => $this->santri->wallet->id,
            'creator_id' => $this->bendahara->id,
            'type' => 'credit',
            'category' => 'topup',
            'amount' => 100000,
            'balance_before' => 50000,
            'balance_after' => 150000,
            'reference_no' => 'TOPUP-F3-01',
            'payment_status' => 'success',
            'description' => 'Topup tunai wali santri',
        ]);

        $tarif = SppTarif::create([
            'pesantren_id' => $this->pesantren->id,
            'nama_pos' => 'SPP Bulanan F3',
            'tipe' => 'bulanan',
            'nominal' => 400000,
            'tahun_ajaran' => '2026/2027',
        ]);

        SppBill::create([
            'pesantren_id' => $this->pesantren->id,
            'santri_id' => $this->santri->id,
            'spp_tarif_id' => $tarif->id,
            'kode_tagihan' => 'INV-F3-001',
            'periode_bulan' => 11,
            'periode_tahun' => 2026,
            'nominal_tagihan' => 400000,
            'nominal_terbayar' => 400000,
            'due_date' => now()->addDays(7),
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => 'Midtrans (QRIS)',
        ]);

        TahfidzRecord::create([
            'pesantren_id' => $this->pesantren->id,
            'santri_id' => $this->santri->id,
            'musyrif_id' => $this->musyrif->id,
            'tanggal' => date('Y-m-d'),
            'jenis' => 'ziyadah',
            'juz' => 30,
            'surah_mulai' => 'An-Naba\'',
            'ayat_mulai' => 1,
            'surah_selesai' => 'An-Nazi\'at',
            'ayat_selesai' => 46,
            'total_halaman' => 3.5,
            'predikat' => 'mumtaz',
            'catatan' => 'Sangat lancar tajwid makhraj bagus',
        ]);

        // B. Bendahara visits Laporan Kas
        $this->actingAs($this->bendahara);
        $kasResponse = $this->get(route('keuangan.laporan.kas'));
        $kasResponse->assertStatus(200);
        $kasResponse->assertSee('LAPORAN BUKU KAS');
        $kasResponse->assertSee('TOPUP-F3-01');

        // C. Bendahara visits Laporan SPP
        $sppResponse = $this->get(route('keuangan.laporan.spp', ['tahun' => 2026]));
        $sppResponse->assertStatus(200);
        $sppResponse->assertSee('LAPORAN REALISASI PEMBAYARAN E-SPP');
        $sppResponse->assertSee('INV-F3-001');

        // D. Admin visits Cetak Rapor Santri
        $this->actingAs($this->superAdmin);
        $raporResponse = $this->get(route('admin.santri.rapor', $this->santri->id));
        $raporResponse->assertStatus(200);
        $raporResponse->assertSee('LEMBAR RAPOR PERKEMBANGAN SANTRI TERPADU');
        $raporResponse->assertSee('Zaid Bin Tsabit');
        $raporResponse->assertSee('Total Hafalan: 3.5 Halaman');
    }
}
