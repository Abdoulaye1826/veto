<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ordonnance_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ordonnance_id');
            $table->unsignedBigInteger('medicament_id');
            $table->decimal('dose_utilisee', 10, 2)->nullable();
            $table->decimal('prix_vente_unitaire', 10, 2)->nullable();
            $table->decimal('cout_unitaire_calcule', 10, 2)->nullable();
            $table->decimal('cout_total_calcule', 10, 2)->nullable();
            $table->decimal('marge_calculee', 10, 2)->nullable();
            $table->timestamps();

            $table->foreign('ordonnance_id')->references('id')->on('ordonnances')->onDelete('cascade');
            $table->foreign('medicament_id')->references('id')->on('medicaments')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordonnance_items');
    }
};
