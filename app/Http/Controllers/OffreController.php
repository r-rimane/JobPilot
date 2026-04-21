<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offres;
use App\Models\Entreprises;
use App\Models\Candidats;


class OffreController extends Controller
{
    public function index() {
        $offres = Offres::with('entreprise')->get();
        return view('offres.index', compact('offres'));
    }

    public function create() {
        $entreprises = Entreprises::all();
        return view('offres.create', compact('entreprises'));
    }

    public function store(Request $request) {
        $request->validate([
            'poste' => 'required|string|max:255',
            'entreprise_id' => 'required|exists:entreprises,id',
            'lieu' => 'required|string|max:255',
            'type' => 'required|string',
            'date' => 'required|date',
            'description' => 'required|string',
        ]);

        Offres::create($request->all());
        return redirect()->route('offres.index')->with('success', 'Offre créée avec succès');
    }

    public function show(Offres $offre)
{
    // Sélectionne uniquement les candidats qui **n'ont pas encore postulé à cette offre**
    $candidats = Candidats::whereDoesntHave('offres', function ($query) use ($offre) {
        $query->where('offres.id', $offre->id);
    })->get();

    return view('offres.show', compact('offre', 'candidats'));
}




    public function edit(Offres $offre) {
        $entreprises = Entreprises::all();
        return view('offres.edit', compact('offre', 'entreprises'));
    }

    public function update(Request $request, Offres $offre) {
        $request->validate([
            'poste' => 'required|string|max:255',
            'entreprise_id' => 'required|exists:entreprises,id',
            'lieu' => 'required|string|max:255',
            'type' => 'required|string',
            'date' => 'required|date',
            'description' => 'required|string',
        ]);

        $offre->update($request->all());
        return redirect()->route('offres.index')->with('warning', 'Offre mise à jour avec succès');
    }

    public function destroy(Offres $offre) {
        $offre->delete();
        return redirect()->route('offres.index')->with('error', 'Offre supprimée avec succès');
    }

    public function postuler(Request $request, Offres $offre)
{
    $request->validate([
        'candidat_id' => 'required|exists:candidats,id',
    ]);

    // Attache le candidat à l'offre
    $offre->candidats()->attach($request->candidat_id);

    return redirect()->route('offres.show', $offre)->with('success', 'Le candidat a bien postulé à cette offre.');
}


}
