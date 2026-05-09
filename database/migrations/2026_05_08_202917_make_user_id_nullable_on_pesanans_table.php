<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Menggunakan SQL mentah agar pasti berhasil tanpa perlu install library tambahan
        DB::statement('ALTER TABLE pesanans MODIFY user_id BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE pesanans MODIFY user_id BIGINT UNSIGNED NOT NULL');
    }
};