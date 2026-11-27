@extends('layouts.app')

@section('title', 'Pos Gerbang Keamanan - Scanner QR')

@section('content')
<div class="space-y-6" x-data="gateApp()">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-900 text-white p-5 rounded-2xl shadow-md border border-slate-800">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 rounded-2xl bg-rose-600 text-white flex items-center justify-center text-2xl font-black shadow-lg">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <h1 class="text-lg sm:text-xl font-black tracking-tight">Pos Keamanan Gerbang Pesantren</h1>
                <p class="text-xs text-rose-300 font-medium">Petugas Jaga: {{ auth()->user()->name }}</p>
            </div>
        </div>
        <div>
            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-black bg-rose-500/20 text-rose-300 border border-rose-500/40">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500 mr-2 animate-ping"></span>
                SCANNER GERBANG AKTIF
            </span>
        </div>
    </div>

    <!-- Scanner Bar -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('satpam.gate') }}" class="space-y-2">
            <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                <i class="fa-solid fa-qrcode text-emerald-600 mr-1.5"></i> Scan QR Surat Jalan / Ketik No. Surat:
            </label>
            <div class="flex flex-col sm:flex-row gap-2">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i class="fa-solid fa-barcode text-lg"></i>
                    </span>
                    <input type="text" x-model="scanInput" name="code" value="{{ request('code') }}" autofocus placeholder="Scan QR code surat jalan / Ketik SJ-202611-001..." class="w-full bg-slate-50 border-2 border-slate-300 focus:border-rose-600 focus:bg-white rounded-xl py-3 pl-11 pr-4 text-sm font-mono text-slate-900 font-bold transition">
                </div>
                <button type="button" @click="openCameraScanner()" class="px-5 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-black text-sm rounded-xl transition shadow flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-camera"></i>
                    <span>Kamera</span>
                </button>
                <button type="submit" class="px-6 py-3 bg-slate-900 hover:bg-slate-800 text-white font-black text-sm rounded-xl transition shadow flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-search"></i>
                    <span>Verifikasi Surat</span>
                </button>
            </div>
            <p class="text-[11px] text-slate-400">Contoh kode demo siap tes: <code class="text-rose-700 font-bold bg-slate-100 px-1 py-0.5 rounded">SJ-202611-001</code> (Izin Berjalan) atau <code class="text-emerald-700 font-bold bg-slate-100 px-1 py-0.5 rounded">PASS-ALIKHLAS-SJ001</code></p>
        </form>
    </div>

    <!-- Scanned Pass Verification Card (If Found) -->
    @if($selectedPass)
        <div class="bg-white rounded-3xl p-6 shadow-xl border-2 {{ $selectedPass->status === 'berjalan' ? 'border-amber-400' : 'border-emerald-500' }} space-y-6">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-2">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block">SURAT JALAN RESMI TERVERIFIKASI</span>
                    <h2 class="text-xl font-black text-slate-900 font-mono">{{ $selectedPass->nomor_surat }}</h2>
                </div>
                <div>
                    @if($selectedPass->status === 'disetujui')
                        <span class="px-3 py-1 rounded-full text-xs font-black bg-blue-100 text-blue-800 border border-blue-300">
                            <i class="fa-solid fa-circle-check mr-1"></i> STATUS: DISETUJUI (SIAP TAP KELUAR)
                        </span>
                    @elseif($selectedPass->status === 'berjalan')
                        <span class="px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-900 border border-amber-300 animate-pulse">
                            <i class="fa-solid fa-person-walking mr-1"></i> STATUS: SANTRI SEDANG DI LUAR GERBANG
                        </span>
                    @elseif($selectedPass->status === 'terlambat')
                        <span class="px-3 py-1 rounded-full text-xs font-black bg-rose-600 text-white">
                            <i class="fa-solid fa-triangle-exclamation mr-1"></i> STATUS: KEMBALI TERLAMBAT ({{ $selectedPass->durasi_terlambat_menit }} MENIT)
                        </span>
                    @elseif($selectedPass->status === 'kembali')
                        <span class="px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                            <i class="fa-solid fa-check-double mr-1"></i> STATUS: SELESAI (SUDAH KEMBALI)
                        </span>
                    @endif
                </div>
            </div>

            <!-- Santri Profile in Pass -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-3 text-center">
                    <div class="w-28 h-28 rounded-2xl bg-slate-100 border-4 border-slate-200 flex items-center justify-center text-slate-400 font-black text-3xl shadow-inner mx-auto overflow-hidden">
                        {{ substr($selectedPass->santri->nama, 0, 2) }}
                    </div>
                    <span class="text-xs font-mono font-bold text-slate-500 mt-2 block">NIS: {{ $selectedPass->santri->nis }}</span>
                </div>

                <div class="md:col-span-9 space-y-2.5">
                    <h3 class="text-2xl font-black text-slate-900 leading-tight">{{ $selectedPass->santri->nama }}</h3>
                    <div class="flex flex-wrap gap-2 text-xs">
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 font-semibold text-slate-700">Kelas: {{ $selectedPass->santri->kelas->nama ?? '-' }}</span>
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 font-semibold text-slate-700">Kamar: {{ $selectedPass->santri->kamar->nama ?? '-' }}</span>
                        <span class="px-2.5 py-1 rounded-lg bg-purple-100 font-bold text-purple-800 uppercase">Kategori: {{ str_replace('_', ' ', $selectedPass->kategori) }}</span>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1">
                        <div><strong class="text-slate-600">Alasan Izin:</strong> {{ $selectedPass->alasan }}</div>
                        <div><strong class="text-slate-600">Disetujui Oleh:</strong> {{ $selectedPass->approver->name ?? '-' }} ({{ $selectedPass->tgl_disetujui?->format('d/m/Y H:i') }})</div>
                        <div class="grid grid-cols-2 gap-2 pt-1 border-t border-slate-200 font-semibold">
                            <span class="text-slate-700">Estimasi Keluar: {{ $selectedPass->tgl_mulai_rencana->format('d/m/Y H:i') }}</span>
                            <span class="text-rose-700 font-bold">Wajib Kembali: {{ $selectedPass->tgl_kembali_rencana->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Big Checkpoint Buttons -->
            <div class="pt-4 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-4">
                
                <!-- 1. Tombol TAP KELUAR -->
                <div>
                    @if($selectedPass->status === 'disetujui')
                        <form method="POST" action="{{ route('satpam.tap_keluar', $selectedPass->id) }}" class="space-y-2">
                            @csrf
                            <input type="text" name="catatan" placeholder="Catatan satpam saat keluar (opsional: didampingi ayah)..." class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs">
                            <button type="submit" class="w-full py-4 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-base transition shadow-xl shadow-emerald-600/30 flex items-center justify-center space-x-2">
                                <i class="fa-solid fa-door-open text-xl"></i>
                                <span>TAP KELUAR GERBANG</span>
                            </button>
                        </form>
                    @else
                        <button disabled class="w-full py-4 rounded-2xl bg-slate-100 text-slate-400 font-black text-sm cursor-not-allowed">
                            <i class="fa-solid fa-check-circle mr-1"></i> Sudah Tap Keluar ({{ $selectedPass->waktu_keluar_aktual?->format('H:i d/m') }})
                        </button>
                    @endif
                </div>

                <!-- 2. Tombol TAP KEMBALI -->
                <div>
                    @if($selectedPass->status === 'berjalan')
                        <form method="POST" action="{{ route('satpam.tap_kembali', $selectedPass->id) }}" class="space-y-2">
                            @csrf
                            <input type="text" name="catatan" placeholder="Catatan satpam saat santri kembali..." class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs">
                            <button type="submit" class="w-full py-4 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-black text-base transition shadow-xl shadow-blue-600/30 flex items-center justify-center space-x-2">
                                <i class="fa-solid fa-house-chimney-user text-xl"></i>
                                <span>TAP KEMBALI ASRAMA</span>
                            </button>
                        </form>
                    @else
                        <button disabled class="w-full py-4 rounded-2xl bg-slate-100 text-slate-400 font-black text-sm cursor-not-allowed">
                            @if($selectedPass->status === 'disetujui')
                                Santri Belum Keluar
                            @else
                                <i class="fa-solid fa-check-double mr-1"></i> Sudah Selesai / Kembali
                            @endif
                        </button>
                    @endif
                </div>

            </div>
        </div>
    @elseif(request('code'))
        <div class="p-6 rounded-2xl bg-rose-50 border border-rose-300 text-center text-rose-900 space-y-2">
            <i class="fa-solid fa-circle-exclamation text-3xl text-rose-600"></i>
            <h3 class="text-base font-bold">Surat Jalan Tidak Ditemukan!</h3>
            <p class="text-xs text-rose-700">Kode "{{ request('code') }}" tidak cocok dengan surat izin terdaftar manapun.</p>
        </div>
    @endif

    <!-- 2 Column Section: Active Out Passes & Gate Checkpoint Log -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Santri Sedang Di Luar Gerbang -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-4">
            <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center">
                    <i class="fa-solid fa-person-walking-dashed-line-arrow-right text-rose-600 mr-2"></i> Santri Masih di Luar Gerbang
                </h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-rose-100 text-rose-800">
                    {{ $activeOutPasses->count() }} Orang
                </span>
            </div>

            <div class="space-y-3">
                @forelse($activeOutPasses as $out)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <div>
                            <span class="font-bold text-sm text-slate-900 block leading-tight">{{ $out->santri->nama ?? 'Santri' }}</span>
                            <span class="text-xs text-slate-500 font-mono">{{ $out->nomor_surat }} &bull; {{ $out->santri->kamar->nama ?? '-' }}</span>
                            <span class="text-[11px] text-rose-700 block font-semibold mt-1">
                                Wajib Kembali: {{ $out->tgl_kembali_rencana->format('H:i d/m/Y') }}
                            </span>
                        </div>
                        <a href="{{ route('satpam.gate', ['code' => $out->nomor_surat]) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition">
                            Pilih & Tap
                        </a>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-6">Tidak ada santri yang sedang berada di luar gerbang.</p>
                @endforelse
            </div>
        </div>

        <!-- Log Checkpoint Gerbang Terkini -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-4">
            <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center">
                    <i class="fa-solid fa-list-check text-slate-600 mr-2"></i> Riwayat Tap Gerbang Terkini
                </h2>
                <span class="text-xs text-slate-400">10 Checkpoint Terakhir</span>
            </div>

            <div class="space-y-2.5">
                @forelse($recentGateLogs as $log)
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs flex items-center justify-between">
                        <div>
                            <span class="font-bold text-slate-800">{{ $log->santri->nama ?? 'Santri' }}</span>
                            <span class="text-[10px] text-slate-500 block font-mono">
                                Keluar: {{ $log->waktu_keluar_aktual?->format('H:i') }} | Kembali: {{ $log->waktu_kembali_aktual ? $log->waktu_kembali_aktual->format('H:i') : 'Belum' }}
                            </span>
                        </div>
                        <div>
                            @if($log->is_terlambat)
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-rose-600 text-white">TERLAMBAT {{ $log->durasi_terlambat_menit }}M</span>
                            @elseif($log->waktu_kembali_aktual)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">TEPAT WAKTU</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-900">DI LUAR</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-6">Belum ada riwayat tap gerbang.</p>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Modal Camera Scanner -->
    <div x-show="scannerOpen" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" x-cloak>
        <div @click.away="closeCameraScanner()" class="bg-white rounded-3xl max-w-sm w-full p-5 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-camera text-indigo-600 mr-2"></i> Scan QR Surat Jalan Santri
                </h3>
                <button type="button" @click="closeCameraScanner()" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <div class="my-3 overflow-hidden rounded-2xl bg-black aspect-square flex items-center justify-center relative">
                <div id="gate-camera-preview" class="w-full h-full"></div>
            </div>
            <p class="text-xs text-slate-500 text-center">Arahkan kamera ke QR Code Surat Jalan</p>
            <button type="button" @click="closeCameraScanner()" class="mt-3 w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                Tutup Kamera
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
function gateApp() {
    return {
        scanInput: '{{ request('code') }}',
        scannerOpen: false,
        html5QrCode: null,

        openCameraScanner() {
            this.scannerOpen = true;
            this.$nextTick(() => {
                if (!this.html5QrCode) {
                    this.html5QrCode = new Html5Qrcode("gate-camera-preview");
                }
                this.html5QrCode.start(
                    { facingMode: "environment" },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    (decodedText) => {
                        this.closeCameraScanner();
                        window.location.href = "{{ route('satpam.gate') }}?code=" + encodeURIComponent(decodedText);
                    },
                    (errorMessage) => {}
                ).catch(err => {
                    console.warn("Gate camera error:", err);
                    alert("Tidak dapat mengakses kamera: " + err);
                    this.scannerOpen = false;
                });
            });
        },

        closeCameraScanner() {
            if (this.html5QrCode && this.html5QrCode.isScanning) {
                this.html5QrCode.stop().then(() => {
                    this.scannerOpen = false;
                }).catch(() => {
                    this.scannerOpen = false;
                });
            } else {
                this.scannerOpen = false;
            }
        }
    }
}
</script>
@endpush
@endsection
