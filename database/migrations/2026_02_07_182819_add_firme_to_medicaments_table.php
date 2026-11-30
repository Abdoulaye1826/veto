<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicaments', function (Blueprint $table) {
            $table->foreignId('firme_id')->nullable()->constrained('firmes')->cascadeOnDelete();
            $table->decimal('prix_acquisition', 12, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('medicaments', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['firme_id']);
            $table->dropColumn(['firme_id', 'prix_acquisition']);
        });
    }
};
