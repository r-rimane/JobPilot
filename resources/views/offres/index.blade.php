@extends('layouts.app')

@section('title', 'Offres')

@section('content')
    <!-- Hero section -->
    <section class="hero">
        <h2>NOS OFFRES D'EMPLOI</h2>
        <p>Découvrez les opportunités disponibles et trouvez le poste qui vous correspond.</p>
    </section>
    <!-- Bouton créer une nouvelle offre -->
    <div class="new-offer-container">
        <a href="{{ route('offres.create') }}" class="new-offer-btn">
            <i class="fa-solid fa-plus"></i> Nouvelle offre
        </a>
    </div>
    @if(session('success'))
    <div class="flash-message success">
        {{ session('success') }}
    </div>
@endif

@if(session('warning'))
    <div class="flash-message warning">
        {{ session('warning') }}
    </div>
@endif

@if(session('error'))
    <div class="flash-message error">
        {{ session('error') }}
    </div>
@endif
    <!-- Offres -->
    <main>

        <div class="offers-grid">
            @foreach($offres as $offre)
                <div class="offer-card">
                    <h3>{{ $offre->poste }}</h3>
                    <p class="entreprise">{{ $offre->entreprise->nom }}</p>
                    <p class="details">{{ $offre->lieu }}</p>

                    <span class="badge {{ strtolower($offre->type) }}">
                        {{ $offre->type }}
                    </span>

                    <p class="details">
                        Publié le {{ \Carbon\Carbon::parse($offre->date)->locale('fr')->translatedFormat('d F Y') }}
                    </p>

                    <!-- Icônes CRUD -->
                    <div class="crud-icons">
                        <!-- Voir -->
                        <a href="{{ route('offres.show', $offre->id) }}" title="Voir l'offre">
                            <i class="fa-solid fa-eye"></i>
                        </a>

                        <!-- Modifier -->
                        <a href="{{ route('offres.edit', $offre->id) }}" title="Modifier l'offre" >
                            <i class="fa-solid fa-pen"></i>
                        </a>

                        <!-- Supprimer -->
                        <form action="{{ route('offres.destroy', $offre->id) }}" 
                        method="POST" 
                        style="display:inline;" 
                        onsubmit="return confirm('Es-tu sûr de vouloir supprimer cette offre ?');">
                        @csrf
                        @method('DELETE')
                            <button type="submit" title="Supprimer l'offre">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>

                    </div>
                </div>
            @endforeach
        </div>
    </main>
@endsection
