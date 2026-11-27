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
        // 1. Tabel Kelas
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesantren_id')->constrained('pesantrens')->cascadeOnDelete();
            $table->string('nama', 100);
            $table->string('tingkat', 50)->nullable(); // e.g. SMP, SMA, Wustha, Ulya
            $table->foreignId('wali_kelas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['pesantren_id', 'nama']);
        });

        // 2. Tabel Asrama / Kamar
        Schema::create('kamars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesantren_id')->constrained('pesantrens')->cascadeOnDelete();
            $table->string('nama', 100);
            $table->string('gedung', 100)->nullable();
            $table->unsignedInteger('kapasitas')->default(20);
            $table->foreignId('musyrif_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['pesantren_id', 'nama']);
        });

        // 3. Tabel Santri
        Schema::create('santris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesantren_id')->constrained('pesantrens')->cascadeOnDelete();
            $table->string('nis', 50);
            $table->string('nisn', 50)->nullable();
            $table->string('nama', 150);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->foreignId('kamar_id')->nullable()->constrained('kamars')->nullOnDelete();
            $table->string('foto')->nullable();
            $table->enum('status', ['aktif', 'alumni', 'mutasi', 'berhenti'])->default('aktif');
            
            // Smart Card & Security Transaksi
            $table->string('rfid_card_id', 100)->nullable();
            $table->string('qr_code_token', 100)->unique();
            $table->string('pin_hash', 255); // Hashed 4-6 digit PIN belanja kantin
            $table->decimal('daily_spending_limit', 12, 2)->default(25000.00);

            // Data Wali
            $table->foreignId('wali_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_wali', 150);
            $table->string('no_wa_wali', 30);
            $table->enum('hubungan_wali', ['ayah', 'ibu', 'wali'])->default('ayah');
            
            $table->timestamps();

            $table->unique(['pesantren_id', 'nis']);
            $table->index(['pesantren_id', 'rfid_card_id']);
            $table->index(['pesantren_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('santris');
        Schema::dropIfExists('kamars');
        Schema::dropIfExists('kelas');
    }
};
