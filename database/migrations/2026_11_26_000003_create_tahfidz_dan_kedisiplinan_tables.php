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
        // 1. Tahfidz Records
        Schema::create('tahfidz_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesantren_id')->constrained('pesantrens')->cascadeOnDelete();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->foreignId('musyrif_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('jenis', ['ziyadah', 'murojaah']);
            $table->string('surah_mulai', 100);
            $table->unsignedInteger('ayat_mulai');
            $table->string('surah_selesai', 100);
            $table->unsignedInteger('ayat_selesai');
            $table->unsignedTinyInteger('juz');
            $table->decimal('total_halaman', 4, 2)->default(1.00);
            $table->enum('predikat', ['mumtaz', 'jayyid_jiddan', 'jayyid', 'maqbul', 'dhaif']);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['pesantren_id', 'santri_id', 'tanggal']);
            $table->index(['pesantren_id', 'musyrif_id']);
        });

        // 2. Pelanggaran & Prestasi Santri
        Schema::create('pelanggaran_prestasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesantren_id')->constrained('pesantrens')->cascadeOnDelete();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->foreignId('pencatat_id')->constrained('users')->cascadeOnDelete();
            $table->enum('kategori', ['pelanggaran', 'prestasi']);
            $table->string('nama_kegiatan', 200);
            $table->integer('poin'); // Positif untuk prestasi (+15), negatif/positif penalty untuk pelanggaran
            $table->text('tindakan_hukuman')->nullable();
            $table->date('tanggal');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['pesantren_id', 'santri_id', 'kategori']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggaran_prestasis');
        Schema::dropIfExists('tahfidz_records');
    }
};
