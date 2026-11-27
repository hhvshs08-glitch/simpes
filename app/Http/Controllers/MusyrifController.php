<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Kamar;
use App\Models\PelanggaranPrestasi;
use App\Models\Perizinan;
use App\Models\Santri;
use App\Models\SholatAttendance;
use App\Models\TahfidzRecord;
use App\Services\NotificationService;
use App\Services\PerizinanService;
use Illuminate\Http\Request;

class MusyrifController extends Controller
{
    public function __construct(
        protected PerizinanService $perizinanService,
        protected NotificationService $notificationService
    ) {}

    public function tahfidz()
    {
        $santris = Santri::with(['kelas', 'kamar'])->where('status', 'aktif')->get();
        $recentRecords = TahfidzRecord::with(['santri.kelas'])
            ->where('musyrif_id', auth()->id())
            ->latest('tanggal')
            ->latest('id')
            ->paginate(15);

        // List 114 Surah Al-Qur'an (populer)
        $surahs = [
            'Al-Fatihah', 'Al-Baqarah', 'Ali \'Imran', 'An-Nisa\'', 'Al-Ma\'idah', 'Al-An\'am', 'Al-A\'raf',
            'Al-Anfal', 'At-Taubah', 'Yunus', 'Hud', 'Yusuf', 'Ar-Ra\'d', 'Ibrahim', 'Al-Hijr', 'An-Nahl',
            'Al-Isra\'', 'Al-Kahf', 'Maryam', 'Ta-Ha', 'Al-Anbiya\'', 'Al-Hajj', 'Al-Mu\'minun', 'An-Nur',
            'Al-Furqan', 'Asy-Syu\'ara\'', 'An-Naml', 'Al-Qashash', 'Al-\'Ankabut', 'Ar-Rum', 'Luqman',
            'As-Sajdah', 'Al-Ahzab', 'Saba\'', 'Fathir', 'Ya-Sin', 'Ash-Shaffat', 'Shad', 'Az-Zumar',
            'Ghafir', 'Fushshilat', 'Asy-Syura', 'Az-Zukhruf', 'Ad-Dukhan', 'Al-Jatsiyah', 'Al-Ahqaf',
            'Muhammad', 'Al-Fath', 'Al-Hujurat', 'Qaf', 'Adz-Dzariyat', 'Ath-Thur', 'An-Najm', 'Al-Qamar',
            'Ar-Rahman', 'Al-Waqi\'ah', 'Al-Hadid', 'Al-Mujadilah', 'Al-Hasyr', 'Al-Mumtahanah', 'Ash-Shaff',
            'Al-Jumu\'ah', 'Al-Munafiqun', 'At-Taghabun', 'Ath-Thalaq', 'At-Tahrim', 'Al-Mulk', 'Al-Qalam',
            'Al-Haqqah', 'Al-Ma\'arij', 'Nuh', 'Al-Jinn', 'Al-Muzzammil', 'Al-Muddatstsir', 'Al-Qiyamah',
            'Al-Insan', 'Al-Mursalat', 'An-Naba\'', 'An-Nazi\'at', '\'Abasa', 'At-Takwir', 'Al-Infithar',
            'Al-Muthaffifin', 'Al-Insyiqaq', 'Al-Buruj', 'Ath-Thariq', 'Al-A\'la', 'Al-Ghasyiyah', 'Al-Fajr',
            'Al-Balad', 'Asy-Syams', 'Al-Lail', 'Adh-Dhuha', 'Al-Insyirah', 'At-Tin', 'Al-\'Alaq', 'Al-Qadr',
            'Al-Bayyinah', 'Az-Zalzalah', 'Al-\'Adiyat', 'Al-Qari\'ah', 'At-Takatsur', 'Al-\'Ashr', 'Al-Humazah',
            'Al-Fil', 'Quraisy', 'Al-Ma\'un', 'Al-Kautsar', 'Al-Kafirun', 'An-Nashr', 'Al-Lahab', 'Al-Ikhlas',
            'Al-Falaq', 'An-Nas'
        ];

        return view('musyrif.tahfidz', compact('santris', 'recentRecords', 'surahs'));
    }

    public function storeTahfidz(Request $request)
    {
        $validated = $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'tanggal' => 'required|date',
            'jenis' => 'required|in:ziyadah,murojaah',
            'juz' => 'required|integer|between:1,30',
            'surah_mulai' => 'required|string',
            'ayat_mulai' => 'required|integer|min:1',
            'surah_selesai' => 'required|string',
            'ayat_selesai' => 'required|integer|min:1',
            'total_halaman' => 'required|numeric|min:0.25',
            'predikat' => 'required|in:mumtaz,jayyid_jiddan,jayyid,maqbul,dhaif',
            'catatan' => 'nullable|string',
        ]);

        $santri = Santri::findOrFail($validated['santri_id']);

        $record = TahfidzRecord::create([
            'pesantren_id' => $santri->pesantren_id,
            'santri_id' => $santri->id,
            'musyrif_id' => auth()->id(),
            'tanggal' => $validated['tanggal'],
            'jenis' => $validated['jenis'],
            'juz' => $validated['juz'],
            'surah_mulai' => $validated['surah_mulai'],
            'ayat_mulai' => $validated['ayat_mulai'],
            'surah_selesai' => $validated['surah_selesai'],
            'ayat_selesai' => $validated['ayat_selesai'],
            'total_halaman' => $validated['total_halaman'],
            'predikat' => $validated['predikat'],
            'catatan' => $validated['catatan'],
        ]);

        AuditLog::record('tahfidz.store', $record, null, $record->toArray());

        // WhatsApp notification to parent
        if (!empty($santri->no_wa_wali)) {
            $predikatText = match ($validated['predikat']) {
                'mumtaz' => 'Mumtaz (Sangat Baik/A+)',
                'jayyid_jiddan' => 'Jayyid Jiddan (Baik Sekali/A)',
                'jayyid' => 'Jayyid (Baik/B)',
                'maqbul' => 'Maqbul (Cukup/C)',
                default => 'Dhaif (Perlu Ditingkatkan/D)',
            };
            $msg = "Assalamu'alaikum Bpk/Ibu {$santri->nama_wali},\nAlhamdulillah, ananda *{$santri->nama}* baru saja menyetorkan hafalan ({$validated['jenis']}):\n- Surah: *{$validated['surah_mulai']} (ayat {$validated['ayat_mulai']}) s/d {$validated['surah_selesai']} (ayat {$validated['ayat_selesai']})*\n- Juz: *{$validated['juz']}* ({$validated['total_halaman']} hal)\n- Predikat: *{$predikatText}*\n- Catatan Ustadz: " . ($validated['catatan'] ?: 'Lancar') . "\nSemoga istiqomah dan barakah.";
            $this->notificationService->sendWhatsApp($santri->no_wa_wali, $msg, $santri->pesantren);
        }

        return redirect()->route('musyrif.tahfidz')->with('success', "Setoran hafalan santri {$santri->nama} berhasil dicatat!");
    }

    public function perizinanList()
    {
        $pendingIzin = Perizinan::with(['santri.kamar', 'santri.kelas', 'pemohon'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        $activeIzin = Perizinan::with(['santri.kamar', 'santri.kelas', 'pemohon'])
            ->whereIn('status', ['disetujui', 'berjalan', 'terlambat'])
            ->latest()
            ->paginate(15);

        return view('musyrif.perizinan', compact('pendingIzin', 'activeIzin'));
    }

    public function approvePerizinan($id)
    {
        $perizinan = Perizinan::findOrFail($id);
        $this->perizinanService->approve($perizinan, auth()->user());

        return back()->with('success', "Surat jalan izin santri {$perizinan->santri->nama} ({$perizinan->nomor_surat}) berhasil disetujui!");
    }

    public function rejectPerizinan(Request $request, $id)
    {
        $perizinan = Perizinan::findOrFail($id);
        $this->perizinanService->reject($perizinan, auth()->user(), $request->input('alasan'));

        return back()->with('info', "Permohonan izin santri {$perizinan->santri->nama} telah ditolak.");
    }

    public function sholatAttendance(Request $request)
    {
        $tanggal = $request->input('tanggal', today()->toDateString());
        $waktuSholat = $request->input('waktu_sholat', 'subuh');
        $kamarId = $request->input('kamar_id');

        $kamars = Kamar::all();

        $santriQuery = Santri::with(['kelas', 'kamar'])
            ->where('status', 'aktif');

        if ($kamarId) {
            $santriQuery->where('kamar_id', $kamarId);
        }

        $santris = $santriQuery->orderBy('nama')->get();

        // Get existing attendance records for the date and prayer
        $existingRecords = SholatAttendance::where('tanggal', $tanggal)
            ->where('waktu_sholat', $waktuSholat)
            ->get()
            ->keyBy('santri_id');

        // Stats summary for this prayer
        $stats = [
            'total' => $santris->count(),
            'hadir' => $existingRecords->where('status', 'hadir')->count(),
            'masbuk' => $existingRecords->where('status', 'masbuk')->count(),
            'sakit' => $existingRecords->where('status', 'sakit')->count(),
            'izin' => $existingRecords->where('status', 'izin')->count(),
            'alpa' => $existingRecords->where('status', 'alpa')->count(),
        ];

        return view('musyrif.sholat', compact('santris', 'kamars', 'tanggal', 'waktuSholat', 'kamarId', 'existingRecords', 'stats'));
    }

    public function storeSholatAttendance(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'waktu_sholat' => 'required|in:subuh,dzuhur,ashar,maghrib,isya',
            'attendances' => 'required|array',
        ]);

        $pesantrenId = auth()->user()->pesantren_id;
        $pencatatId = auth()->id();
        $tanggal = $validated['tanggal'];
        $waktuSholat = $validated['waktu_sholat'];

        $savedCount = 0;
        foreach ($validated['attendances'] as $santriId => $data) {
            $status = is_array($data) ? ($data['status'] ?? 'hadir') : $data;
            $catatan = is_array($data) ? ($data['catatan'] ?? null) : null;

            if (in_array($status, ['hadir', 'masbuk', 'sakit', 'izin', 'alpa'])) {
                SholatAttendance::updateOrCreate(
                    [
                        'pesantren_id' => $pesantrenId,
                        'santri_id' => $santriId,
                        'tanggal' => $tanggal,
                        'waktu_sholat' => $waktuSholat,
                    ],
                    [
                        'pencatat_id' => $pencatatId,
                        'status' => $status,
                        'catatan' => $catatan,
                    ]
                );
                $savedCount++;
            }
        }

        AuditLog::record('sholat.bulk_attendance', null, null, [
            'tanggal' => $tanggal,
            'waktu_sholat' => $waktuSholat,
            'total_recorded' => $savedCount,
        ]);

        return back()->with('success', "Absensi sholat {$waktuSholat} ({$tanggal}) berhasil disimpan untuk {$savedCount} santri!");
    }

    public function kedisiplinanIndex(Request $request)
    {
        $santriId = $request->input('santri_id');
        $kategori = $request->input('kategori');

        $santris = Santri::with(['kelas', 'kamar'])->where('status', 'aktif')->orderBy('nama')->get();

        $query = PelanggaranPrestasi::with(['santri.kelas', 'pencatat'])->latest('tanggal')->latest('id');

        if ($santriId) {
            $query->where('santri_id', $santriId);
        }
        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $records = $query->paginate(20);

        // Stats summary
        $stats = [
            'total_pelanggaran' => PelanggaranPrestasi::where('kategori', 'pelanggaran')->count(),
            'total_prestasi' => PelanggaranPrestasi::where('kategori', 'prestasi')->count(),
        ];

        return view('musyrif.kedisiplinan', compact('santris', 'records', 'stats', 'santriId', 'kategori'));
    }

    public function kedisiplinanStore(Request $request)
    {
        $validated = $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'kategori' => 'required|in:pelanggaran,prestasi',
            'nama_kegiatan' => 'required|string|max:200',
            'poin' => 'required|integer',
            'tindakan_hukuman' => 'nullable|string',
            'tanggal' => 'required|date',
            'catatan' => 'nullable|string',
        ]);

        $santri = Santri::findOrFail($validated['santri_id']);

        $record = PelanggaranPrestasi::create([
            'pesantren_id' => $santri->pesantren_id,
            'santri_id' => $santri->id,
            'pencatat_id' => auth()->id(),
            'kategori' => $validated['kategori'],
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'poin' => $validated['poin'],
            'tindakan_hukuman' => $validated['tindakan_hukuman'],
            'tanggal' => $validated['tanggal'],
            'catatan' => $validated['catatan'],
        ]);

        AuditLog::record('kedisiplinan.store', $record, null, $record->toArray());

        // WhatsApp notification to parent
        if (!empty($santri->no_wa_wali)) {
            $typeTitle = $validated['kategori'] === 'prestasi' ? '🏆 PENCAPAIAN PRESTASI' : '⚠️ CATATAN KEDISIPLINAN';
            $poinSign = $validated['poin'] > 0 ? "+{$validated['poin']}" : $validated['poin'];
            $msg = "Assalamu'alaikum Bpk/Ibu {$santri->nama_wali},\nInformasi Catatan Santri an. *{$santri->nama}*:\n*{$typeTitle}*\n- Kegiatan/Uraian: *{$validated['nama_kegiatan']}*\n- Poin: *{$poinSign} Poin*\n- Tindakan/Keterangan: " . ($validated['tindakan_hukuman'] ?: '-') . "\n- Tanggal: {$validated['tanggal']}\nSemoga menjadi perhatian dan motivasi bagi ananda.";
            $this->notificationService->sendWhatsApp($santri->no_wa_wali, $msg, $santri->pesantren);
        }

        return redirect()->route('musyrif.kedisiplinan')->with('success', "Catatan {$validated['kategori']} untuk santri {$santri->nama} berhasil disimpan!");
    }
}

