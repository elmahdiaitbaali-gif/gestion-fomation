
@extends('layouts.app')

@section('content')

<h2 class="mb-4">Ajouter une formation</h2>

<div class="card">
<div class="card-body">

<form action="{{ route('formations.store') }}" method="POST">
@csrf

@include('formations._form')

<button type="submit" class="btn btn-primary">Enregistrer</button>
<a href="{{ route('formations.index') }}" class="btn btn-secondary">Annuler</a>

</form>

</div>
</div>

@endsection
