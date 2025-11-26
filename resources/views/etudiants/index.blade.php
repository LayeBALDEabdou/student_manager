@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="text-dark">Étudiants</h1>
    <a href="{{ route('etudiants.create') }}" class="btn btn-primary">Ajouter un étudiant</a>
</div>

<div class="card mb-4 bg-white bg-opacity-90 rounded-3">
    <div class="card-body">
        <form method="GET" action="{{ route('etudiants.index') }}" class="row g-3 align-items-end">
            <!-- Recherche globale -->
            <div class="col-md-6">
                <label for="search" class="form-label fw-bold">Recherche globale</label>
                <input type="text" class="form-control" id="search" name="search" placeholder="Rechercher par nom ou email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <svg width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                    </svg>
                    Rechercher
                </button>
            </div>
            <div class="col-md-3">
                <a href="{{ route('etudiants.index') }}" class="btn btn-outline-secondary w-100">
                    <svg width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/>
                        <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466z"/>
                    </svg>
                    Réinitialiser
                </a>
            </div>
        </form>

        <!-- Filtres avancés -->
        <form method="GET" action="{{ route('etudiants.index') }}" class="row g-3 align-items-end mt-3">
            <div class="col-md-2">
                <label for="nom" class="form-label fw-bold">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" placeholder="Nom..." value="{{ request('nom') }}">
            </div>
            <div class="col-md-2">
                <label for="email" class="form-label fw-bold">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Email..." value="{{ request('email') }}">
            </div>
            <div class="col-md-2">
                <label for="filiere_id" class="form-label fw-bold">Filière</label>
                <select class="form-select" id="filiere_id" name="filiere_id">
                    <option value="">Toutes</option>
                    @foreach($filieres as $filiere)
                        <option value="{{ $filiere->id }}" {{ request('filiere_id') == $filiere->id ? 'selected' : '' }}>{{ $filiere->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="date_naissance_from" class="form-label fw-bold">Date naissance (de)</label>
                <input type="date" class="form-control" id="date_naissance_from" name="date_naissance_from" value="{{ request('date_naissance_from') }}">
            </div>
            <div class="col-md-2">
                <label for="date_naissance_to" class="form-label fw-bold">Date naissance (à)</label>
                <input type="date" class="form-control" id="date_naissance_to" name="date_naissance_to" value="{{ request('date_naissance_to') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success w-100">Filtrer</button>
            </div>
        </form>
    </div>
</div>

@if($etudiants->count() > 0)
<table class="table table-striped bg-white bg-opacity-90 rounded-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Date de naissance</th>
            <th>Filière</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($etudiants as $etudiant)
        <tr>
            <td>{{ $etudiant->id }}</td>
            <td>{{ $etudiant->nom }}</td>
            <td>{{ $etudiant->email }}</td>
            <td>{{ $etudiant->date_naissance ? $etudiant->date_naissance->format('d/m/Y') : 'N/A' }}</td>
            <td>{{ $etudiant->filiere ? $etudiant->filiere->nom : 'N/A' }}</td>
            <td>
                <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')" title="Supprimer">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                            <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                        </svg>
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p class="text-muted">Aucun étudiant trouvé.</p>
@endif

<div class="d-flex justify-content-center">
    {{ $etudiants->links() }}
</div>
@endsection
