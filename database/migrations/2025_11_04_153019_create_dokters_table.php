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
        Schema::create('dokters', function (Blueprint $table) {
            $table->id();
            // Relasi ke users (untuk login dokter)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Relasi ke polis (dokter ini ada di poli mana)
            $table->foreignId('poli_id')->constrained('polis')->onDelete('cascade');
            $table->string('spesialisasi');
            $table->string('no_sip')->unique()->comment('Nomor Surat Izin Praktek');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokters');
    }
};
