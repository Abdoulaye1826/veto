<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ordonnance_items', function (Blueprint $table) {
            $table->text('instructions')->nullable()->after('marge_calculee');
        });
    }

    public function down(): void
    {
        Schema::table('ordonnance_items', function (Blueprint $table) {
            $table->dropColumn('instructions');
        });
    }
};
