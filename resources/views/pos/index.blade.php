@extends('layouts.app')

@section('title', 'Kantin Cashless POS')

@section('content')
<div class="h-full flex flex-col space-y-4" x-data="posApp()">

    <!-- Top Status Bar -->
    <div class="flex items-center justify-between bg-slate-900 text-white p-4 rounded-2xl shadow-md">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-500 text-slate-950 flex items-center justify-center text-xl font-black">
                <i class="fa-solid fa-cash-register"></i>
            </div>
            <div>
                <h1 class="text-base sm:text-lg font-black tracking-tight">Kantin & Koperasi Cashless (POS)</h1>
                <p class="text-xs text-emerald-400 font-medium">Kasir: {{ auth()->user()->name }}</p>
            </div>
        </div>

        <div class="flex items-center space-x-2">
            <span class="hidden sm:inline-flex px-3 py-1 rounded-full text-xs font-bold bg-slate-800 text-slate-300 border border-slate-700">
                <i class="fa-solid fa-wifi text-emerald-400 mr-1.5"></i> Mode Real-time PIN Security
            </span>
        </div>
    </div>

    <!-- Main Grid: Product Catalog (Left) + Cart & Santri Scanner (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 flex-1">
        
        <!-- Left: Product Catalog -->
        <div class="lg:col-span-7 bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex flex-col">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center">
                    <i class="fa-solid fa-utensils text-emerald-600 mr-2"></i> Menu Kantin Cepat
                </h2>
                <span class="text-xs text-slate-400">Klik item untuk menambah</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 overflow-y-auto max-h-[580px] p-1">
                @foreach($canteenItems as $item)
                    <button type="button" @click="addItem({{ json_encode($item) }})" class="p-4 rounded-2xl bg-slate-50 hover:bg-emerald-50/80 border border-slate-200 hover:border-emerald-400 transition text-left flex flex-col justify-between group h-32 active:scale-95 shadow-sm">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">{{ $item['category'] }}</span>
                            <span class="font-bold text-xs sm:text-sm text-slate-900 group-hover:text-emerald-900 line-clamp-2 mt-0.5">{{ $item['name'] }}</span>
                        </div>
                        <div class="flex items-center justify-between mt-2 pt-2 border-t border-slate-200/60">
                            <span class="text-xs sm:text-sm font-black text-emerald-700">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                            <span class="w-6 h-6 rounded-lg bg-emerald-600 text-slate-950 font-black text-xs flex items-center justify-center group-hover:scale-110 transition">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Right: Scanner & Cart -->
        <div class="lg:col-span-5 flex flex-col space-y-4">
            
            <!-- 1. Santri Card Scanner -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
                <label class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                    <span><i class="fa-solid fa-qrcode text-emerald-600 mr-1.5"></i> Scan Kartu / NIS Santri</span>
                    <span class="text-[10px] text-slate-400">Arahkan scanner / ketik NIS</span>
                </label>
                <div class="flex space-x-2">
                    <input type="text" x-model="searchCode" @keydown.enter.prevent="searchSantri()" placeholder="Tempel kartu RFID / Scan QR / Ketik 2026001..." class="flex-1 bg-slate-50 border border-slate-300 focus:border-emerald-500 rounded-xl py-2 px-3 text-sm font-mono text-slate-900">
                    <button type="button" @click="openCameraScanner()" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs rounded-xl transition flex items-center space-x-1" title="Scan dengan Kamera HP/Laptop">
                        <i class="fa-solid fa-camera"></i>
                        <span class="hidden sm:inline">Kamera</span>
                    </button>
                    <button type="button" @click="searchSantri()" :disabled="isLoadingSantri" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition flex items-center space-x-1">
                        <i class="fa-solid fa-search" x-show="!isLoadingSantri"></i>
                        <i class="fa-solid fa-spinner fa-spin" x-show="isLoadingSantri" x-cloak></i>
                        <span class="hidden sm:inline">Cari</span>
                    </button>
                </div>

                <!-- Santri Identified Info Box -->
                <div x-show="santri" x-cloak class="mt-3 p-3.5 rounded-xl bg-emerald-50 border border-emerald-300 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-sm font-black text-emerald-950 block" x-text="santri?.nama"></span>
                            <span class="text-xs text-emerald-700 font-mono" x-text="'NIS: ' + santri?.nis + ' • ' + santri?.kelas"></span>
                        </div>
                        <button type="button" @click="santri = null" class="text-slate-400 hover:text-rose-600 p-1">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <div class="mt-2.5 pt-2 border-t border-emerald-200/80 grid grid-cols-2 gap-2 text-xs">
                        <div>
                            <span class="text-[10px] text-slate-500 block uppercase font-bold">Saldo Dompet:</span>
                            <span class="font-black text-emerald-900 text-sm" x-text="formatRupiah(santri?.balance || 0)"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-500 block uppercase font-bold">Sisa Limit Hari Ini:</span>
                            <span class="font-black text-blue-900 text-sm" x-text="formatRupiah(santri?.remaining_limit || 0)"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Cart Items -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 flex-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100 mb-2">
                        <span class="text-xs font-bold text-slate-900 uppercase">Keranjang Belanja</span>
                        <button type="button" @click="cart = []" x-show="cart.length > 0" class="text-xs text-rose-600 hover:underline">Kosongkan</button>
                    </div>

                    <div class="space-y-2 max-h-[220px] overflow-y-auto pr-1">
                        <template x-for="(item, index) in cart" :key="index">
                            <div class="flex items-center justify-between py-1.5 px-2 rounded-lg bg-slate-50 text-xs">
                                <div class="flex-1 pr-2">
                                    <span class="font-bold text-slate-800 block truncate" x-text="item.name"></span>
                                    <span class="text-[10px] text-slate-400" x-text="formatRupiah(item.price)"></span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <div class="flex items-center border border-slate-200 rounded bg-white">
                                        <button @click="item.qty > 1 ? item.qty-- : cart.splice(index, 1)" class="px-2 py-0.5 text-slate-500 hover:text-black">-</button>
                                        <span class="px-2 font-bold font-mono" x-text="item.qty"></span>
                                        <button @click="item.qty++" class="px-2 py-0.5 text-slate-500 hover:text-black">+</button>
                                    </div>
                                    <span class="font-extrabold text-slate-900 w-16 text-right" x-text="formatRupiah(item.price * item.qty)"></span>
                                </div>
                            </div>
                        </template>

                        <div x-show="cart.length === 0" class="py-8 text-center text-slate-400 text-xs">
                            <i class="fa-solid fa-basket-shopping text-2xl mb-1 block"></i>
                            Keranjang belanja masih kosong.
                        </div>
                    </div>
                </div>

                <!-- Total & Checkout Action -->
                <div class="mt-4 pt-3 border-t border-slate-200 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500 uppercase">Total Tagihan</span>
                        <span class="text-xl font-black text-slate-900" x-text="formatRupiah(cartTotal())"></span>
                    </div>

                    <button type="button" @click="openPinModal()" :disabled="cart.length === 0 || !santri" class="w-full py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 disabled:bg-slate-200 disabled:text-slate-400 text-slate-950 font-black text-sm flex items-center justify-center space-x-2 transition shadow-lg shadow-emerald-600/20">
                        <i class="fa-solid fa-fingerprint text-base"></i>
                        <span>Konfirmasi & Input PIN Santri</span>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Camera Scanner -->
    <div x-show="scannerOpen" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" x-cloak>
        <div @click.away="closeCameraScanner()" class="bg-white rounded-3xl max-w-sm w-full p-5 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-camera text-indigo-600 mr-2"></i> Scan Kartu / QR Santri
                </h3>
                <button type="button" @click="closeCameraScanner()" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <div class="my-3 overflow-hidden rounded-2xl bg-black aspect-square flex items-center justify-center relative">
                <div id="pos-camera-preview" class="w-full h-full"></div>
            </div>
            <p class="text-xs text-slate-500 text-center">Arahkan kamera ke QR Code pada kartu santri</p>
            <button type="button" @click="closeCameraScanner()" class="mt-3 w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                Tutup Kamera
            </button>
        </div>
    </div>

    <!-- Modal PIN Input & Security Validation -->
    <div x-show="showPinModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" x-cloak>
        <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 text-center space-y-4">
            
            <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-2xl font-black mx-auto">
                <i class="fa-solid fa-lock"></i>
            </div>

            <div>
                <h3 class="text-lg font-black text-slate-900">Verifikasi PIN Santri</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Silakan santri an. <strong class="text-slate-900" x-text="santri?.nama"></strong> memasukkan 4-digit PIN keamanan dompet.
                </p>
                <div class="mt-2 text-sm font-extrabold text-emerald-700">
                    Total Belanja: <span x-text="formatRupiah(cartTotal())"></span>
                </div>
            </div>

            <!-- PIN Display Dots -->
            <div class="flex justify-center space-x-3 py-2">
                <template x-for="i in 4" :key="i">
                    <div class="w-10 h-12 rounded-xl border-2 flex items-center justify-center text-2xl font-black" :class="pinInput.length >= i ? 'border-emerald-600 bg-emerald-50 text-emerald-900' : 'border-slate-300 bg-slate-50 text-slate-300'">
                        <span x-show="pinInput.length >= i">&bull;</span>
                    </div>
                </template>
            </div>

            <!-- Touch Keypad (0-9) -->
            <div class="grid grid-cols-3 gap-2 pt-2">
                <template x-for="num in [1,2,3,4,5,6,7,8,9]">
                    <button type="button" @click="appendPin(num)" class="h-12 rounded-xl bg-slate-100 hover:bg-slate-200 active:bg-emerald-200 text-lg font-black text-slate-900 transition flex items-center justify-center shadow-sm">
                        <span x-text="num"></span>
                    </button>
                </template>
                <button type="button" @click="pinInput = ''" class="h-12 rounded-xl bg-slate-100 hover:bg-rose-100 text-xs font-bold text-rose-600 transition flex items-center justify-center">
                    CLEAR
                </button>
                <button type="button" @click="appendPin(0)" class="h-12 rounded-xl bg-slate-100 hover:bg-slate-200 active:bg-emerald-200 text-lg font-black text-slate-900 transition flex items-center justify-center shadow-sm">
                    0
                </button>
                <button type="button" @click="pinInput = pinInput.slice(0, -1)" class="h-12 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition flex items-center justify-center">
                    <i class="fa-solid fa-delete-left"></i>
                </button>
            </div>

            <!-- Action Buttons -->
            <div class="pt-3 border-t border-slate-100 flex space-x-2">
                <button type="button" @click="showPinModal = false; pinInput = ''" class="flex-1 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                    Batal
                </button>
                <button type="button" @click="submitCheckout()" :disabled="pinInput.length !== 4 || isProcessing" class="flex-1 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 disabled:bg-slate-200 disabled:text-slate-400 text-slate-950 font-black text-xs transition shadow-sm flex items-center justify-center space-x-1">
                    <i class="fa-solid fa-spinner fa-spin" x-show="isProcessing" x-cloak></i>
                    <span x-show="!isProcessing">Bayar Sekarang</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Nota / Struk Sukses -->
    <div x-show="lastReceipt" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" x-cloak>
        <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 text-center space-y-4">
            <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl mx-auto">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div>
                <h3 class="text-lg font-black text-slate-900">Transaksi Berhasil!</h3>
                <p class="text-xs text-slate-500">Saldo dompet terpotong & notifikasi WhatsApp terkirim ke wali santri.</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-left font-mono text-xs space-y-1.5">
                <div class="flex justify-between">
                    <span class="text-slate-400">Invoice:</span>
                    <span class="font-bold text-slate-800" x-text="lastReceipt?.invoice_no"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Santri:</span>
                    <span class="font-bold text-slate-800" x-text="lastReceipt?.santri_nama"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Total Bayar:</span>
                    <span class="font-black text-slate-900" x-text="formatRupiah(lastReceipt?.total || 0)"></span>
                </div>
                <div class="flex justify-between pt-1 border-t border-slate-200">
                    <span class="text-slate-400">Sisa Saldo:</span>
                    <span class="font-black text-emerald-700" x-text="formatRupiah(lastReceipt?.remaining_balance || 0)"></span>
                </div>
            </div>

            <div class="flex space-x-2">
                <button type="button" @click="lastReceipt = null" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition">
                    Selesai / Transaksi Baru
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
function posApp() {
    return {
        searchCode: '2026001',
        santri: null,
        isLoadingSantri: false,
        cart: [],
        showPinModal: false,
        pinInput: '',
        isProcessing: false,
        lastReceipt: null,
        scannerOpen: false,
        html5QrCode: null,

        openCameraScanner() {
            this.scannerOpen = true;
            this.$nextTick(() => {
                if (!this.html5QrCode) {
                    this.html5QrCode = new Html5Qrcode("pos-camera-preview");
                }
                this.html5QrCode.start(
                    { facingMode: "environment" },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    (decodedText) => {
                        this.searchCode = decodedText;
                        this.closeCameraScanner();
                        this.searchSantri();
                    },
                    (errorMessage) => {}
                ).catch(err => {
                    console.warn("Camera start error:", err);
                    alert("Tidak dapat membuka kamera: " + err);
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
        },

        init() {
            // Auto search default demo santri for convenience
            this.searchSantri();
        },

        searchSantri() {
            if (!this.searchCode.trim()) return;
            this.isLoadingSantri = true;

            fetch("{{ route('pos.search') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ code: this.searchCode })
            })
            .then(res => res.json())
            .then(data => {
                this.isLoadingSantri = false;
                if (data.success) {
                    this.santri = data.santri;
                } else {
                    alert(data.message);
                }
            })
            .catch(() => {
                this.isLoadingSantri = false;
                alert('Terjadi kesalahan koneksi scanner.');
            });
        },

        addItem(item) {
            let found = this.cart.find(c => c.id === item.id);
            if (found) {
                found.qty++;
            } else {
                this.cart.push({ ...item, qty: 1 });
            }
        },

        cartTotal() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        },

        openPinModal() {
            if (!this.santri) {
                alert('Harap scan kartu santri terlebih dahulu.');
                return;
            }

            const total = this.cartTotal();
            if (this.santri.balance < total) {
                alert('Saldo dompet santri tidak mencukupi! Saldo: ' + this.formatRupiah(this.santri.balance));
                return;
            }

            if ((this.santri.today_spent + total) > this.santri.daily_limit) {
                alert('Transaksi melebihi limit belanja harian santri! Sisa limit: ' + this.formatRupiah(this.santri.remaining_limit));
                return;
            }

            this.pinInput = '';
            this.showPinModal = true;
        },

        appendPin(digit) {
            if (this.pinInput.length < 4) {
                this.pinInput += digit;
            }
        },

        submitCheckout() {
            if (this.pinInput.length !== 4) return;
            this.isProcessing = true;

            fetch("{{ route('pos.checkout') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    santri_id: this.santri.id,
                    pin: this.pinInput,
                    amount: this.cartTotal(),
                    items: this.cart
                })
            })
            .then(res => res.json())
            .then(data => {
                this.isProcessing = false;
                if (data.success) {
                    this.showPinModal = false;
                    this.lastReceipt = data.sale;
                    this.cart = [];
                    // refresh santri balance
                    this.santri.balance = data.sale.remaining_balance;
                    this.santri.remaining_limit -= data.sale.total;
                } else {
                    alert('Gagal: ' + data.message);
                }
            })
            .catch(() => {
                this.isProcessing = false;
                alert('Terjadi kesalahan saat memproses transaksi.');
            });
        },

        formatRupiah(num) {
            return 'Rp ' + Number(num).toLocaleString('id-ID');
        }
    }
}
</script>
@endpush
@endsection
