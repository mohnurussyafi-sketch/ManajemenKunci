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
        Schema::table('pesanans', function (Blueprint $table) {
            // Mengubah penempatan kolom setelah 'status' agar aman dari error
            $table->decimal('nominal_pembayaran', 12, 2)->nullable()->after('status');
            $table->string('status_pembayaran')->nullable()->after('nominal_pembayaran');
            $table->string('metode_pembayaran')->nullable()->after('status_pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            //
        });
    }
};
