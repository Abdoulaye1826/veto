<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE patients MODIFY sexe ENUM('M','F') NULL DEFAULT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE patients MODIFY sexe ENUM('M','F') NOT NULL DEFAULT 'M'");
    }
};
