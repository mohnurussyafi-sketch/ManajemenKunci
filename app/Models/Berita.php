<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     * Properti ini sangat penting agar fungsi Berita::create() di web.php bisa berjalan.
     */
    protected $fillable = [
        'judul',
        'isi',
        'foto'
    ];
}