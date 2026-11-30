@extends('layouts.app')

@section('title', $user->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">{{ $user->name }}</h1>
    <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">Modifier</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <p><strong>Email :</strong> {{ $user->email }}</p>
        @if($user->telephone)
            <p><strong>Téléphone professionnel :</strong> {{ $user->telephone }}</p>
        @endif
        @if($user->numero_ordre)
            <p><strong>Numéro d’ordre :</strong> {{ $user->numero_ordre }}</p>
        @endif
        <p><strong>Rôle :</strong> {{ $user->role->name ?? '-' }}</p>
        <p><strong>Statut :</strong> {{ $user->is_active ? 'Actif' : 'Désactivé' }}</p>
    </div>
</div>
@endsection
