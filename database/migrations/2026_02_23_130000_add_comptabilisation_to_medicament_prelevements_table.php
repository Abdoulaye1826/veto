<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicament_prelevements', function (Blueprint $table) {
            $table->boolean('comptabilise_ca')->default(false)->after('valeur_totale');
            $table->timestamp('date_comptabilisation')->nullable()->after('comptabilise_ca');
            $table->index(['comptabilise_ca', 'date_comptabilisation'], 'idx_prelevements_ca');
        });
    }

    public function down(): void
    {
        Schema::table('medicament_prelevements', function (Blueprint $table) {
            $table->dropIndex('idx_prelevements_ca');
            $table->dropColumn(['comptabilise_ca', 'date_comptabilisation']);
        });
    }
};
