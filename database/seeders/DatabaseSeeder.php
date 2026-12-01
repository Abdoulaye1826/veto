<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::firstOrCreate(
            ['slug' => Role::SUPER_ADMIN],
            ['name' => 'SuperAdmin']
        );

        User::updateOrCreate(
            ['email' => 'abdou@gmail.com'],
            [
                'name' => 'SuperAdmin',
                'password' => Hash::make('azertyuiop'),
                'role_id' => $superAdminRole->id,
                'is_active' => true,
            ]
        );
    }
}
