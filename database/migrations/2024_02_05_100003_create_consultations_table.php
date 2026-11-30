<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->date('date_consultation');
            $table->string('type_consultation'); // vaccination, urgence, controle, chirurgie, etc.
            $table->text('symptomes')->nullable();
            $table->text('diagnostic')->nullable();
            $table->text('traitement')->nullable();
            $table->decimal('montant', 12, 2)->default(0);
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('veterinaire_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
