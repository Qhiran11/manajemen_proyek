<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema; // Pastikan ini ada

class PendaftaranSeeder extends Seeder
{
    public function run(): void
    {
        // --- PERBAIKAN 1 ---
        // Gunakan cara ini untuk truncate agar aman di SQLite dan MySQL
        Schema::disableForeignKeyConstraints();
        DB::table('pendaftarans')->truncate();
        DB::table('antrians')->truncate();
        Schema::enableForeignKeyConstraints();
        // ---------------------

        // Pasien 1 (User ID 4) mendaftar ke Dokter 1 (ID 1) untuk HARI INI
        $pendaftaran1_id = DB::table('pendaftarans')->insertGetId([
            'pasien_id' => 4, // ID Pasien Qhiran (dari UserSeeder)
            'dokter_id' => 1, // ID Dokter Budi (dari UserSeeder)
            'tgl_kunjungan' => now()->toDateString(), // Hari ini
            'keluhan' => 'Demam dan batuk',
            
            // --- PERBAIKAN 2 ---
            // 'dijadwalkan' diubah menjadi 'direncanakan' sesuai file migrasi
            'status' => 'direncanakan',
            // ---------------------

            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Buat antrian untuk pendaftaran 1
        DB::table('antrians')->insert([
            'pendaftaran_id' => $pendaftaran1_id,
            'nomor_antrian' => 1, // Antrian pertama
            'tgl_antrian' => now()->toDateString(),
            'status' => 'menunggu', // PERHATIAN: Pastikan 'menunggu' adalah status yang valid di migrasi tabel 'antrians'
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Pasien 2 (User ID 5) mendaftar ke Dokter 2 (ID 2) untuk HARI INI
        $pendaftaran2_id = DB::table('pendaftarans')->insertGetId([
            'pasien_id' => 5, // ID Pasien Angelina (dari UserSeeder)
            'dokter_id' => 2, // ID Dokter Siti (dari UserSeeder)
            'tgl_kunjungan' => now()->toDateString(), // Hari ini
            'keluhan' => 'Gigi berlubang, sakit',

            // --- PERBAIKAN 2 ---
            // 'dijadwalkan' diubah menjadi 'direncanakan'
            'status' => 'direncanakan',
            // ---------------------

            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Buat antrian untuk pendaftaran 2
        DB::table('antrians')->insert([
            'pendaftaran_id' => $pendaftaran2_id,
            'nomor_antrian' => 1, // Antrian pertama (untuk poli GIGI)
            'tgl_antrian' => now()->toDateString(),
            'status' => 'menunggu', // PERHATIAN: Pastikan 'menunggu' adalah status yang valid di migrasi tabel 'antrians'
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}