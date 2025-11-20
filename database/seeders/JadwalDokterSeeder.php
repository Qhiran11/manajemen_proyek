<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class JadwalDokterSeeder extends Seeder
{
    public function run(): void
    {
        // DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('jadwal_dokters')->truncate();
        // DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Jadwal dr. Budi (ID Dokter = 1)
        DB::table('jadwal_dokters')->insert([
            [
                'dokter_id' => 1,
                'hari' => 'Senin',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '12:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'dokter_id' => 1,
                'hari' => 'Rabu',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '12:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Jadwal drg. Siti (ID Dokter = 2)
        DB::table('jadwal_dokters')->insert([
            [
                'dokter_id' => 2,
                'hari' => 'Selasa',
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '15:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'dokter_id' => 2,
                'hari' => 'Kamis',
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '15:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}