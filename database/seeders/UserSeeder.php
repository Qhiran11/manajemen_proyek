<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash; // Wajib di-import
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Mengosongkan tabel-tabel terkait
        // DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('users')->truncate();
        DB::table('dokters')->truncate();
        DB::table('pasien_details')->truncate();
        // DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // 1. Buat Akun Admin (ID = 1)
        DB::table('users')->insert([
            'name' => 'Admin Klinik',
            'email' => 'admin@klinik.com',
            'password' => Hash::make('password123'), // password: password123
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Buat Akun Dokter 1 (User ID = 2, Dokter ID = 1)
        $dokter1_user_id = DB::table('users')->insertGetId([
            'name' => 'dr. Budi Santoso', // Nama ada di tabel users
            'email' => 'dr.budi@klinik.com',
            'password' => Hash::make('password123'),
            'role' => 'dokter',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        // Buat data di tabel dokters (tanpa 'nama_lengkap', sesuai ERD)
        DB::table('dokters')->insert([
            'user_id' => $dokter1_user_id,
            'poli_id' => 1, // Poli Umum (dari PoliSeeder)
            'spesialisasi' => 'Dokter Umum',
            'no_sip' => 'SIP/DU/12345',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Buat Akun Dokter 2 (User ID = 3, Dokter ID = 2)
        $dokter2_user_id = DB::table('users')->insertGetId([
            'name' => 'drg. Siti Aminah', // Nama ada di tabel users
            'email' => 'drg.siti@klinik.com',
            'password' => Hash::make('password123'),
            'role' => 'dokter',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        // Buat data di tabel dokters
        DB::table('dokters')->insert([
            'user_id' => $dokter2_user_id,
            'poli_id' => 2, // Poli Gigi (dari PoliSeeder)
            'spesialisasi' => 'Dokter Gigi',
            'no_sip' => 'SIP/DG/67890',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Buat Akun Pasien 1 (User ID = 4)
        $pasien1_user_id = DB::table('users')->insertGetId([
            'name' => 'Muh. Qhiran. N',
            'email' => 'qhiran@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pasien',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('pasien_details')->insert([
            'user_id' => $pasien1_user_id,
            'no_ktp' => '72710101010001',
            'tgl_lahir' => '2004-01-01',
            'alamat' => 'Jl. Kebangsaan No. 1, Palu',
            'no_hp' => '081234560001',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Buat Akun Pasien 2 (User ID = 5)
        $pasien2_user_id = DB::table('users')->insertGetId([
            'name' => 'Angelina Febriani',
            'email' => 'angelina@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pasien',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('pasien_details')->insert([
            'user_id' => $pasien2_user_id,
            'no_ktp' => '72710101010002',
            'tgl_lahir' => '2004-02-02',
            'alamat' => 'Jl. Persatuan No. 2, Palu',
            'no_hp' => '081234560002',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}