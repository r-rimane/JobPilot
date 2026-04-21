<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Afficher tous les utilisateurs
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // Mettre à jour le rôle d'un utilisateur
    public function update(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,entreprise,candidat',
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->route('users.index')->with('success', 'Rôle mis à jour !');
    }



    public function destroy(User $user)
    {
        // Tu peux ajouter une vérification pour ne pas supprimer l'admin par exemple
        if ($user->role === 'Admin') {
            return back()->with('error', 'Impossible de supprimer un administrateur.');
        }

        $user->delete();

        return back()->with('success', 'Utilisateur supprimé avec succès !');
    }
}
