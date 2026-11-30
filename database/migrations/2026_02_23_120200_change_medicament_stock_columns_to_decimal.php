<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE medicaments MODIFY stock INT UNSIGNED NOT NULL DEFAULT 0');
            DB::statement('ALTER TABLE medicaments MODIFY stock_alerte INT UNSIGNED NOT NULL DEFAULT 10');

            return;
        }

        Schema::table('medicaments', function (Blueprint $table) {
            $table->unsignedInteger('stock')->default(0)->change();
            $table->unsignedInteger('stock_alerte')->default(10)->change();
        });
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE medicaments MODIFY stock DECIMAL(12,3) UNSIGNED NOT NULL DEFAULT 0');
            DB::statement('ALTER TABLE medicaments MODIFY stock_alerte DECIMAL(12,3) UNSIGNED NOT NULL DEFAULT 10');

            return;
        }

        Schema::table('medicaments', function (Blueprint $table) {
            $table->decimal('stock', 12, 3)->default(0)->change();
            $table->decimal('stock_alerte', 12, 3)->default(10)->change();
        });
    }
};
