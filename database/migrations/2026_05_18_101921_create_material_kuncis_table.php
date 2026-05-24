<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('material_kuncis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bahan');
            $table->integer('stok');
            $table->string('satuan')->default('Pcs'); // Pcs, Meter, dll
            $table->decimal('harga_modal', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material_kuncis');
    }
};
