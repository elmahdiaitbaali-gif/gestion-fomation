
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
<h2>Liste des formations</h2>
<a href="{{ route('formations.create') }}" class="btn btn-primary">Ajouter une formation</a>
</div>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<div class="card">
<div class="card-body">

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Nom</th>
<th>Date de début</th>
<th>Durée (heures)</th>
<th>Prix</th>
<th>Statut</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
@forelse($formations as $formation)
<tr>
<td>{{ $formation->id }}</td>
<td>{{ $formation->nom }}</td>
<td>{{ $formation->date_debut }}</td>
<td>{{ $formation->duree_heures }}</td>
<td>{{ $formation->prix }} DH</td>
<td>{{ $formation->statut }}</td>
<td>
<a href="{{ route('formations.show', $formation) }}" class="btn btn-info btn-sm">Voir</a>
<a href="{{ route('formations.edit', $formation) }}" class="btn btn-warning btn-sm">Modifier</a>

<form action="{{ route('formations.destroy', $formation) }}" method="POST" class="d-inline">
@csrf
@method('DELETE')
<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer cette formation ?')">Supprimer</button>
</form>
</td>
</tr>
@empty
<tr>
<td colspan="7" class="text-center">Aucune formation disponible.</td>
</tr>
@endforelse
</tbody>
</table>

{{ $formations->links() }}

</div>
</div>

@endsection
