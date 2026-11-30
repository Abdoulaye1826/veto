<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->foreignId('consultation_id')->constrained()->cascadeOnDelete();
            $table->decimal('montant_total', 12, 2);
            $table->enum('mode_paiement', ['cash', 'mobile_money', 'carte', 'virement', 'wave', 'orange_money', 'free'])->default('cash');
            $table->enum('statut', ['payee', 'non_payee', 'partielle'])->default('non_payee');
            $table->timestamp('date_paiement')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
