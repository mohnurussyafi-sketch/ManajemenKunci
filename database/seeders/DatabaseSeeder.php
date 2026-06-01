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
            'name' => 'Admin SumekarKunci',
            'email' => 'admin@gmail.com',
            'username' => 'admin', // <-- TAMBAHKAN BARIS INI
            'password' => Hash::make('admin192708'), // atau bcrypt
            'role' => 'admin',
        ]);

        // Opsional: Kamu juga bisa sekalian membuatkan satu akun pelanggan dummy di sini jika mau
    }
}