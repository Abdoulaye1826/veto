<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('facture_items', function (Blueprint $table) {
            $table->decimal('prix_unitaire_vente', 12, 2)->default(0)->after('quantite');
            $table->decimal('prix_unitaire_achat', 12, 2)->default(0)->after('prix_unitaire_vente');
            $table->decimal('total', 12, 2)->default(0)->after('prix_unitaire_achat');
        });

        DB::statement('UPDATE facture_items SET prix_unitaire_vente = COALESCE(prix_unitaire, 0)');
        DB::statement('UPDATE facture_items SET total = COALESCE(montant_total, COALESCE(prix_unitaire_vente, 0) * COALESCE(quantite, 0))');

        DB::statement('UPDATE facture_items fi
            LEFT JOIN medicaments m ON m.id = fi.medicament_id
            SET fi.prix_unitaire_achat = COALESCE(m.prix_acquisition, 0)
            WHERE fi.prix_unitaire_achat = 0');

        DB::statement('UPDATE facture_items
            SET montant_total = total,
                prix_unitaire = prix_unitaire_vente');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facture_items', function (Blueprint $table) {
            $table->dropColumn(['prix_unitaire_vente', 'prix_unitaire_achat', 'total']);
        });
    }
};
