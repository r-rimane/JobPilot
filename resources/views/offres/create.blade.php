@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<section class="hero">
    <h2>Connexion</h2>
    <p>Heureux de te revoir sur JobPilot 🌿</p>
</section>

<main class="offer-show">
    <div class="show-card">
        <form class="edit-form" method="POST" action="{{ route('login') }}">
            @csrf

            <label for="email">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Mot de passe</label>
            <input id="password" type="password" name="password" required>

            <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                <input type="checkbox" id="remember_me" name="remember">
                <label for="remember_me" style="font-size:0.9rem;font-weight:400;">Se souvenir de moi</label>
            </div>

            <button type="submit" class="view-btn">Se connecter</button>

            @if (Route::has('password.request'))
                <p style="margin-top:15px;">
                    <a href="{{ route('password.request') }}" style="color:var(--marron-clair);text-decoration:none;">
                        Mot de passe oublié ?
                    </a>
                </p>
            @endif
        </form>

        <a href="{{ route('register') }}" class="btn-back">→ Créer un compte</a>
    </div>
</main>
@endsection
