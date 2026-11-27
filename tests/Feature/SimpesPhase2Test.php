<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kelas;
use App\Models\Pesantren;
use App\Models\Santri;
use App\Models\SholatAttendance;
use App\Models\SppBill;
use App\Models\SppTarif;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SimpesPhase2Test extends TestCase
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
            ['slug' => 'fase2-pesantren'],
            [
                'nama' => 'Pesantren Fase 2 Test',
                'subdomain' => 'fase2',
                'status' => 'active',
            ]
        );

        app()->instance('current_pesantren_id', $this->pesantren->id);

        // 2. Setup Persona Users
        $this->superAdmin = User::create([
            'pesantren_id' => $this->pesantren->id,
            'name' => 'Admin Fase 2',
            'email' => 'admin.f2@simpes.id',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        $this->musyrif = User::create([
            'pesantren_id' => $this->pesantren->id,
            'name' => 'Musyrif Fase 2',
            'email' => 'musyrif.f2@simpes.id',
            'password' => Hash::make('password'),
            'role' => 'musyrif',
        ]);

        $this->bendahara = User::create([
            'pesantren_id' => $this->pesantren->id,
            'name' => 'Bendahara Fase 2',
            'email' => 'bendahara.f2@simpes.id',
            'password' => Hash::make('password'),
            'role' => 'bendahara',
        ]);

        // 3. Classes and Dorms
        $this->kelas = Kelas::create([
            'pesantren_id' => $this->pesantren->id,
            'nama' => '10-IPA-A',
            'tingkat' => 'SMA',
        ]);

        $this->kamar = Kamar::create([
            'pesantren_id' => $this->pesantren->id,
            'nama' => 'Abu Bakar 01',
            'gedung' => 'Gedung A',
            'kapasitas' => 20,
        ]);

        $this->santri = Santri::create([
            'pesantren_id' => $this->pesantren->id,
            'nis' => 'NIS-F2-001',
            'nama' => 'Muhammad Bilal',
            'jenis_kelamin' => 'L',
            'kelas_id' => $this->kelas->id,
            'kamar_id' => $this->kamar->id,
            'nama_wali' => 'Bpk. Bilal',
            'no_wa_wali' => '081299998888',
            'daily_spending_limit' => 25000,
            'rfid_card_id' => 'RFID-F2-001',
            'status' => 'aktif',
        ]);

        Wallet::create([
            'pesantren_id' => $this->pesantren->id,
            'santri_id' => $this->santri->id,
            'current_balance' => 100000,
            'status' => 'active',
            'pin_hash' => Hash::make('1234'),
        ]);
    }

    /**
     * Test 1: Bulk CSV Santri Template Download and CSV Import.
     */
    public function test_admin_can_download_csv_template_and_import_santris(): void
    {
        $this->actingAs($this->superAdmin);

        // A. Download template
        $templateResponse = $this->get(route('admin.santri.template'));
        $templateResponse->assertStatus(200);
        $templateResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');

        // B. Prepare CSV content
        $csvHeader = "nis,nama,jenis_kelamin,kelas,kamar,limit_harian,pin,nama_wali,no_wa_wali,hubungan_wali\n";
        $csvRow1 = "2026991,Ahmad Santri Baru,L,10-IPA-A,Abu Bakar 01,25000,1234,Bpk Ahmad,081211112222,ayah\n";
        $csvRow2 = "2026992,Fatimah Azzahra,P,10-IPA-A,Abu Bakar 01,30000,1234,Ibu Fatimah,081233334444,ibu\n";
        $csvContent = $csvHeader . $csvRow1 . $csvRow2;

        $file = UploadedFile::fake()->createWithContent('santri_template.csv', $csvContent);

        // C. Upload CSV
        $importResponse = $this->post(route('admin.santri.import.process'), [
            'csv_file' => $file,
        ]);

        $importResponse->assertRedirect(route('admin.santri.index'));
        $importResponse->assertSessionHas('success');

        // D. Verify Santris and Wallets are created
        $this->assertDatabaseHas('santris', [
            'nis' => '2026991',
            'nama' => 'Ahmad Santri Baru',
            'pesantren_id' => $this->pesantren->id,
        ]);
        $this->assertDatabaseHas('santris', [
            'nis' => '2026992',
            'nama' => 'Fatimah Azzahra',
            'pesantren_id' => $this->pesantren->id,
        ]);

        $santri1 = Santri::where('nis', '2026991')->first();
        $this->assertNotNull($santri1->wallet);
        $this->assertEquals(0, $santri1->wallet->current_balance);
    }

    /**
     * Test 2: Midtrans Payment Gateway Webhook settlement & Interactive Simulator.
     */
    public function test_midtrans_webhook_and_simulator_settlement(): void
    {
        // A. Create SPP Tarif & Bill
        $tarif = SppTarif::create([
            'pesantren_id' => $this->pesantren->id,
            'nama_pos' => 'SPP Bulanan Syawal',
            'tipe' => 'bulanan',
            'nominal' => 350000,
            'tahun_ajaran' => '2026/2027',
        ]);

        $bill = SppBill::create([
            'pesantren_id' => $this->pesantren->id,
            'santri_id' => $this->santri->id,
            'spp_tarif_id' => $tarif->id,
            'kode_tagihan' => 'INV-MID-202601',
            'periode_bulan' => 10,
            'periode_tahun' => 2026,
            'nominal_tagihan' => 350000,
            'nominal_terbayar' => 0,
            'due_date' => now()->addDays(7),
            'status' => 'unpaid',
        ]);

        // B. Send Midtrans Webhook Payload (Public Webhook)
        $webhookPayload = [
            'order_id' => 'INV-MID-202601',
            'status_code' => '200',
            'gross_amount' => '350000.00',
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'signature_key' => 'dummy_signature',
        ];

        $webhookResponse = $this->postJson(route('webhook.midtrans'), $webhookPayload);
        $webhookResponse->assertStatus(200);
        $webhookResponse->assertJson(['message' => 'SPP bill marked as paid successfully']);

        // Assert bill is marked as paid
        $bill->refresh();
        $this->assertEquals('paid', $bill->status);
        $this->assertEquals(350000, $bill->nominal_terbayar);
        $this->assertStringContainsString('QRIS', $bill->payment_method);

        // C. Test Interactive Simulator for another bill
        $bill2 = SppBill::create([
            'pesantren_id' => $this->pesantren->id,
            'santri_id' => $this->santri->id,
            'spp_tarif_id' => $tarif->id,
            'kode_tagihan' => 'INV-MID-202602',
            'periode_bulan' => 11,
            'periode_tahun' => 2026,
            'nominal_tagihan' => 350000,
            'nominal_terbayar' => 0,
            'due_date' => now()->addDays(7),
            'status' => 'unpaid',
        ]);

        $this->actingAs($this->bendahara);
        $simResponse = $this->post(route('keuangan.spp.simulate_gateway', $bill2->id), [
            'payment_type' => 'va_bca',
        ]);
        $simResponse->assertSessionHas('success');

        $bill2->refresh();
        $this->assertEquals('paid', $bill2->status);
        $this->assertStringContainsString('Simulator', $bill2->payment_method);
    }

    /**
     * Test 3: Musyrif Sholat 5 Waktu Attendance Tracking.
     */
    public function test_musyrif_can_record_sholat_attendance(): void
    {
        $this->actingAs($this->musyrif);

        // A. View attendance list
        $viewResponse = $this->get(route('musyrif.sholat', [
            'tanggal' => date('Y-m-d'),
            'waktu_sholat' => 'subuh',
        ]));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Presensi Sholat Fardhu');

        // B. Store Attendance for santri
        $postData = [
            'tanggal' => date('Y-m-d'),
            'waktu_sholat' => 'subuh',
            'attendances' => [
                $this->santri->id => [
                    'status' => 'hadir',
                    'catatan' => 'Tepat waktu di shaf pertama',
                ],
            ],
        ];

        $storeResponse = $this->post(route('musyrif.sholat.store'), $postData);
        $storeResponse->assertSessionHas('success');

        // C. Verify database record
        $this->assertDatabaseHas('sholat_attendances', [
            'pesantren_id' => $this->pesantren->id,
            'santri_id' => $this->santri->id,
            'pencatat_id' => $this->musyrif->id,
            'waktu_sholat' => 'subuh',
            'status' => 'hadir',
            'catatan' => 'Tepat waktu di shaf pertama',
        ]);

        // D. Verify Parent Portal displays the sholat record
        $this->actingAs($this->superAdmin);
        $portalResponse = $this->get(route('portal.index', ['santri_id' => $this->santri->id]));
        $portalResponse->assertStatus(200);
        $portalResponse->assertSee('Presensi Sholat Fardhu');
        $portalResponse->assertSee('Subuh');
    }
}
