@extends('layouts.app')

@section('title', $entreprise->nom)

@section('content')
    <section class="hero">
        <h2>{{ $entreprise->nom }}</h2>
        <p>Détails de l’entreprise</p>
    </section>

    <main class="entreprise-show">
        <div class="entreprise-card show-card">
            <h3>{{ $entreprise->nom }}</h3>
            <p class="secteur">{{ $entreprise->secteur ?? 'Non renseigné' }}</p>
            <p class="localisation">{{ $entreprise->localisation ?? 'Non renseignée' }}</p>
            <p>{{ $entreprise->email }}</p>
            <p>{{ $entreprise->telephone ?? 'Non renseigné' }}</p>
            
            <div class="description">
                <h4>Description</h4>
                <p>{{ $entreprise->description ?? 'Aucune description disponible.' }}</p>
            </div>

            <a href="/entreprises" class="btn-back">← Retour aux entreprises</a>
        </div>
    </main>
@endsection
