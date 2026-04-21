@extends('layouts.app')

@section('title', 'Profil du candidat')

@section('content')
<div class="hero">
    <h2>Profil du candidat</h2>
</div>

<div class="entreprise-show">
    <div class="show-card">
        <h3>{{ $candidat->prenom }} {{ $candidat->nom }}</h3>
        <p><strong>Email :</strong> {{ $candidat->email }}</p>

        <p><strong>A postulé pour :</strong>
            @if($candidat->offres->isNotEmpty())
                @foreach($candidat->offres as $offre)
                    <a href="{{ route('offres.show', $offre->id) }}" 
                       style="text-decoration: underline; color: var(--marron);">
                        {{ $offre->poste }}
                    </a>
                    @if(!$loop->last), @endif
                @endforeach
            @else
                —
            @endif
        </p>

        <div class="description">
            <h4>Motivation</h4>
            <p>{{ $candidat->motivation }}</p>
        </div>

        @if($candidat->cv)
            <a href="{{ asset('storage/' . $candidat->cv) }}" target="_blank" class="btn-back">Voir le CV</a>
        @endif

        <a href="{{ route('candidats.index') }}" class="btn-back">← Retour</a>
    </div>
</div>
@endsection
