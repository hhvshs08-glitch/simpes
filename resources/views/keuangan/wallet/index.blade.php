@extends('layouts.app')

@section('title', 'Dompet Santri & Ledger Audit')

@section('content')
<div class="space-y-6" x-data="{ openTopupModal: false, selectedSantriId: '', selectedSantriNama: '' }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Audit Dompet Digital & Top-Up Saldo</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Sistem pembukuan mutasi debit/kredit immutable untuk mencegah manipulasi angka saldo.</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                <i class="fa-solid fa-lock mr-1 text-emerald-600"></i> Double-Entry Ledger Protection
            </span>
        </div>
    </div>

    <!-- 2 Column Layout: Wallets List vs Ledger Mutation Feed -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left: Wallets Table -->
        <div class="lg:col-span-5 bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-users text-emerald-600 mr-2"></i> Saldo Santri Aktif
                </h2>
                <span class="text-xs text-slate-400 font-medium">{{ $wallets->total() }} Santri</span>
            </div>

            <!-- Santri Wallet Search -->
            <form method="GET" action="{{ route('keuangan.wallet.index') }}">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="fa-solid fa-search text-xs"></i>
                    </span>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari santri..." class="w-full bg-slate-50 border border-slate-300 rounded-xl py-1.5 pl-9 pr-3 text-xs">
                </div>
            </form>

            <div class="space-y-3 max-h-[600px] overflow-y-auto pr-1">
                @forelse($wallets as $wallet)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 hover:border-emerald-400 transition flex items-center justify-between">
                        <div>
                            <span class="font-bold text-sm text-slate-900 block leading-tight">{{ $wallet->santri->nama ?? 'Santri' }}</span>
                            <span class="text-xs text-slate-500 font-mono">NIS: {{ $wallet->santri->nis ?? '-' }} &bull; {{ $wallet->santri->kelas->nama ?? '-' }}</span>
                            <div class="mt-1 flex items-center space-x-2 text-[11px]">
                                <span class="font-black text-emerald-700 text-sm">Rp {{ number_format($wallet->current_balance, 0, ',', '.') }}</span>
                                <span class="text-slate-400">&bull; Limit: Rp {{ number_format($wallet->santri->daily_spending_limit ?? 0, 0, ',', '.') }}/hr</span>
                            </div>
                        </div>
                        <button type="button" @click="selectedSantriId = '{{ $wallet->santri_id }}'; selectedSantriNama = '{{ addslashes($wallet->santri->nama ?? '') }}'; openTopupModal = true" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs transition shadow-sm flex items-center space-x-1">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                            <span>Top-Up</span>
                        </button>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">Tidak ada data dompet.</p>
                @endforelse
            </div>

            @if($wallets->hasPages())
                <div class="pt-3 border-t border-slate-100">
                    {{ $wallets->links() }}
                </div>
            @endif
        </div>

        <!-- Right: Ledger Transactions Table -->
        <div class="lg:col-span-7 bg-white rounded-2xl shadow-sm border border-slate-200 p-5 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-list-check text-blue-600 mr-2"></i> Riwayat Mutasi Buku Besar (Audit Ledger)
                </h2>
                <span class="text-[11px] font-semibold text-slate-400">Debit / Kredit</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] border-b border-slate-200">
                        <tr>
                            <th class="py-2.5 px-3">Ref & Waktu</th>
                            <th class="py-2.5 px-3">Santri</th>
                            <th class="py-2.5 px-3">Kategori</th>
                            <th class="py-2.5 px-3 text-right">Nominal</th>
                            <th class="py-2.5 px-3 text-right">Saldo Akhir</th>
                            <th class="py-2.5 px-3">Metode</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentTransactions as $tx)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-3 whitespace-nowrap">
                                    <span class="font-mono font-bold text-slate-500 block text-[11px]">{{ $tx->reference_no }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $tx->created_at->format('d/m/Y H:i') }}</span>
                                </td>
                                <td class="py-2.5 px-3 font-semibold text-slate-800">
                                    {{ $tx->santri->nama ?? '-' }}
                                </td>
                                <td class="py-2.5 px-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $tx->type === 'credit' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $tx->category }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-right font-extrabold whitespace-nowrap {{ $tx->type === 'credit' ? 'text-emerald-700' : 'text-slate-900' }}">
                                    {{ $tx->type === 'credit' ? '+' : '-' }}Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-600 whitespace-nowrap">
                                    Rp {{ number_format($tx->balance_after, 0, ',', '.') }}
                                </td>
                                <td class="py-2.5 px-3 text-[11px] text-slate-500 whitespace-nowrap uppercase">
                                    {{ str_replace('_', ' ', $tx->payment_method) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400">Belum ada mutasi ledger tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($recentTransactions->hasPages())
                <div class="pt-3 border-t border-slate-100">
                    {{ $recentTransactions->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Top-Up Dompet Santri -->
    <div x-show="openTopupModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm" x-cloak>
        <div @click.away="openTopupModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-wallet text-emerald-600 mr-2"></i> Top-Up Saldo Dompet Santri
                </h3>
                <button @click="openTopupModal = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('keuangan.wallet.topup') }}" class="mt-4 space-y-4">
                @csrf
                <input type="hidden" name="santri_id" :value="selectedSantriId">

                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-xs text-slate-500 block">Penerima Top-Up:</span>
                    <span class="text-sm font-bold text-slate-900" x-text="selectedSantriNama"></span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal Top-Up (Rp) *</label>
                    <div class="grid grid-cols-3 gap-2 mb-2">
                        <button type="button" @click="$refs.amountInput.value = 25000" class="py-1.5 px-2 bg-slate-100 hover:bg-emerald-100 text-slate-700 font-bold text-xs rounded-lg transition">25.000</button>
                        <button type="button" @click="$refs.amountInput.value = 50000" class="py-1.5 px-2 bg-slate-100 hover:bg-emerald-100 text-slate-700 font-bold text-xs rounded-lg transition">50.000</button>
                        <button type="button" @click="$refs.amountInput.value = 100000" class="py-1.5 px-2 bg-slate-100 hover:bg-emerald-100 text-slate-700 font-bold text-xs rounded-lg transition">100.000</button>
                    </div>
                    <input type="number" x-ref="amountInput" name="amount" required step="5000" min="5000" placeholder="Nominal Rp" class="w-full bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-sm font-black text-slate-900">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Metode Pembayaran *</label>
                    <select name="payment_method" required class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm">
                        <option value="cash">Tunai (Cash di Kantor)</option>
                        <option value="midtrans_qris">Payment Gateway (QRIS Otomatis)</option>
                        <option value="midtrans_va">Payment Gateway (Virtual Account)</option>
                        <option value="transfer_manual">Transfer Manual Bank</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan (Opsional)</label>
                    <input type="text" name="description" placeholder="Titipan jajan dari orang tua..." class="w-full bg-slate-50 border border-slate-300 rounded-xl py-2 px-3 text-xs sm:text-sm">
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openTopupModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-slate-950 font-black text-xs shadow-sm">
                        Konfirmasi Top-Up
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
