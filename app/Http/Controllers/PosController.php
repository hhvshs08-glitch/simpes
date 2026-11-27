<?php

namespace App\Http\Controllers;

use App\Models\CanteenSale;
use App\Models\Santri;
use App\Services\WalletService;
use Exception;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    public function index()
    {
        $recentSales = CanteenSale::with(['santri', 'items', 'walletTransaction'])
            ->where('kasir_id', auth()->id())
            ->whereDate('created_at', today())
            ->latest()
            ->limit(10)
            ->get();

        $canteenItems = [
            ['id' => 1, 'name' => 'Nasi Rames Ayam', 'price' => 12000, 'category' => 'Makanan'],
            ['id' => 2, 'name' => 'Roti Bakar Cokelat Keju', 'price' => 8000, 'category' => 'Snack'],
            ['id' => 3, 'name' => 'Susu UHT Kotak 250ml', 'price' => 6000, 'category' => 'Minuman'],
            ['id' => 4, 'name' => 'Air Mineral Botol 600ml', 'price' => 3500, 'category' => 'Minuman'],
            ['id' => 5, 'name' => 'Buku Tulis & Pulpen Gel', 'price' => 7500, 'category' => 'Alat Tulis'],
            ['id' => 6, 'name' => 'Snack Biskuit / Wafer', 'price' => 5000, 'category' => 'Snack'],
            ['id' => 7, 'name' => 'Es Teh Manis Jumbo', 'price' => 4000, 'category' => 'Minuman'],
            ['id' => 8, 'name' => 'Gorengan Tempe / Bakwan (3pcs)', 'price' => 5000, 'category' => 'Snack'],
        ];

        return view('pos.index', compact('recentSales', 'canteenItems'));
    }

    public function searchSantri(Request $request)
    {
        $code = trim($request->input('code'));

        if (empty($code)) {
            return response()->json(['success' => false, 'message' => 'Kode kartu / NIS tidak boleh kosong.'], 400);
        }

        $santri = Santri::with(['kelas', 'kamar', 'wallet'])
            ->where('nis', $code)
            ->orWhere('rfid_card_id', $code)
            ->orWhere('qr_code_token', $code)
            ->first();

        if (!$santri) {
            return response()->json(['success' => false, 'message' => "Santri dengan kode '{$code}' tidak ditemukan."], 404);
        }

        return response()->json([
            'success' => true,
            'santri' => [
                'id' => $santri->id,
                'nis' => $santri->nis,
                'nama' => $santri->nama,
                'kelas' => $santri->kelas?->nama ?? '-',
                'kamar' => $santri->kamar?->nama ?? '-',
                'balance' => (float) ($santri->wallet?->current_balance ?? 0),
                'daily_limit' => (float) $santri->daily_spending_limit,
                'today_spent' => $santri->getTodaySpentAmount(),
                'remaining_limit' => $santri->getRemainingDailyLimit(),
            ]
        ]);
    }

    public function processTransaction(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'pin' => 'required|string',
            'amount' => 'required|numeric|min:500',
            'items' => 'required|array|min:1',
        ]);

        $santri = Santri::findOrFail($request->santri_id);

        try {
            $sale = $this->walletService->chargeCanteen(
                $santri,
                (float) $request->amount,
                $request->pin,
                $request->items,
                auth()->user()
            );

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil!',
                'sale' => [
                    'invoice_no' => $sale->invoice_no,
                    'total' => $sale->total_amount,
                    'santri_nama' => $santri->nama,
                    'remaining_balance' => (float) $santri->wallet->fresh()->current_balance,
                    'date' => $sale->created_at->format('d/m/Y H:i'),
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
