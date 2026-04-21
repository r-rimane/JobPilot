@extends('layouts.app')

@section('title', 'Inscription')

@section('content')




<section class="hero">
    <h2>Créer un compte</h2>
    <p>Rejoins la communauté JobPilot ✨</p>
</section>




<main class="offer-show">

{{-- Messages Flash --}}
@if (session('success'))
    <div class="flash-message success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="flash-message error">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="flash-message error">
        <ul style="list-style:none;padding:0;margin:0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="show-card" style="width: 800px;">
        <form class="edit-form" method="POST" action="{{ route('register') }}" style="width: 800px;">
            @csrf

            <label for="name">Nom complet</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>

            <label for="email">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>

            <label for="password">Mot de passe</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">

            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>

            <button type="submit" class="view-btn">S’inscrire</button>
        </form>

        <a href="{{ route('login') }}" class="btn-back">→ Déjà un compte ? Se connecter</a>
    </div>
</main>
@endsection
