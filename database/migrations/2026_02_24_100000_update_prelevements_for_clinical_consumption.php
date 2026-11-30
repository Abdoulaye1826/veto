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

            $foreignKey = $this->medicamentForeignKey();
            if ($foreignKey !== null) {
                Schema::table('medicament_prelevements', function (Blueprint $table) use ($foreignKey) {
                    $table->dropForeign($foreignKey['name']);
                });
            }
        } else {
            Schema::table('medicament_prelevements', function (Blueprint $table) {
                $table->unsignedInteger('quantite')->change();
            });

            Schema::table('stock_travail_medicaments', function (Blueprint $table) {
                $table->unsignedInteger('quantite_disponible')->default(0)->change();
            });
        }

        Schema::table('medicament_prelevements', function (Blueprint $table) {
            if (Schema::hasIndex('medicament_prelevements', 'idx_prelevements_medicament_statut')) {
                $table->dropIndex('idx_prelevements_medicament_statut');
            }

            $columns = array_values(array_filter(
                ['type_medicament', 'statut'],
                fn (string $column): bool => Schema::hasColumn('medicament_prelevements', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        if ($driver === 'mysql' && $this->medicamentForeignKey() === null) {
            Schema::table('medicament_prelevements', function (Blueprint $table) {
                $table->foreign('medicament_id')
                    ->references('id')
                    ->on('medicaments')
                    ->cascadeOnDelete();
            });
        }
    }

    private function medicamentForeignKey(): ?array
    {
        foreach (Schema::getForeignKeys('medicament_prelevements') as $foreignKey) {
            if (
                $foreignKey['columns'] === ['medicament_id']
                && $foreignKey['foreign_table'] === 'medicaments'
                && $foreignKey['foreign_columns'] === ['id']
            ) {
                return $foreignKey;
            }
        }

        return null;
    }
};
