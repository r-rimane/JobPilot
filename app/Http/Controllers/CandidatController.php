<?php

namespace App\Http\Controllers;

use App\Models\Candidats;

class CandidatController extends Controller
{
    public function index()
    {
        // Charge toutes les offres liées pour éviter le N+1
        $candidats = Candidats::with('offres')->get();
        return view('candidats.index', compact('candidats'));
    }

    public function show(Candidats $candidat)
    {
        $candidat->load('offres'); // Charge aussi les offres pour le show
        return view('candidats.show', compact('candidat'));
    }
}

