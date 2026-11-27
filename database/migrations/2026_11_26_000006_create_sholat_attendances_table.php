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
        Schema::create('sholat_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesantren_id')->constrained('pesantrens')->cascadeOnDelete();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->foreignId('pencatat_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('waktu_sholat', ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya']);
            $table->enum('status', ['hadir', 'masbuk', 'sakit', 'izin', 'alpa'])->default('hadir');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['pesantren_id', 'santri_id', 'tanggal', 'waktu_sholat'], 'idx_unique_sholat_attendance');
            $table->index(['pesantren_id', 'tanggal', 'waktu_sholat']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sholat_attendances');
    }
};
