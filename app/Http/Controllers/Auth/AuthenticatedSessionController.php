<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session; // 👈 Ajoute cette ligne
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (!Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
        return back()->with('error', 'Identifiants incorrects. Vérifie ton email ou ton mot de passe.');
    }

    $request->session()->regenerate();

    Session::flash('success', 'Connexion réussie ! Bienvenue 🌿');

    return redirect()->intended('/offres'); // ou /dashboard
}
    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
{
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Flash message pour déconnexion
    Session::flash('warning', 'Vous êtes bien déconnecté 🌿');

    return redirect('/offres'); // redirection vers offres
}


}
