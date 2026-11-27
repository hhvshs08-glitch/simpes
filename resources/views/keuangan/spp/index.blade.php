@extends('layouts.app')

@section('title', 'Kelola Tagihan SPP')

@section('content')
<div class="space-y-6" x-data="{ openModalGenerate: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Manajemen Tagihan E-SPP</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Generate tagihan bulanan santri dan kirimkan pengingat otomatis ke nomor WhatsApp orang tua.</p>
        </div>
        <div class="flex items-center space-x-2">
            <button @click="openModalGenerate = true" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs sm:text-sm transition flex items-center space-x-2 shadow-sm">
                <i class="fa-solid fa-plus-circle"></i>
                <span>Generate Tagihan Massal</span>
            </button>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('keuangan.spp.index') }}" class="grid grid-cols-2 sm:grid-cols-12 gap-3">
            <div class="col-span-2 sm:col-span-4">
                <select name="status" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm text-slate-800">
                    <option value="">Semua Status Pembayaran</option>
                    <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Belum Lunas (Unpaid)</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                </select>
            </div>
            <div class="col-span-1 sm:col-span-3">
                <select name="bulan" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm text-slate-800">
                    <option value="">Semua Bulan</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>Bulan {{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-span-1 sm:col-span-3">
                <select name="tahun" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-xs sm:text-sm text-slate-800">
                    <option value="">Semua Tahun</option>
                    <option value="2026" {{ request('tahun') == '2026' ? 'selected' : '' }}>2026</option>
                    <option value="2025" {{ request('tahun') == '2025' ? 'selected' : '' }}>2025</option>
                </select>
            </div>
            <div class="col-span-2 flex space-x-2">
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 px-4 rounded-xl text-xs sm:text-sm transition">
                    Filter
                </button>
                @if(request()->anyFilled(['status', 'bulan', 'tahun']))
                    <a href="{{ route('keuangan.spp.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold py-2 px-3 rounded-xl text-xs flex items-center justify-center">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Bills Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-[11px] border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Kode & Santri</th>
                        <th class="py-3 px-4">Pos Tagihan</th>
                        <th class="py-3 px-4">Periode</th>
                        <th class="py-3 px-4">Nominal</th>
                        <th class="py-3 px-4">Status & Waktu</th>
                        <th class="py-3 px-4">Metode Bayar</th>
                        <th class="py-3 px-4 text-center">Pengingat WA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bills as $bill)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4">
                                <span class="font-mono text-xs font-bold text-slate-400 block">{{ $bill->kode_tagihan }}</span>
                                <span class="font-bold text-slate-900 block leading-tight">{{ $bill->santri->nama ?? 'Santri' }}</span>
                                <span class="text-[11px] text-slate-500">{{ $bill->santri->kelas->nama ?? '-' }}</span>
                            </td>

                            <td class="py-3.5 px-4 font-semibold text-slate-700">
                                {{ $bill->tarif->nama_pos }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800">{{ $bill->month_name }} {{ $bill->periode_tahun }}</span>
                                <span class="text-[10px] text-slate-400 block">Due: {{ $bill->due_date->format('d/m/Y') }}</span>
                            </td>

                            <td class="py-3.5 px-4 font-extrabold text-slate-900">
                                Rp {{ number_format($bill->nominal_tagihan, 0, ',', '.') }}
                            </td>

                            <td class="py-3.5 px-4">
                                @if($bill->status === 'paid')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <i class="fa-solid fa-check mr-1 mt-0.5"></i> LUNAS
                                    </span>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">{{ $bill->paid_at?->format('d/m/Y H:i') }}</span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                        <i class="fa-solid fa-clock mr-1 mt-0.5"></i> BELUM LUNAS
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 text-xs font-medium text-slate-600">
                                {{ $bill->payment_method ?? '-' }}
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                @if($bill->status === 'unpaid')
                                    <div class="flex items-center justify-center space-x-1.5">
                                        <form method="POST" action="{{ route('keuangan.spp.reminder', $bill->id) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center space-x-1 px-2.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition shadow-sm" title="Kirim Pengingat Tagihan via WhatsApp">
                                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                                <span>WA</span>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('keuangan.spp.simulate_gateway', $bill->id) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center space-x-1 px-2.5 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs transition shadow-sm" title="Simulasi Pembayaran Otomatis Midtrans Gateway">
                                                <i class="fa-solid fa-qrcode text-xs"></i>
                                                <span>Bayar (Midtrans)</span>
                                            </button>
                                        </form>
                                    </div>
                                    @if($bill->wa_reminder_sent_at)
                                        <span class="text-[9px] text-slate-400 block mt-0.5">WA Terkirim: {{ $bill->wa_reminder_sent_at->format('d/m H:i') }}</span>
                                    @endif
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                <i class="fa-solid fa-file-circle-xmark text-2xl mb-2 block"></i>
                                Tidak ada data tagihan SPP.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bills->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $bills->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Generate Tagihan Massal -->
    <div x-show="openModalGenerate" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm" x-cloak>
        <div @click.away="openModalGenerate = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-wand-magic-sparkles text-emerald-600 mr-2"></i> Generate Tagihan SPP Massal
                </h3>
                <button @click="openModalGenerate = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('keuangan.spp.generate') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Pos Tarif SPP *</label>
                    <select name="spp_tarif_id" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm">
                        @foreach($tarifs as $tarif)
                            <option value="{{ $tarif->id }}">{{ $tarif->nama_pos }} (Rp {{ number_format($tarif->nominal, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Periode Bulan *</label>
                        <select name="periode_bulan" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm">
                            @for($b = 1; $b <= 12; $b++)
                                <option value="{{ $b }}" {{ $b == now()->month ? 'selected' : '' }}>Bulan {{ $b }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Periode Tahun *</label>
                        <input type="number" name="periode_tahun" value="{{ now()->year }}" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Jatuh Tempo *</label>
                    <input type="date" name="due_date" value="{{ date('Y-m-10') }}" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Target Kelas (Opsional)</label>
                    <select name="kelas_id" class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm">
                        <option value="">Semua Kelas Santri Aktif</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openModalGenerate = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs shadow-sm">
                        Proses Generate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
