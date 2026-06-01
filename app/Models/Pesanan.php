<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    /**
     * PERBAIKAN 1: Sesuaikan dengan nama tabel asli di database Anda (pakai 's')
     */
    protected $table = 'pesanans';

    /**
     * Kolom yang dapat diisi secara massal (Mass Assignable).
     */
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
        'nominal_pembayaran', 
        'metode_pembayaran',
        'status_pembayaran',  
    ];

    /**
     * PERBAIKAN 2: Sesuaikan relasi Many-to-Many agar mengarah ke 
     * Model MaterialKunci dan menggunakan foreign key 'material_kunci_id'
     */
    public function bahanTerpakai()
    {
        return $this->belongsToMany(MaterialKunci::class, 'pesanan_bahan', 'pesanan_id', 'material_kunci_id')
                    ->withPivot('jumlah', 'harga_beli_saat_ini')
                    ->withTimestamps();
    }
}