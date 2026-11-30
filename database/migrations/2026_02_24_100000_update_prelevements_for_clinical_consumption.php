<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicament_prelevements', function (Blueprint $table) {
            $table->enum('type_medicament', ['comprime', 'liquide', 'sachet'])->nullable()->after('medicament_id');
            $table->enum('statut', ['actif', 'termine'])->default('actif')->after('type_medicament');
            $table->index(['medicament_id', 'statut'], 'idx_prelevements_medicament_statut');
        });

        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE medicament_prelevements MODIFY quantite DECIMAL(12,2) NOT NULL');
            DB::statement('ALTER TABLE stock_travail_medicaments MODIFY quantite_disponible DECIMAL(12,2) NOT NULL DEFAULT 0');
        } else {
            Schema::table('medicament_prelevements', function (Blueprint $table) {
                $table->decimal('quantite', 12, 2)->change();
            });

            Schema::table('stock_travail_medicaments', function (Blueprint $table) {
                $table->decimal('quantite_disponible', 12, 2)->default(0)->change();
            });
        }

        DB::table('medicament_prelevements')
            ->where('comptabilise_ca', true)
            ->update(['statut' => 'termine']);

        DB::table('medicament_prelevements')
            ->whereNull('type_medicament')
            ->update(['type_medicament' => 'comprime']);
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE medicament_prelevements MODIFY quantite INT UNSIGNED NOT NULL');
            DB::statement('ALTER TABLE stock_travail_medicaments MODIFY quantite_disponible INT UNSIGNED NOT NULL DEFAULT 0');
        } else {
            Schema::table('medicament_prelevements', function (Blueprint $table) {
                $table->unsignedInteger('quantite')->change();
            });

            Schema::table('stock_travail_medicaments', function (Blueprint $table) {
                $table->unsignedInteger('quantite_disponible')->default(0)->change();
            });
        }

        Schema::table('medicament_prelevements', function (Blueprint $table) {
            $table->dropIndex('idx_prelevements_medicament_statut');
            $table->dropColumn(['type_medicament', 'statut']);
        });
    }
};
