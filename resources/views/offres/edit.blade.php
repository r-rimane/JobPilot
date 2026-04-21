@extends('layouts.app')

@section('title', 'Modifier l\'offre')

@section('content')
<section class="hero">
    <h2>Modifier l'offre : {{ $offre->poste }}</h2>
</section>

<main class="offer-show">
    <div class="show-card">
        <form class="edit-form" action="{{ route('offres.update', $offre->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="poste">Poste</label>
            <input type="text" name="poste" id="poste" value="{{ old('poste', $offre->poste) }}" required>

            <label for="entreprise_id">Entreprise</label>
            <select name="entreprise_id" id="entreprise_id" required>
                @foreach($entreprises as $entreprise)
                    <option value="{{ $entreprise->id }}" {{ $offre->entreprise_id == $entreprise->id ? 'selected' : '' }}>
                        {{ $entreprise->nom }}
                    </option>
                @endforeach
            </select>

            <label for="lieu">Lieu</label>
            <input type="text" name="lieu" id="lieu" value="{{ old('lieu', $offre->lieu) }}" required>

            <label for="type">Type de contrat</label>
            <select name="type" id="type" required>
                <option value="CDI" {{ $offre->type=='CDI'?'selected':'' }}>CDI</option>
                <option value="CDD" {{ $offre->type=='CDD'?'selected':'' }}>CDD</option>
                <option value="Indépendant" {{ $offre->type=='Indépendant'?'selected':'' }}>Indépendant</option>
            </select>

            <label for="date">Date de publication</label>
            <input type="date" name="date" id="date" value="{{ old('date', $offre->date) }}" required>

            <label for="description">Description</label>
            <textarea name="description" id="description" rows="6" required>{{ old('description', $offre->description) }}</textarea>

            <button type="submit" class="view-btn">Mettre à jour</button>
        </form>
        <a href="{{ route('offres.index') }}" class="btn-back">← Retour aux offres</a>
    </div>
</main>
@endsection
