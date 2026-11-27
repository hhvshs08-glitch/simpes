@extends('layouts.app')

@section('title', 'Portal Wali Santri - Mobile PWA')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{ openIzinModal: false, openPayModal: false, selectedBill: null }">

    <!-- Top Mobile Welcome Card -->
    <div class="bg-gradient-to-r from-emerald-800 via-brand-800 to-slate-900 text-white p-5 sm:p-6 rounded-3xl shadow-xl relative overflow-hidden">
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black tracking-wider uppercase bg-emerald-400 text-slate-950 mb-1.5 shadow">
                    PORTAL ORANG TUA / WALI
                </span>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight">Ahlan wa Sahlan, {{ auth()->user()->name }}</h1>
                <p class="text-xs text-emerald-200 mt-0.5">Pantau saldo jajan, tagihan SPP, perkembangan tahfidz, dan perizinan ananda tercinta.</p>
            </div>
            
            <!-- Child Selector (If multiple santris) -->
            @if($santris->count() > 1)
                <div class="flex items-center space-x-2 bg-slate-900/60 p-1.5 rounded-2xl border border-white/10 backdrop-blur-md">
                    @foreach($santris as $s)
                        <a href="{{ route('portal.index', ['santri_id' => $s->id]) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $selectedSantri?->id === $s->id ? 'bg-emerald-500 text-slate-950 font-black shadow' : 'text-slate-300 hover:text-white' }}">
                            {{ explode(' ', $s->nama)[0] }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-emerald-500/10 rounded-full blur-2xl"></div>
    </div>

    @if($selectedSantri)
        <!-- Santri Digital Card & Wallet Balance -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
            
            <!-- 1. Digital Cashless Card -->
            <div class="md:col-span-7 bg-gradient-to-br from-slate-900 to-emerald-950 text-white rounded-3xl p-6 shadow-xl border border-emerald-500/30 flex flex-col justify-between relative overflow-hidden">
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <span class="text-[10px] font-mono text-emerald-400 uppercase tracking-widest block font-bold">KARTU CASHLESS SANTRI</span>
                        <h2 class="text-xl font-black text-white mt-0.5">{{ $selectedSantri->nama }}</h2>
                        <p class="text-xs text-slate-400 font-mono">NIS: {{ $selectedSantri->nis }} &bull; {{ $selectedSantri->kelas->nama ?? '-' }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center text-xl font-black text-emerald-400 border border-white/10">
                        <i class="fa-solid fa-mosque"></i>
                    </div>
                </div>

                <!-- Saldo & Limit Display -->
                <div class="my-6 relative z-10">
                    <span class="text-xs text-slate-400 font-semibold uppercase block">Sisa Saldo Jajan:</span>
                    <div class="text-3xl sm:text-4xl font-black text-white tracking-tight flex items-baseline space-x-2">
                        <span>Rp {{ number_format($wallet?->current_balance ?? 0, 0, ',', '.') }}</span>
                        <span class="text-xs font-normal text-emerald-400">Aktif</span>
                    </div>
                </div>

                <!-- Card Footer: Daily limit & QR token -->
                <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs relative z-10">
                    <div>
                        <span class="text-[10px] text-slate-400 block">Batas Belanja Harian:</span>
                        <span class="font-bold text-emerald-300">Rp {{ number_format($selectedSantri->daily_spending_limit, 0, ',', '.') }} / hari</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-slate-400 block font-mono">ID KARTU:</span>
                        <span class="font-mono text-xs text-slate-300 font-bold">{{ $selectedSantri->rfid_card_id ?? 'RFID-ACTIVE' }}</span>
                    </div>
                </div>
            </div>

            <!-- 2. Fast Actions for Parent -->
            <div class="md:col-span-5 bg-white rounded-3xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between space-y-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center">
                        <i class="fa-solid fa-sliders text-emerald-600 mr-2"></i> Kontrol Orang Tua
                    </h3>
                    
                    <!-- Atur Limit Harian Jajan -->
                    <form method="POST" action="{{ route('portal.update_limit', $selectedSantri->id) }}" class="mt-4 space-y-2.5">
                        @csrf
                        <label class="block text-xs font-semibold text-slate-700">Atur Limit Jajan Harian Anak:</label>
                        <div class="flex space-x-2">
                            <input type="number" name="daily_limit" value="{{ (int)$selectedSantri->daily_spending_limit }}" step="5000" min="5000" max="200000" class="flex-1 bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs font-black text-slate-900">
                            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition">
                                Simpan
                            </button>
                        </div>
                        <p class="text-[10px] text-slate-400">Ananda tidak akan bisa belanja jika melewati batas harian ini.</p>
                    </form>
                </div>

                <!-- Tombol Ajukan Izin Cepat -->
                <button type="button" @click="openIzinModal = true" class="w-full py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs sm:text-sm flex items-center justify-center space-x-2 transition shadow-md shadow-emerald-600/20">
                    <i class="fa-solid fa-calendar-plus text-base"></i>
                    <span>Ajukan Izin Keluar / Pulang</span>
                </button>
            </div>

        </div>

        <!-- Section: Tagihan SPP Santri -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-file-invoice-dollar text-blue-600 mr-2"></i> Tagihan SPP Santri
                </h3>
                <span class="text-xs text-slate-400">Status Pembayaran Real-time</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse($sppBills as $bill)
                    <div class="p-4 rounded-2xl border {{ $bill->status === 'paid' ? 'bg-emerald-50/50 border-emerald-200' : 'bg-amber-50/60 border-amber-300' }} space-y-3">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="font-bold text-sm text-slate-900 block">{{ $bill->tarif->nama_pos }}</span>
                                <span class="text-xs text-slate-500">Periode: {{ $bill->month_name }} {{ $bill->periode_tahun }}</span>
                            </div>
                            @if($bill->status === 'paid')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    <i class="fa-solid fa-check mr-1"></i> LUNAS
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-300">
                                    BELUM LUNAS
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-slate-200/60 text-xs">
                            <div>
                                <span class="text-[10px] text-slate-400 block">Nominal Tagihan:</span>
                                <span class="text-base font-black text-slate-900">Rp {{ number_format($bill->nominal_tagihan, 0, ',', '.') }}</span>
                            </div>

                            @if($bill->status === 'unpaid')
                                <button type="button" @click="selectedBill = {{ json_encode($bill) }}; openPayModal = true" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs transition shadow-sm">
                                    Bayar Sekarang &rarr;
                                </button>
                            @else
                                <span class="text-[10px] text-emerald-800 font-semibold">Dibayar: {{ $bill->paid_at?->format('d/m/Y') }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="col-span-2 text-xs text-slate-400 text-center py-4">Belum ada tagihan SPP untuk santri ini.</p>
                @endforelse
            </div>
        </div>

        <!-- 2 Column Section: Tahfidz Progress & Canteen History -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Tahfidz Progress -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 flex items-center">
                        <i class="fa-solid fa-book-quran text-teal-600 mr-2"></i> Perkembangan Hafalan Al-Qur'an
                    </h3>
                    <span class="text-xs text-slate-400">Laporan Musyrif</span>
                </div>

                <div class="space-y-3">
                    @forelse($tahfidzRecords as $tahfidz)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs text-slate-900">
                                    {{ $tahfidz->surah_mulai }} (Ayat {{ $tahfidz->ayat_mulai }}) - {{ $tahfidz->surah_selesai }} (Ayat {{ $tahfidz->ayat_selesai }})
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $tahfidz->predikat_badge }}">
                                    {{ strtoupper($tahfidz->predikat) }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-slate-500">
                                <span class="font-semibold text-teal-700">Juz {{ $tahfidz->juz }} ({{ $tahfidz->total_halaman }} Halaman &bull; {{ strtoupper($tahfidz->jenis) }})</span>
                                <span>{{ $tahfidz->tanggal->format('d M Y') }}</span>
                            </div>
                            @if($tahfidz->catatan)
                                <p class="text-[11px] text-slate-600 italic bg-white p-2 rounded-lg border border-slate-100 mt-1">
                                    "{{ $tahfidz->catatan }}" &mdash; <span class="font-medium text-slate-400">{{ $tahfidz->musyrif->name ?? 'Ustadz' }}</span>
                                </p>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-6">Belum ada catatan setoran tahfidz.</p>
                    @endforelse
                </div>
            </div>

            <!-- Canteen Ledger History -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 flex items-center">
                        <i class="fa-solid fa-receipt text-emerald-600 mr-2"></i> Riwayat Belanja & Mutasi Dompet
                    </h3>
                    <span class="text-xs text-slate-400">Transparansi Dana</span>
                </div>

                <div class="space-y-3">
                    @forelse($recentTransactions as $tx)
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-xs {{ $tx->type === 'credit' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    <i class="fa-solid {{ $tx->type === 'credit' ? 'fa-arrow-down' : 'fa-basket-shopping' }}"></i>
                                </div>
                                <div>
                                    <span class="font-bold text-xs sm:text-sm text-slate-900 block leading-tight">{{ $tx->description }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $tx->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-black text-xs sm:text-sm block {{ $tx->type === 'credit' ? 'text-emerald-700' : 'text-slate-900' }}">
                                    {{ $tx->type === 'credit' ? '+' : '-' }}Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                </span>
                                <span class="text-[9px] text-slate-400 font-mono">Sisa: Rp {{ number_format($tx->balance_after, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-6">Belum ada riwayat transaksi belanja kantin.</p>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Section: Status E-Perizinan Santri -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-route text-purple-600 mr-2"></i> Riwayat & Surat Jalan Perizinan
                </h3>
                <button @click="openIzinModal = true" class="text-xs font-bold text-emerald-700 hover:text-emerald-900">
                    + Ajukan Izin Baru
                </button>
            </div>

            <div class="space-y-3">
                @forelse($perizinans as $izin)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="font-mono text-xs font-bold text-slate-500">{{ $izin->nomor_surat }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-purple-100 text-purple-800">
                                    {{ str_replace('_', ' ', $izin->kategori) }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-800 font-semibold mt-1">"{{ $izin->alasan }}"</p>
                            <span class="text-[11px] text-slate-500 block mt-0.5">
                                Berangkat: {{ $izin->tgl_mulai_rencana->format('d/m/Y H:i') }} &bull; Wajib Kembali: {{ $izin->tgl_kembali_rencana->format('d/m/Y H:i') }}
                            </span>
                        </div>

                        <div class="text-left sm:text-right">
                            @if($izin->status === 'berjalan')
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-900 border border-amber-300">
                                    <i class="fa-solid fa-person-walking mr-1 mt-0.5"></i> SEDANG DI LUAR
                                </span>
                            @elseif($izin->status === 'disetujui')
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                    DISETUJUI (SIAP KELUAR)
                                </span>
                            @elseif($izin->status === 'kembali')
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                    SELESAI (SUDAH KEMBALI)
                                </span>
                            @elseif($izin->status === 'terlambat')
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-rose-600 text-white">
                                    TERLAMBAT {{ $izin->durasi_terlambat_menit }} MENIT
                                </span>
                            @else
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-slate-200 text-slate-700">
                                    MENUNGGU PERSETUJUAN
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-6">Belum ada pengajuan izin.</p>
                @endforelse
            </div>
        </div>

        <!-- Section: Presensi Sholat Jama'ah Santri -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-mosque text-indigo-600 mr-2"></i> Presensi Sholat Fardhu Jama'ah
                </h3>
                <span class="text-xs text-slate-400">Monitoring Asrama</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                @forelse($sholatRecords as $sholat)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-xs uppercase text-slate-800">
                                @if($sholat->waktu_sholat === 'subuh') 🌅 Subuh
                                @elseif($sholat->waktu_sholat === 'dzuhur') ☀️ Dzuhur
                                @elseif($sholat->waktu_sholat === 'ashar') 🌤️ Ashar
                                @elseif($sholat->waktu_sholat === 'maghrib') 🌇 Maghrib
                                @else 🌙 Isya @endif
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase border {{ $sholat->status_badge }}">
                                {{ $sholat->status }}
                            </span>
                        </div>
                        <div class="text-[11px] text-slate-500 font-medium">
                            {{ $sholat->tanggal->format('d M Y') }}
                        </div>
                        @if($sholat->catatan)
                            <p class="text-[10px] text-slate-600 italic bg-white p-1.5 rounded-lg border border-slate-100">
                                "{{ $sholat->catatan }}"
                            </p>
                        @endif
                    </div>
                @empty
                    <p class="col-span-full text-xs text-slate-400 text-center py-6">Belum ada data presensi sholat untuk ananda.</p>
                @endforelse
            </div>
        </div>

        <!-- Section: Buku Saku Kedisiplinan & Prestasi Santri -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center space-x-2">
                    <h3 class="text-base font-bold text-slate-900 flex items-center">
                        <i class="fa-solid fa-award text-amber-500 mr-2"></i> Buku Saku Disiplin & Prestasi
                    </h3>
                </div>
                <div class="flex items-center space-x-1.5">
                    <span class="text-xs text-slate-500 font-medium">Skor Poin:</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ $totalPoinKedisiplinan >= 0 ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-rose-100 text-rose-800 border border-rose-300' }}">
                        {{ $totalPoinKedisiplinan > 0 ? "+{$totalPoinKedisiplinan}" : $totalPoinKedisiplinan }} Poin
                    </span>
                </div>
            </div>

            <div class="space-y-2.5">
                @forelse($kedisiplinanRecords as $disiplin)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center font-bold text-xs {{ $disiplin->kategori === 'prestasi' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                <i class="fa-solid {{ $disiplin->kategori === 'prestasi' ? 'fa-trophy' : 'fa-triangle-exclamation' }}"></i>
                            </div>
                            <div>
                                <span class="font-bold text-xs sm:text-sm text-slate-900 block leading-tight">{{ $disiplin->nama_kegiatan }}</span>
                                <span class="text-[10px] text-slate-400">
                                    {{ $disiplin->tanggal->format('d/m/Y') }} &bull; {{ $disiplin->tindakan_hukuman ?: ($disiplin->kategori === 'prestasi' ? 'Apresiasi' : 'Teguran') }}
                                </span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-black text-xs sm:text-sm block {{ $disiplin->poin >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $disiplin->poin > 0 ? "+{$disiplin->poin}" : $disiplin->poin }} Poin
                            </span>
                            <span class="text-[9px] uppercase font-bold text-slate-400">{{ $disiplin->kategori }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-6">Belum ada catatan pelanggaran atau prestasi untuk ananda.</p>
                @endforelse
            </div>
        </div>

    @endif

    <!-- Modal Ajukan Izin Baru -->
    <div x-show="openIzinModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm" x-cloak>
        <div @click.away="openIzinModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-calendar-plus text-emerald-600 mr-2"></i> Form Permohonan Izin Santri
                </h3>
                <button @click="openIzinModal = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('portal.store_izin', $selectedSantri->id) }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Izin *</label>
                    <select name="kategori" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm">
                        <option value="keluar_kompleks">Keluar Kompleks (Periksa Dokter / Acara Singkat)</option>
                        <option value="pulang">Pulang ke Rumah</option>
                        <option value="sakit">Istirahat Sakit</option>
                        <option value="sambangan">Sambangan Wali</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alasan Permohonan Izin *</label>
                    <textarea name="alasan" required rows="3" placeholder="Sebutkan keperluan mendesak..." class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Rencana Berangkat *</label>
                        <input type="datetime-local" name="tgl_mulai_rencana" required value="{{ date('Y-m-d\TH:i') }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Rencana Kembali *</label>
                        <input type="datetime-local" name="tgl_kembali_rencana" required value="{{ date('Y-m-d\TH:i', strtotime('+1 day')) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs">
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openIzinModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs shadow-sm">Kirim Permohonan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Bayar Tagihan SPP -->
    <div x-show="openPayModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm" x-cloak>
        <div @click.away="openPayModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-file-invoice-dollar text-emerald-600 mr-2"></i> Pembayaran Tagihan SPP
                </h3>
                <button @click="openPayModal = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form method="POST" :action="'{{ url('portal/spp') }}/' + selectedBill?.id + '/pay'" class="mt-4 space-y-4">
                @csrf
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs space-y-1">
                    <span class="text-slate-500 block">Tagihan:</span>
                    <span class="text-sm font-bold text-slate-900 block" x-text="selectedBill?.tarif?.nama_pos"></span>
                    <div class="pt-1 flex justify-between text-slate-700">
                        <span>Nominal Tagihan:</span>
                        <strong class="text-slate-900" x-text="'Rp ' + Number(selectedBill?.nominal_tagihan || 0).toLocaleString('id-ID')"></strong>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Pilih Metode Pembayaran *</label>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center p-3 rounded-xl border border-slate-200 hover:border-emerald-500 cursor-pointer bg-white">
                            <input type="radio" name="payment_method" value="wallet" checked class="text-emerald-600">
                            <div class="ml-3 flex-1 flex justify-between items-center">
                                <div>
                                    <span class="font-bold text-slate-900 block">Potong Saldo Dompet Santri</span>
                                    <span class="text-[10px] text-slate-400">Saldo saat ini: Rp {{ number_format($wallet?->current_balance ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <i class="fa-solid fa-wallet text-emerald-600 text-base"></i>
                            </div>
                        </label>

                        <label class="flex items-center p-3 rounded-xl border border-slate-200 hover:border-emerald-500 cursor-pointer bg-white">
                            <input type="radio" name="payment_method" value="gateway" class="text-emerald-600">
                            <div class="ml-3 flex-1 flex justify-between items-center">
                                <div>
                                    <span class="font-bold text-slate-900 block">Payment Gateway (QRIS / Virtual Account)</span>
                                    <span class="text-[10px] text-slate-400">Midtrans / Xendit terverifikasi otomatis</span>
                                </div>
                                <i class="fa-solid fa-qrcode text-blue-600 text-base"></i>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openPayModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs shadow-sm">Bayar Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
