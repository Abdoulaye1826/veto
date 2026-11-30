<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_travail_medicaments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicament_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantite_disponible')->default(0);
            $table->timestamps();

            $table->unique('medicament_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_travail_medicaments');
    }
};
