<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah tipe kolom jadi JSON
        DB::statement('ALTER TABLE products MODIFY additional_images JSON NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE products MODIFY additional_images TEXT NULL');
    }
};