<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PoliSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nonaktifkan cek foreign key sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('polis')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Masukkan data poli
        DB::table('polis')->insert([
            [
                'nama_poli' => 'Poli Umum',
                'deskripsi' => 'Melayani keluhan umum',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Poli Gigi',
                'deskripsi' => 'Melayani kesehatan gigi dan mulut',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Poli Anak',
                'deskripsi' => 'Melayani kesehatan anak',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
