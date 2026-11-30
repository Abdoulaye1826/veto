<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicament_prelevements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicament_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantite');
            $table->unsignedBigInteger('prix_unitaire');
            $table->unsignedBigInteger('valeur_totale');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('motif', 255)->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicament_prelevements');
    }
};
