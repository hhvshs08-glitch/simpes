<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\MusyrifController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\PortalWaliController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\SatpamController;
use Illuminate\Support\Facades\Route;

// Public Payment Gateway Webhook (Midtrans)
Route::post('/api/webhook/midtrans', [PaymentWebhookController::class, 'handleMidtransWebhook'])->name('webhook.midtrans');

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/demo-login/{role}', [AuthController::class, 'demoLogin'])->name('demo.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/panduan', [AuthController::class, 'panduan'])->name('panduan');

    // 1. Super Admin (Pengasuh / Yayasan)
    Route::middleware(['role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/santri', [AdminController::class, 'santriList'])->name('santri.index');
        Route::get('/santri/create', [AdminController::class, 'santriCreate'])->name('santri.create');
        Route::post('/santri', [AdminController::class, 'santriStore'])->name('santri.store');
        Route::get('/santri/import', [AdminController::class, 'santriImport'])->name('santri.import');
        Route::post('/santri/import', [AdminController::class, 'santriImportProcess'])->name('santri.import.process');
        Route::get('/santri/template', [AdminController::class, 'downloadTemplate'])->name('santri.template');
        Route::get('/santri/{id}/kartu', [AdminController::class, 'cetakKartu'])->name('santri.kartu');
        Route::get('/santri/{id}/rapor', [AdminController::class, 'cetakRaporSantri'])->name('santri.rapor');
    });

    // 2. Keuangan (Bendahara)
    Route::middleware(['role:super_admin,bendahara'])->prefix('keuangan')->name('keuangan.')->group(function () {
        Route::get('/dashboard', [KeuanganController::class, 'dashboard'])->name('dashboard');
        Route::get('/spp', [KeuanganController::class, 'sppList'])->name('spp.index');
        Route::post('/spp/generate', [KeuanganController::class, 'generateSpp'])->name('spp.generate');
        Route::post('/spp/{id}/reminder', [KeuanganController::class, 'sendReminder'])->name('spp.reminder');
        Route::post('/spp/{id}/simulate-gateway', [PaymentWebhookController::class, 'simulatePayment'])->name('spp.simulate_gateway');
        Route::get('/wallet', [KeuanganController::class, 'walletList'])->name('wallet.index');
        Route::post('/wallet/topup', [KeuanganController::class, 'topupWallet'])->name('wallet.topup');
        Route::get('/laporan/kas', [KeuanganController::class, 'laporanKas'])->name('laporan.kas');
        Route::get('/laporan/spp', [KeuanganController::class, 'laporanSpp'])->name('laporan.spp');
    });

    // 3. POS Kantin (Kasir)
    Route::middleware(['role:super_admin,kasir'])->prefix('pos')->name('pos.')->group(function () {
        Route::get('/', [PosController::class, 'index'])->name('index');
        Route::post('/search-santri', [PosController::class, 'searchSantri'])->name('search');
        Route::post('/checkout', [PosController::class, 'processTransaction'])->name('checkout');
    });

    // 4. Musyrif / Ustadz (Tahfidz & Perizinan & Sholat & Kedisiplinan)
    Route::middleware(['role:super_admin,musyrif'])->prefix('musyrif')->name('musyrif.')->group(function () {
        Route::get('/tahfidz', [MusyrifController::class, 'tahfidz'])->name('tahfidz');
        Route::post('/tahfidz', [MusyrifController::class, 'storeTahfidz'])->name('tahfidz.store');
        Route::get('/sholat', [MusyrifController::class, 'sholatAttendance'])->name('sholat');
        Route::post('/sholat', [MusyrifController::class, 'storeSholatAttendance'])->name('sholat.store');
        Route::get('/kedisiplinan', [MusyrifController::class, 'kedisiplinanIndex'])->name('kedisiplinan');
        Route::post('/kedisiplinan', [MusyrifController::class, 'kedisiplinanStore'])->name('kedisiplinan.store');
        Route::get('/perizinan', [MusyrifController::class, 'perizinanList'])->name('perizinan');
        Route::post('/perizinan/{id}/approve', [MusyrifController::class, 'approvePerizinan'])->name('perizinan.approve');
        Route::post('/perizinan/{id}/reject', [MusyrifController::class, 'rejectPerizinan'])->name('perizinan.reject');
    });

    // 5. Satpam Gerbang (Pos Keamanan)
    Route::middleware(['role:super_admin,satpam'])->prefix('gate')->name('satpam.')->group(function () {
        Route::get('/', [SatpamController::class, 'gateIndex'])->name('gate');
        Route::post('/{id}/tap-keluar', [SatpamController::class, 'tapKeluar'])->name('tap_keluar');
        Route::post('/{id}/tap-kembali', [SatpamController::class, 'tapKembali'])->name('tap_kembali');
    });

    // 6. Wali Santri (Parent Mobile Portal)
    Route::middleware(['role:super_admin,wali_santri'])->prefix('portal')->name('portal.')->group(function () {
        Route::get('/', [PortalWaliController::class, 'index'])->name('index');
        Route::post('/santri/{id}/limit', [PortalWaliController::class, 'updateLimit'])->name('update_limit');
        Route::post('/spp/{id}/pay', [PortalWaliController::class, 'paySpp'])->name('pay_spp');
        Route::post('/santri/{id}/izin', [PortalWaliController::class, 'storeIzin'])->name('store_izin');
    });
});
