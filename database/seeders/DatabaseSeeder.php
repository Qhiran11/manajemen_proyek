<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Urutan ini SANGAT PENTING karena relasi Foreign Key
        $this->call([
            PoliSeeder::class,      // 1. Isi data Poli dulu
            UserSeeder::class,      // 2. Isi data User, Dokter, Pasien
            JadwalDokterSeeder::class, // 3. Isi data Jadwal (butuh ID Dokter)
            PendaftaranSeeder::class, // 4. Isi data Pendaftaran & Antrian
        ]);
    }
}