@extends('layouts.app')

@section('title', 'Firmes')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-hospital"></i>
        Firmes / Fournisseurs
    </h1>
    <a href="{{ route('firmes.create') }}" class="btn btn-add">
        <i class="bi bi-plus-circle me-2"></i>
        Nouvelle firme
    </a>
</div>

<!-- Filtres -->
<div class="filter-card">
    <form method="GET" action="{{ route('firmes.index') }}" class="row g-3">
        <div class="col-md-8">
            <input type="text" name="search" class="form-control" placeholder="Rechercher une firme ou un pays..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-filter w-100">
                <i class="bi bi-funnel me-2"></i>
                Filtrer
            </button>
        </div>
    </form>
</div>

<!-- Table des firmes -->
@if($firmes->count() > 0)
    <div class="table-card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Pays</th>
                    <th>Médicaments</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($firmes as $firme)
                    <tr>
                        <td>
                            <span class="firme-name">
                                <i class="bi bi-hospital"></i>
                                {{ $firme->nom }}
                            </span>
                        </td>
                        <td>{{ $firme->pays ?? '-' }}</td>
                        <td>
                            <span class="badge-count">
                                {{ $firme->medicaments_count }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('firmes.show', $firme) }}" class="btn btn-action btn-edit" title="Voir détails">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('firmes.edit', $firme) }}" class="btn btn-action btn-edit" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('firmes.destroy', $firme) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr(e) ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-action btn-delete" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($firmes->hasPages())
        <div class="firmes-pagination">
            {{ $firmes->links('pagination::bootstrap-5') }}
        </div>
    @endif
@else
    <div class="table-card">
        <div class="no-data">
            <i class="bi bi-hospital"></i>
            <h5>Aucune firme</h5>
            <p class="mb-0">Commencez par <a href="{{ route('firmes.create') }}">créer une firme</a></p>
        </div>
    </div>
@endif
@endsection
