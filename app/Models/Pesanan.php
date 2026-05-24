<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    // Tambahkan ini agar kolom bisa diisi
    // app/Models/Pesanan.php
        protected $fillable = [
    'user_id',
    'nama',
    'tipe_kunci',
    'keluhan',
    'alamat',
    'latitude',
    'longitude',
    'wa',
    'status',
    'nominal_pembayaran', // <-- PASTIKAN BARIS INI ADA
    'metode_pembayaran',
    'status_pembayaran',  // <-- PASTIKAN BARIS INI ADA
];
}