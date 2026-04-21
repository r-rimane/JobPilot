@extends('layouts.app')

@section('title', 'Liste des candidats')

@section('content')
<div class="hero">
    <h2>Nos Candidats</h2>
    <p>Découvrez les profils ayant postulé aux offres</p>
</div>

<div class="entreprises-grid">
    @foreach($candidats as $candidat)
        <div class="entreprise-card">
            <h3>{{ $candidat->prenom }} {{ $candidat->nom }}</h3>
            <p class="secteur">
                A postulé pour : 
                @if($candidat->offres->isEmpty())
                    —
                @else
                    {{ $candidat->offres->pluck('poste')->join(', ') }}
                @endif
            </p>
            <p class="localisation">{{ $candidat->email }}</p>
            <a href="{{ route('candidats.show', $candidat) }}" class="view-btn">Voir le profil</a>
        </div>
    @endforeach
</div>
@endsection
