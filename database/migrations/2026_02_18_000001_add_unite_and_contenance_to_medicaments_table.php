<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('medicaments', function (Blueprint $table) {
            $table->string('unite_mesure')->nullable();
            $table->decimal('contenance', 10, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('medicaments', function (Blueprint $table) {
            $table->dropColumn(['unite_mesure', 'contenance']);
        });
    }
};
