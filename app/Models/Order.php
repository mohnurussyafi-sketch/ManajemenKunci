<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Tambahkan ini agar kolom bisa diisi
    protected $fillable = [
        'user_id', 
        'order_id_trx', 
        'jenis_kunci', 
        'status', 
        'estimasi_selesai'
    ];
}