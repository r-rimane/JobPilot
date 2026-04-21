@extends('layouts.app')

@section('title', 'Gestion des utilisateurs')

@section('content')
<section class="hero">
    <h2>Gestion des utilisateurs</h2>
</section>

<main class="offer-show">
    @if(session('success'))
        <div class="flash-message success">{{ session('success') }}</div>
    @endif

    <table style="width:100%; border-collapse: collapse; margin-top: 30px;">
        <thead>
            <tr style="background-color: var(--marron); color: white;">
                <th style="padding: 10px; text-align:left;">Nom</th>
                <th style="padding: 10px; text-align:left;">Email</th>
                <th style="padding: 10px; text-align:left;">Rôle</th>
                <th style="padding: 10px; text-align:left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                @php
    $role = strtolower($user->role ?? '');
    $roleColor = match($role) {
        'admin' => '#e74c3c',
        'entreprise' => '#2980b9',
        'candidat' => '#27ae60',
        default => '#333',
    };
@endphp


                <tr style="background-color: #fff; border-bottom: 1px solid #ddd;">
                    <td style="padding: 10px; color: {{ $roleColor }}; font-weight: 600;">
                        {{ $user->name }}
                    </td>
                    <td style="padding: 10px;">{{ $user->email }}</td>
                    <td style="padding: 10px;">
                        <form action="{{ route('users.update', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="role" onchange="this.form.submit()" style="padding:5px; border-radius:5px; border:1px solid #ccc;">
                                <option value="admin" {{ strtolower($user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
<option value="entreprise" {{ strtolower($user->role) == 'entreprise' ? 'selected' : '' }}>Entreprise</option>
<option value="candidat" {{ strtolower($user->role) == 'candidat' ? 'selected' : '' }}>Candidat</option>
                            </select>
                        </form>
                    </td>
                    <td style="padding: 10px;">
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="new-offer-btn">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</main>
@endsection
