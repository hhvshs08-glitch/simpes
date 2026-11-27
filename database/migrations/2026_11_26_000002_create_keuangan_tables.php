<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Wallets (Dompet Digital Santri)
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesantren_id')->constrained('pesantrens')->cascadeOnDelete();
            $table->foreignId('santri_id')->unique()->constrained('santris')->cascadeOnDelete();
            $table->decimal('current_balance', 12, 2)->default(0.00);
            $table->enum('status', ['active', 'frozen'])->default('active');
            $table->timestamps();

            $table->index(['pesantren_id', 'status']);
        });

        // 2. Wallet Transactions (Ledger-based Debit/Credit)
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesantren_id')->constrained('pesantrens')->cascadeOnDelete();
            $table->foreignId('wallet_id')->constrained('wallets')->cascadeOnDelete();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->string('reference_no', 60)->unique();
            $table->enum('type', ['credit', 'debit']); // credit: uang masuk, debit: uang keluar
            $table->enum('category', [
                'topup',
                'canteen',
                'withdrawal',
                'spp_payment',
                'adjustment'
            ]);
            $table->decimal('amount', 12, 2);
            $table->decimal('balance_before', 12, 2);
            $table->decimal('balance_after', 12, 2);
            $table->string('description', 255);
            $table->enum('payment_method', [
                'cash',
                'midtrans_qris',
                'midtrans_va',
                'transfer_manual',
                'wallet_deduction'
            ])->default('cash');
            $table->string('payment_gateway_ref', 100)->nullable();
            $table->enum('payment_status', ['pending', 'success', 'failed', 'cancelled'])->default('success');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['pesantren_id', 'created_at']);
            $table->index(['wallet_id', 'created_at']);
            $table->index(['santri_id', 'type']);
            $table->index('payment_gateway_ref');
        });

        // 3. POS Kantin Sales
        Schema::create('canteen_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesantren_id')->constrained('pesantrens')->cascadeOnDelete();
            $table->string('invoice_no', 60)->unique();
            $table->foreignId('kasir_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->foreignId('wallet_transaction_id')->nullable()->constrained('wallet_transactions')->nullOnDelete();
            $table->decimal('total_amount', 12, 2);
            $table->enum('status', ['paid', 'refunded'])->default('paid');
            $table->timestamps();

            $table->index(['pesantren_id', 'created_at']);
        });

        // 4. POS Kantin Sale Items
        Schema::create('canteen_sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('canteen_sale_id')->constrained('canteen_sales')->cascadeOnDelete();
            $table->string('item_name', 150);
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });

        // 5. SPP Tarifs
        Schema::create('spp_tarifs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesantren_id')->constrained('pesantrens')->cascadeOnDelete();
            $table->string('nama_pos', 150); // e.g. SPP Bulanan Santri Reguler, Uang Asrama
            $table->string('tingkat', 50)->nullable();
            $table->decimal('nominal', 12, 2);
            $table->timestamps();

            $table->index(['pesantren_id', 'nama_pos']);
        });

        // 6. SPP Bills (Tagihan & Pembayaran SPP)
        Schema::create('spp_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesantren_id')->constrained('pesantrens')->cascadeOnDelete();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->foreignId('spp_tarif_id')->constrained('spp_tarifs')->cascadeOnDelete();
            $table->string('kode_tagihan', 60)->unique();
            $table->unsignedTinyInteger('periode_bulan'); // 1 - 12
            $table->unsignedSmallInteger('periode_tahun'); // e.g. 2026
            $table->decimal('nominal_tagihan', 12, 2);
            $table->decimal('nominal_terbayar', 12, 2)->default(0.00);
            $table->enum('status', ['unpaid', 'partially_paid', 'paid', 'cancelled'])->default('unpaid');
            $table->date('due_date');
            $table->dateTime('paid_at')->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->foreignId('wallet_transaction_id')->nullable()->constrained('wallet_transactions')->nullOnDelete();
            $table->string('midtrans_order_id', 100)->nullable();
            $table->dateTime('wa_reminder_sent_at')->nullable();
            $table->timestamps();

            $table->index(['pesantren_id', 'santri_id', 'periode_tahun', 'periode_bulan'], 'idx_pesantren_santri_periode');
            $table->index(['pesantren_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spp_bills');
        Schema::dropIfExists('spp_tarifs');
        Schema::dropIfExists('canteen_sale_items');
        Schema::dropIfExists('canteen_sales');
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('wallets');
    }
};
