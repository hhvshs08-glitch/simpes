<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kelas;
use App\Models\Perizinan;
use App\Models\Pesantren;
use App\Models\Santri;
use App\Models\SppBill;
use App\Models\SppTarif;
use App\Models\TahfidzRecord;
use App\Models\User;
use App\Models\Wallet;
use App\Services\NotificationService;
use App\Services\PerizinanService;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SimpesCoreTest extends TestCase
{
    use RefreshDatabase;

    protected Pesantren $pesantren;
    protected User $superAdmin;
    protected User $musyrif;
    protected User $kasir;
    protected Santri $santri;
    protected WalletService $walletService;
    protected PerizinanService $perizinanService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->walletService = app(WalletService::class);
        $this->perizinanService = app(PerizinanService::class);

        // Setup Tenant
        $this->pesantren = Pesantren::firstOrCreate(
            ['slug' => 'test-pesantren'],
            [
                'nama' => 'Pesantren Uji Coba',
                'subdomain' => 'testpesantren',
                'status' => 'active',
            ]
        );

        app()->instance('current_pesantren_id', $this->pesantren->id);

        $this->superAdmin = User::firstOrCreate(
            ['email' => 'admin.test@pesantren.id'],
            [
                'pesantren_id' => $this->pesantren->id,
                'name' => 'Admin Test',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
            ]
        );

        $this->musyrif = User::firstOrCreate(
            ['email' => 'musyrif.test@pesantren.id'],
            [
                'pesantren_id' => $this->pesantren->id,
                'name' => 'Ustadz Test',
                'password' => Hash::make('password'),
                'role' => 'musyrif',
            ]
        );

        $this->kasir = User::firstOrCreate(
            ['email' => 'kasir.test@pesantren.id'],
            [
                'pesantren_id' => $this->pesantren->id,
                'name' => 'Kasir Test',
                'password' => Hash::make('password'),
                'role' => 'kasir',
            ]
        );

        $this->santri = Santri::firstOrCreate(
            ['nis' => 'TEST001'],
            [
                'pesantren_id' => $this->pesantren->id,
                'nama' => 'Santri Test Uji',
                'jenis_kelamin' => 'L',
                'qr_code_token' => 'QR-TEST-001',
                'pin_hash' => Hash::make('1234'),
                'daily_spending_limit' => 20000.00,
                'nama_wali' => 'Wali Test',
                'no_wa_wali' => '08123456789',
                'hubungan_wali' => 'ayah',
                'status' => 'aktif',
            ]
        );
    }

    /**
     * Test 1: Multi-Tenant Data Isolation
     */
    public function test_multi_tenant_isolation(): void
    {
        // Create second tenant
        $otherPesantren = Pesantren::firstOrCreate(
            ['slug' => 'pesantren-b'],
            ['nama' => 'Pesantren B', 'status' => 'active']
        );

        $otherSantri = Santri::create([
            'pesantren_id' => $otherPesantren->id,
            'nis' => 'OTHER001',
            'nama' => 'Santri Pesantren B',
            'jenis_kelamin' => 'P',
            'qr_code_token' => 'QR-OTHER-B',
            'pin_hash' => Hash::make('1234'),
            'nama_wali' => 'Wali B',
            'no_wa_wali' => '08999999',
            'daily_spending_limit' => 25000.00,
            'status' => 'aktif',
        ]);

        // When queried within current tenant context (Tenant 1), other santri must not be visible
        app()->instance('current_pesantren_id', $this->pesantren->id);
        $found = Santri::where('nis', 'OTHER001')->first();
        $this->assertNull($found, 'Tenant scope must hide records from different pesantren.');
    }

    /**
     * Test 2: Wallet Ledger Top-Up and PIN POS Purchase
     */
    public function test_wallet_ledger_topup_and_pos_charge(): void
    {
        // 1. Top-up 50,000
        $trxTopup = $this->walletService->topUp(
            $this->santri,
            50000.00,
            'cash',
            'Test Topup',
            $this->superAdmin
        );

        $this->assertEquals(50000.00, (float) $trxTopup->amount);
        $this->assertEquals('credit', $trxTopup->type);

        $wallet = $this->santri->wallet->fresh();
        $this->assertEquals(50000.00, (float) $wallet->current_balance);

        // 2. POS Charge 10,000 with correct PIN
        $sale = $this->walletService->chargeCanteen(
            $this->santri,
            10000.00,
            '1234',
            [['name' => 'Roti & Susu', 'qty' => 1, 'price' => 10000]],
            $this->kasir
        );

        $this->assertEquals(10000.00, (float) $sale->total_amount);
        $walletAfter = $this->santri->wallet->fresh();
        $this->assertEquals(40000.00, (float) $walletAfter->current_balance);

        // 3. Test Wrong PIN rejection
        $this->expectException(\RuntimeException::class);
        $this->walletService->chargeCanteen(
            $this->santri,
            5000.00,
            '9999', // Wrong PIN
            [['name' => 'Snack', 'qty' => 1, 'price' => 5000]],
            $this->kasir
        );
    }

    /**
     * Test 3: Gate Pass Check-in, Check-out and Late Detection
     */
    public function test_gate_pass_workflow_and_late_detection(): void
    {
        // 1. Create leave request
        $pass = $this->perizinanService->createRequest($this->santri, $this->superAdmin, [
            'kategori' => 'keluar_kompleks',
            'alasan' => 'Uji Coba Gate',
            'tgl_mulai_rencana' => now()->subHours(1),
            'tgl_kembali_rencana' => now()->subMinutes(30), // Planned return was 30 mins ago
        ]);

        $this->assertEquals('pending', $pass->status);

        // 2. Musyrif Approves
        $approvedPass = $this->perizinanService->approve($pass, $this->musyrif);
        $this->assertEquals('disetujui', $approvedPass->status);

        // 3. Satpam Tap Out
        $approvedPass->markDeparted($this->superAdmin->id, 'Tap Out Test');
        $this->assertEquals('berjalan', $approvedPass->fresh()->status);

        // 4. Satpam Tap In (Since now() > tgl_kembali_rencana, it must be marked terlambat)
        $approvedPass->fresh()->markReturned($this->superAdmin->id, 'Tap In Test');
        $returnedPass = $approvedPass->fresh();

        $this->assertEquals('terlambat', $returnedPass->status);
        $this->assertTrue($returnedPass->is_terlambat);
        $this->assertGreaterThan(0, $returnedPass->durasi_terlambat_menit);
    }
}
