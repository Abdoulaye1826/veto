<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->orderBy('id')->chunkById(100, function ($users) {
            foreach ($users as $user) {
                $passwordInfo = password_get_info((string) $user->password);

                if ($passwordInfo['algo'] !== null) {
                    continue;
                }

                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['password' => Hash::make((string) $user->password)]);
            }
        });
    }

    public function down(): void
    {
        throw new RuntimeException('Cette migration ne peut pas restaurer les mots de passe en clair.');
    }
};
