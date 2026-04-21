<?php

namespace App\Http\Controllers;

use App\Models\Entreprises;
use Illuminate\Http\Request;

class EntrepriseController extends Controller
{
    public function index()
    {
        $entreprises = Entreprises::all();
        return view('entreprises.index', compact('entreprises'));
    }

    public function show(Entreprises $entreprise)
    {
        return view('entreprises.show', compact('entreprise'));
    }

}
