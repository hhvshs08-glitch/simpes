<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Kamar;
use App\Models\Kelas;
use App\Models\Perizinan;
use App\Models\Santri;
use App\Models\SppBill;
use App\Models\TahfidzRecord;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $santriCount = Santri::where('status', 'aktif')->count();
        $totalBalance = Wallet::sum('current_balance');
        $sppUnpaidCount = SppBill::where('status', 'unpaid')->count();
        $tahfidzTodayCount = TahfidzRecord::whereDate('tanggal', today())->count();
        $santriKeluarCount = Perizinan::where('status', 'berjalan')->count();

        $recentTransactions = WalletTransaction::with(['santri'])->latest()->limit(5)->get();
        $recentTahfidz = TahfidzRecord::with(['santri', 'musyrif'])->latest()->limit(5)->get();
        $recentPerizinan = Perizinan::with(['santri', 'approver'])->latest()->limit(5)->get();
        $recentAudits = AuditLog::with('user')->latest('id')->limit(8)->get();

        return view('admin.dashboard', compact(
            'santriCount',
            'totalBalance',
            'sppUnpaidCount',
            'tahfidzTodayCount',
            'santriKeluarCount',
            'recentTransactions',
            'recentTahfidz',
            'recentPerizinan',
            'recentAudits'
        ));
    }

    public function santriList(Request $request)
    {
        $query = Santri::with(['kelas', 'kamar', 'wallet']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('nis', 'like', "%{$q}%")
                    ->orWhere('rfid_card_id', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $santris = $query->paginate(15);
        $kelasList = Kelas::all();
        $kamarList = Kamar::all();

        return view('admin.santri.index', compact('santris', 'kelasList', 'kamarList'));
    }

    public function santriCreate()
    {
        $kelasList = Kelas::all();
        $kamarList = Kamar::all();
        return view('admin.santri.create', compact('kelasList', 'kamarList'));
    }

    public function santriStore(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:santris,nis',
            'nama' => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'kelas_id' => 'nullable|exists:kelas,id',
            'kamar_id' => 'nullable|exists:kamars,id',
            'rfid_card_id' => 'nullable|string',
            'pin' => 'required|digits:4',
            'daily_spending_limit' => 'required|numeric|min:0',
            'nama_wali' => 'required|string|max:150',
            'no_wa_wali' => 'required|string|max:30',
            'hubungan_wali' => 'required|in:ayah,ibu,wali',
        ]);

        $pesantrenId = auth()->user()->pesantren_id ?? 1;

        $santri = Santri::create([
            'pesantren_id' => $pesantrenId,
            'nis' => $validated['nis'],
            'nama' => $validated['nama'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'kelas_id' => $validated['kelas_id'],
            'kamar_id' => $validated['kamar_id'],
            'rfid_card_id' => $validated['rfid_card_id'] ?: 'RFID-' . $validated['nis'],
            'qr_code_token' => 'CARD-' . strtoupper(Str::random(10)),
            'pin_hash' => Hash::make($validated['pin']),
            'daily_spending_limit' => $validated['daily_spending_limit'],
            'nama_wali' => $validated['nama_wali'],
            'no_wa_wali' => $validated['no_wa_wali'],
            'hubungan_wali' => $validated['hubungan_wali'],
            'status' => 'aktif',
        ]);

        // Auto create wallet
        Wallet::create([
            'pesantren_id' => $pesantrenId,
            'santri_id' => $santri->id,
            'current_balance' => 0.00,
            'status' => 'active',
        ]);

        AuditLog::record('santri.create', $santri, null, $santri->toArray());

        return redirect()->route('admin.santri.index')->with('success', "Santri {$santri->nama} berhasil ditambahkan!");
    }

    public function cetakKartu($id)
    {
        $santri = Santri::with(['kelas', 'kamar', 'pesantren'])->findOrFail($id);
        return view('admin.santri.cetak-kartu', compact('santri'));
    }

    public function santriImport()
    {
        return view('admin.santri.import');
    }

    public function downloadTemplate()
    {
        $csvHeader = "nis,nama,jenis_kelamin,kelas,kamar,limit_harian,pin,nama_wali,no_wa_wali,hubungan_wali\n";
        $csvExample = "2026101,Muhammad Bilal,L,7A - Tahfidz Unggulan,Asrama Abu Bakar 01,25000,1234,Bapak Syarifudin,081234567891,ayah\n";
        $csvExample .= "2026102,Siti Khadijah,P,7B,Asrama Khadijah 01,30000,1234,Ibu Maryam,081234567892,ibu\n";

        return response($csvHeader . $csvExample, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="simpes_template_santri.csv"',
        ]);
    }

    public function santriImportProcess(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();
        $handle = fopen($path, 'r');

        if (!$handle) {
            return back()->with('error', 'Gagal membuka file CSV.');
        }

        $header = fgetcsv($handle, 1000, ',');
        if (!$header || count($header) < 5) {
            fclose($handle);
            return back()->with('error', 'Format template CSV tidak valid.');
        }

        // Clean headers (lowercase, trim, strip BOM)
        $cleanHeader = array_map(function ($h) {
            return strtolower(trim(preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $h)));
        }, $header);

        $pesantrenId = auth()->user()->pesantren_id ?? 1;
        $importedCount = 0;
        $skippedCount = 0;

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if (empty(array_filter($row))) {
                continue;
            }

            $data = array_combine($cleanHeader, array_pad($row, count($cleanHeader), ''));
            $nis = trim($data['nis'] ?? '');
            $nama = trim($data['nama'] ?? '');

            if (empty($nis) || empty($nama)) {
                $skippedCount++;
                continue;
            }

            // Check duplicate NIS
            if (Santri::where('nis', $nis)->exists()) {
                $skippedCount++;
                continue;
            }

            // Resolve or create Kelas
            $kelasId = null;
            if (!empty($data['kelas'])) {
                $kelasObj = Kelas::firstOrCreate(
                    ['pesantren_id' => $pesantrenId, 'nama' => trim($data['kelas'])],
                    ['tingkat' => 'SMP / MTs']
                );
                $kelasId = $kelasObj->id;
            }

            // Resolve or create Kamar
            $kamarId = null;
            if (!empty($data['kamar'])) {
                $kamarObj = Kamar::firstOrCreate(
                    ['pesantren_id' => $pesantrenId, 'nama' => trim($data['kamar'])],
                    ['gedung' => 'Asrama Putra', 'kapasitas' => 20]
                );
                $kamarId = $kamarObj->id;
            }

            $pin = !empty($data['pin']) ? trim($data['pin']) : '1234';
            $limit = !empty($data['limit_harian']) ? (float) $data['limit_harian'] : 25000.00;
            $jk = in_array(strtoupper(trim($data['jenis_kelamin'] ?? 'L')), ['L', 'P']) ? strtoupper(trim($data['jenis_kelamin'])) : 'L';
            $hubungan = in_array(strtolower(trim($data['hubungan_wali'] ?? 'ayah')), ['ayah', 'ibu', 'wali']) ? strtolower(trim($data['hubungan_wali'])) : 'ayah';

            $santri = Santri::create([
                'pesantren_id' => $pesantrenId,
                'nis' => $nis,
                'nama' => $nama,
                'jenis_kelamin' => $jk,
                'kelas_id' => $kelasId,
                'kamar_id' => $kamarId,
                'rfid_card_id' => 'RFID-' . $nis,
                'qr_code_token' => 'CARD-' . strtoupper(Str::random(10)),
                'pin_hash' => Hash::make($pin),
                'daily_spending_limit' => $limit,
                'nama_wali' => trim($data['nama_wali'] ?? 'Wali Santri'),
                'no_wa_wali' => trim($data['no_wa_wali'] ?? '081234567890'),
                'hubungan_wali' => $hubungan,
                'status' => 'aktif',
            ]);

            Wallet::create([
                'pesantren_id' => $pesantrenId,
                'santri_id' => $santri->id,
                'current_balance' => 0.00,
                'status' => 'active',
            ]);

            $importedCount++;
        }

        fclose($handle);

        AuditLog::record('santri.import_csv', null, null, [
            'imported' => $importedCount,
            'skipped' => $skippedCount,
        ]);

        return redirect()->route('admin.santri.index')
            ->with('success', "Import berhasil! {$importedCount} santri baru ditambahkan (Dilewati: {$skippedCount} karena duplikat/kosong).");
    }

    public function cetakRaporSantri($id)
    {
        $santri = Santri::with(['kelas', 'kamar', 'pesantren', 'wallet'])->findOrFail($id);

        $tahfidzRecords = $santri->tahfidzRecords()->with('musyrif')->latest('tanggal')->get();
        $totalHalaman = $tahfidzRecords->sum('total_halaman');
        $lastJuz = $tahfidzRecords->first()?->juz ?? 1;

        $sholatRecords = \App\Models\SholatAttendance::where('santri_id', $santri->id)->get();
        $sholatStats = [
            'total' => $sholatRecords->count(),
            'hadir' => $sholatRecords->where('status', 'hadir')->count(),
            'masbuk' => $sholatRecords->where('status', 'masbuk')->count(),
            'sakit' => $sholatRecords->where('status', 'sakit')->count(),
            'izin' => $sholatRecords->where('status', 'izin')->count(),
            'alpa' => $sholatRecords->where('status', 'alpa')->count(),
        ];

        $kedisiplinanRecords = \App\Models\PelanggaranPrestasi::where('santri_id', $santri->id)->latest('tanggal')->get();
        $totalPoin = (int) $kedisiplinanRecords->sum('poin');

        return view('admin.santri.rapor', compact(
            'santri',
            'tahfidzRecords',
            'totalHalaman',
            'lastJuz',
            'sholatStats',
            'kedisiplinanRecords',
            'totalPoin'
        ));
    }
}
