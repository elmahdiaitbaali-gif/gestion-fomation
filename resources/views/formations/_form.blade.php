
<div class="mb-3">
<label for="nom" class="form-label">Nom de la formation</label>
<input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $formation->nom ?? '') }}">
@error('nom')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>

<div class="mb-3">
<label for="description" class="form-label">Description</label>
<textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $formation->description ?? '') }}</textarea>
@error('description')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>

<div class="mb-3">
<label for="date_debut" class="form-label">Date de début</label>
<input type="date" name="date_debut" id="date_debut" class="form-control" value="{{ old('date_debut', $formation->date_debut ?? '') }}">
@error('date_debut')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>

<div class="mb-3">
<label for="duree_heures" class="form-label">Durée en heures</label>
<input type="number" name="duree_heures" id="duree_heures" class="form-control" value="{{ old('duree_heures', $formation->duree_heures ?? '') }}">
@error('duree_heures')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>

<div class="mb-3">
<label for="prix" class="form-label">Prix (DH)</label>
<input type="number" step="0.01" name="prix" id="prix" class="form-control" value="{{ old('prix', $formation->prix ?? '') }}">
@error('prix')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>

<div class="mb-3">
<label for="statut" class="form-label">Statut</label>
<select name="statut" id="statut" class="form-select">
@foreach(['Planifiée', 'En cours', 'Terminée'] as $statut)
<option value="{{ $statut }}" {{ old('statut', $formation->statut ?? 'Planifiée') == $statut ? 'selected' : '' }}>
{{ $statut }}
</option>
@endforeach
</select>
@error('statut')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>
