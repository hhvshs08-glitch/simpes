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
        Schema::create('pesantrens', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('slug', 100)->unique();
            $table->string('subdomain', 100)->nullable()->unique();
            $table->text('alamat')->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('logo')->nullable();
            
            // Payment Gateway (Midtrans)
            $table->string('midtrans_server_key')->nullable();
            $table->string('midtrans_client_key')->nullable();
            $table->boolean('midtrans_is_production')->default(false);
            
            // WhatsApp Gateway
            $table->enum('wa_provider', ['fonnte', 'wablas'])->default('fonnte');
            $table->string('wa_api_key')->nullable();
            $table->string('wa_sender_number', 30)->nullable();
            
            $table->enum('status', ['active', 'suspended', 'trial'])->default('active');
            $table->json('settings')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesantrens');
    }
};
