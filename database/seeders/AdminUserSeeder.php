<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // updateOrCreate akan mencari user dgn email ini,
        // jika ada, akan di-update. Jika tidak ada, akan dibuat.
        User::updateOrCreate(
            [
                'email' => 'admin@gmail.com',
            ],
            [
                'name' => 'Admin Klinik',
                'password' => Hash::make('admin'), // Ganti 'password' ini dengan password yang aman
                'email_verified_at' => now(),
                'role' => 'admin',
            ]
        );
    }
}