<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:create-superadmin', function () {
    $name = trim((string) $this->ask('Nom complet'));
    $email = strtolower(trim((string) $this->ask('Adresse e-mail')));
    $password = (string) $this->secret('Mot de passe (16 caractères minimum)');
    $confirmation = (string) $this->secret('Confirmer le mot de passe');

    $validator = Validator::make(
        compact('name', 'email', 'password'),
        [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:16'],
        ],
        [
            'name.required' => 'Le nom complet est obligatoire.',
            'name.max' => 'Le nom complet ne peut pas dépasser 255 caractères.',
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'L’adresse e-mail n’est pas valide.',
            'email.max' => 'L’adresse e-mail ne peut pas dépasser 255 caractères.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 16 caractères.',
        ]
    );

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    if ($password !== $confirmation) {
        $this->error('Les mots de passe ne correspondent pas.');

        return 1;
    }

    $role = Role::firstOrCreate(
        ['slug' => Role::SUPER_ADMIN],
        ['name' => 'SuperAdmin']
    );

    User::create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
        'role_id' => $role->id,
        'is_active' => true,
    ]);

    $this->info('Compte SuperAdmin créé.');

    return 0;
})->purpose('Créer un compte SuperAdmin avec un mot de passe saisi de manière sécurisée');
