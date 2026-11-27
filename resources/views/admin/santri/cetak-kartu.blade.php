<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Santri Digital - {{ $santri->nama }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @media print {
            body { background: white !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .card-container { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
        }
    </style>
</head>
<body class="bg-slate-200 min-h-screen flex flex-col items-center justify-center p-4">

    <!-- Top Action Buttons (Hidden on Print) -->
    <div class="mb-6 flex items-center space-x-3 no-print">
        <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-sm flex items-center space-x-2 shadow-lg transition">
            <i class="fa-solid fa-print"></i>
            <span>Cetak Kartu Santri (PDF / Print)</span>
        </button>
        <button onclick="window.close()" class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold text-sm shadow transition">
            Tutup
        </button>
    </div>

    <!-- ID Card Container (CR80 Standard Ratio approx 85.6mm x 53.98mm) -->
    <div class="card-container w-[340px] h-[520px] rounded-2xl bg-white shadow-2xl overflow-hidden border border-slate-300 relative flex flex-col justify-between">
        
        <!-- Header Pesantren -->
        <div class="bg-gradient-to-r from-emerald-800 to-brand-900 p-4 text-center text-white relative">
            <div class="w-10 h-10 mx-auto rounded-xl bg-emerald-400 text-slate-950 flex items-center justify-center text-xl font-black mb-1 shadow-inner">
                <i class="fa-solid fa-mosque"></i>
            </div>
            <h1 class="text-xs font-black tracking-wider uppercase">Pondok Pesantren Modern</h1>
            <h2 class="text-sm font-extrabold text-emerald-300 tracking-tight">AL-IKHLAS</h2>
            <p class="text-[9px] text-emerald-100 opacity-80">KARTU SANTRI DIGITAL & CASHLESS</p>
            <div class="absolute -bottom-2.5 left-0 right-0 h-5 bg-white rounded-t-2xl"></div>
        </div>

        <!-- Body: Photo & Identity -->
        <div class="px-6 text-center space-y-3 z-10">
            <!-- Santri Avatar / Photo Frame -->
            <div class="relative inline-block mx-auto">
                <div class="w-24 h-24 rounded-2xl bg-slate-100 border-4 border-emerald-500 shadow-md flex items-center justify-center text-slate-400 overflow-hidden mx-auto">
                    @if($santri->foto)
                        <img src="{{ asset('storage/' . $santri->foto) }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-3xl font-black text-emerald-800">{{ substr($santri->nama, 0, 2) }}</span>
                    @endif
                </div>
                <span class="absolute -bottom-1.5 left-1/2 -translate-x-1/2 px-2.5 py-0.5 rounded-full bg-emerald-600 text-white font-extrabold text-[9px] uppercase tracking-wider shadow">
                    SANTRI AKTIF
                </span>
            </div>

            <!-- Santri Details -->
            <div class="pt-1">
                <h3 class="text-base font-black text-slate-900 leading-tight">{{ $santri->nama }}</h3>
                <p class="text-xs font-mono font-bold text-emerald-800 mt-0.5">NIS: {{ $santri->nis }}</p>
                <div class="flex items-center justify-center space-x-2 text-[11px] text-slate-500 mt-1">
                    <span>{{ $santri->kelas->nama ?? 'Kelas -' }}</span>
                    <span>&bull;</span>
                    <span>{{ $santri->kamar->nama ?? 'Kamar -' }}</span>
                </div>
            </div>

            <!-- Dynamic QR Code & Barcode Simulation -->
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 inline-block">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode($santri->qr_code_token) }}" alt="QR Kartu" class="w-20 h-20 mx-auto">
                <span class="text-[8px] font-mono text-slate-400 block mt-1 tracking-widest">{{ $santri->qr_code_token }}</span>
            </div>
        </div>

        <!-- Footer Card -->
        <div class="bg-slate-100 px-4 py-2.5 border-t border-slate-200 text-center">
            <div class="flex items-center justify-between text-[10px] text-slate-500">
                <span class="font-mono">RFID: {{ $santri->rfid_card_id ?? 'N/A' }}</span>
                <span class="font-semibold text-emerald-800">SIMPES PAY</span>
            </div>
            <p class="text-[8px] text-slate-400 mt-0.5">Kartu ini berlaku sebagai tanda pengenal resmi, akses gerbang, & dompet belanja kantin.</p>
        </div>

    </div>

</body>
</html>
