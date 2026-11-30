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
        Schema::table('firmes', function (Blueprint $table) {
            if (!Schema::hasColumn('firmes', 'description')) {
                $table->text('description')->nullable()->after('pays');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('firmes', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
