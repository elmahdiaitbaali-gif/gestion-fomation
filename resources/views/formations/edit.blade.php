
@extends('layouts.app')

@section('content')

<h2 class="mb-4">Modifier une formation</h2>

<div class="card">
<div class="card-body">

<form action="{{ route('formations.update', $formation) }}" method="POST">
@csrf
@method('PUT')

@include('formations._form')

<button type="submit" class="btn btn-primary">Mettre à jour</button>
<a href="{{ route('formations.index') }}" class="btn btn-secondary">Annuler</a>

</form>

</div>
</div>

@endsection
