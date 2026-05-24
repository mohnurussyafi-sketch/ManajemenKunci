<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat Akun Admin Otomatis
        User::create([
            'nama' => 'Admin SumekarKunci',
            'email' => 'admin@gmail.com',
            'wa' => '6285953827558', // Sesuaikan nomor WA
            'password' => Hash::make('passwordadmin'), // Password untuk login
            'role' => 'admin',
        ]);

        // Opsional: Kamu juga bisa sekalian membuatkan satu akun pelanggan dummy di sini jika mau
    }
}