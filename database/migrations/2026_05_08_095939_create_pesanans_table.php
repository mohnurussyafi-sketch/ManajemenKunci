<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PERBAIKAN UTAMA: Pastikan di sini membuat tabel 'pesanans', bukan 'users'
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('nama');
            $table->string('tipe_kunci');
            $table->text('keluhan')->nullable();
            $table->text('alamat')->nullable();
            $table->string('wa')->nullable();
            $table->string('status')->default('pending'); // pending, proses, selesai, ditolak
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};