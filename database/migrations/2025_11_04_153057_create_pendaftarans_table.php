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
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('users')->onDelete('cascade'); // Relasi ke tabel users (role pasien)
            $table->foreignId('dokter_id')->constrained('dokters')->onDelete('cascade');
            
            $table->date('tgl_kunjungan');
            $table->text('keluhan')->nullable();
            $table->enum('status', ['direncanakan', 'selesai', 'dibatalkan'])->default('direncanakan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
