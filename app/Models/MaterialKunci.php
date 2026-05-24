<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialKunci extends Model
{
    protected $fillable = ['nama_bahan', 'stok', 'satuan', 'harga_modal'];
}