<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Administrator Sumekar Kunci',
            'username' => 'admin_kunci', // Username untuk login
            'email' => 'adminsumekar@kuncimaster.com',
            'password' => Hash::make('sumekarkunci192708'), // Password kamu
            'role' => 'admin', // Pastikan kolom role ada di tabel users
        ]);
    }
}