<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(
            ['slug' => Role::VETERINAIRE],
            ['name' => 'Vétérinaire']
        );

        Role::firstOrCreate(
            ['slug' => Role::RECEPTIONNISTE],
            ['name' => 'Réceptionniste']
        );

        $superAdminRole = Role::firstOrCreate(
            ['slug' => Role::SUPER_ADMIN],
            ['name' => 'SuperAdmin']
        );

        User::updateOrCreate(
            ['email' => 'abdou@gmail.com'],
            [
                'name' => 'SuperAdmin',
                'password' => 'azertyuiop',
                'role_id' => $superAdminRole->id,
                'is_active' => true,
            ]
        );
    }
}
