@extends('layouts.app')

@section('title', $offre->poste)

@section('content')
<section class="hero">
    <h2>{{ $offre->poste }}</h2>
    <p>
        @if($offre->entreprise)
            <a href="{{ route('entreprises.show', $offre->entreprise->id) }}" style="text-decoration: underline; color: inherit;">
                {{ $offre->entreprise->nom }}
            </a>
        @else
            —
        @endif
        - {{ $offre->lieu }}
    </p>
</section>

<main class="offer-show">
    <div class="offer-card show-card">

        <h3>{{ $offre->poste }}</h3>
        <span class="badge {{ strtolower($offre->type) }}">{{ $offre->type }}</span>
        <p class="details">Publié le {{ \Carbon\Carbon::parse($offre->date)->locale('fr')->isoFormat('LL') }}</p>

        <div class="description">
            <h4>Description</h4>
            <p>{{ $offre->description }}</p>
        </div>
        <div class="candidats-section">
    <h4>Candidats ayant postulé :</h4>

    @if($offre->candidats->isEmpty())
        <p>Aucun candidat n’a encore postulé pour cette offre.</p>
    @else
        <ul>
            @foreach($offre->candidats as $candidat)
                <li>
                    <strong>{{ $candidat->prenom }} {{ $candidat->nom }}</strong>
                    — <a href="mailto:{{ $candidat->email }}">{{ $candidat->email }}</a>
                </li>
            @endforeach
        </ul>
    @endif
</div>


<hr>

<h4>Postuler un candidat à cette offre</h4>
<form action="{{ route('offres.postuler', $offre->id) }}" method="POST">
    @csrf
    <select name="candidat_id" required>
        <option value="">-- Choisir un candidat --</option>
        @foreach($candidats as $candidat)
            <option value="{{ $candidat->id }}">{{ $candidat->prenom }} {{ $candidat->nom }}</option>
        @endforeach
    </select>
    <button type="submit" class="view-btn">Postuler</button>
</form>




        <a href="/offres" class="btn-back">← Retour aux offres</a>
    </div>
</main>
@endsection
