<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan_bahan', function (Blueprint $table) {
            $table->id();
            
            // Mengerucut ke tabel 'pesanans' (sesuai log migrasi Anda yang bernama pesanans_table)
            $table->foreignId('pesanan_id')->constrained('pesanans')->onDelete('cascade');
            
            // PERBAIKAN: Diubah dari stok_bahan_id menjadi material_kunci_id dan merujuk ke material_kuncis
            $table->foreignId('material_kunci_id')->constrained('material_kuncis')->onDelete('cascade'); 
            
            $table->integer('jumlah'); 
            $table->decimal('harga_beli_saat_ini', 12, 2); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_bahan');
    }
};