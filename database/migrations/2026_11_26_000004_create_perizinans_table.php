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
        Schema::create('perizinans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesantren_id')->constrained('pesantrens')->cascadeOnDelete();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->foreignId('diajukan_oleh')->constrained('users')->cascadeOnDelete();
            $table->string('nomor_surat', 60)->unique();
            $table->string('qr_token', 100)->unique();
            $table->enum('kategori', ['pulang', 'keluar_kompleks', 'sakit', 'sambangan']);
            $table->text('alasan');
            $table->dateTime('tgl_mulai_rencana');
            $table->dateTime('tgl_kembali_rencana');
            $table->enum('status', [
                'pending',
                'disetujui',
                'ditolak',
                'berjalan',
                'kembali',
                'terlambat'
            ])->default('pending');
            
            // Persetujuan Musyrif / Pengasuhan
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tgl_disetujui')->nullable();

            // Checkpoint Gerbang Satpam (Keluar)
            $table->foreignId('satpam_keluar_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('waktu_keluar_aktual')->nullable();

            // Checkpoint Gerbang Satpam (Kembali)
            $table->foreignId('satpam_kembali_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('waktu_kembali_aktual')->nullable();
            $table->boolean('is_terlambat')->default(false);
            $table->unsignedInteger('durasi_terlambat_menit')->default(0);
            $table->text('catatan_satpam')->nullable();

            $table->timestamps();

            $table->index(['pesantren_id', 'status']);
            $table->index(['pesantren_id', 'santri_id']);
            $table->index('qr_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perizinans');
    }
};
