<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE medicament_prelevements
                MODIFY type_medicament ENUM('comprime', 'liquide', 'sachet') NULL
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::table('medicament_prelevements')
                ->where('type_medicament', 'sachet')
                ->update(['type_medicament' => 'comprime']);

            DB::statement("
                ALTER TABLE medicament_prelevements
                MODIFY type_medicament ENUM('comprime', 'liquide') NULL
            ");
        }
    }
};

