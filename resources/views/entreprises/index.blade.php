@extends('layouts.app')

@section('title', 'Entreprises')

@section('content')
<section class="hero">
    <h2>Liste des entreprises</h2>
    <p>Découvrez les entreprises et leurs informations</p>
</section>

<main class="entreprises-grid">
    @foreach($entreprises as $entreprise)
        <div class="entreprise-card">
            <h3>{{ $entreprise->nom }}</h3>
            <p class="secteur">{{ $entreprise->secteur }}</p>
            <p class="localisation">{{ $entreprise->localisation }}</p>
            <a href="{{ route('entreprises.show', $entreprise->id) }}" class="view-btn">Voir l'entreprise</a>
        </div>
    @endforeach
</main>
@endsection
