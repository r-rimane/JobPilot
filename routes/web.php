<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


use App\Http\Controllers\OffreController;
use App\Http\Controllers\EntrepriseController;
use App\Http\Controllers\CandidatController;
use App\Http\Controllers\UserController;


// --- Pages publiques ---
Route::get('/', [OffreController::class, 'index'])->name('home');
Route::get('/offres', [OffreController::class, 'index'])->name('offres.index');
Route::get('/offres/{offre}', [OffreController::class, 'show'])->name('offres.show');

Route::get('/entreprises', [EntrepriseController::class, 'index'])->name('entreprises.index');
Route::get('/entreprises/{entreprise}', [EntrepriseController::class, 'show'])->name('entreprises.show');

Route::get('/candidats', [CandidatController::class, 'index'])->name('candidats.index');
Route::get('/candidats/{candidat}', [CandidatController::class, 'show'])->name('candidats.show');


// --- Routes protégées (auth obligatoire) ---
Route::middleware(['auth'])->group(function () {
    
    // ✅ Route pour postuler à une offre
    Route::post('/offres/{offre}/postuler', [OffreController::class, 'postuler'])->name('offres.postuler');

    // Offres
    Route::get('/offres.create', [OffreController::class, 'create'])->name('offres.create');
    Route::post('/offres', [OffreController::class, 'store'])->name('offres.store');
    Route::get('/offres/{offre}/edit', [OffreController::class, 'edit'])->name('offres.edit');
    Route::put('/offres/{offre}', [OffreController::class, 'update'])->name('offres.update');
    Route::delete('/offres/{offre}', [OffreController::class, 'destroy'])->name('offres.destroy');

    // Entreprises
    Route::get('/entreprises.create', [EntrepriseController::class, 'create'])->name('entreprises.create');
    Route::post('/entreprises', [EntrepriseController::class, 'store'])->name('entreprises.store');
    Route::get('/entreprises/{entreprise}/edit', [EntrepriseController::class, 'edit'])->name('entreprises.edit');
    Route::put('/entreprises/{entreprise}', [EntrepriseController::class, 'update'])->name('entreprises.update');
    Route::delete('/entreprises/{entreprise}', [EntrepriseController::class, 'destroy'])->name('entreprises.destroy');

    // Candidats
    Route::get('/candidats.create', [CandidatController::class, 'create'])->name('candidats.create');
    Route::post('/candidats', [CandidatController::class, 'store'])->name('candidats.store');
    Route::get('/candidats/{candidat}/edit', [CandidatController::class, 'edit'])->name('candidats.edit');
    Route::put('/candidats/{candidat}', [CandidatController::class, 'update'])->name('candidats.update');
    Route::delete('/candidats/{candidat}', [CandidatController::class, 'destroy'])->name('candidats.destroy');
    
});



Route::middleware([RoleMiddleware::class . ':admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});


// --- Auth (Breeze) ---
require __DIR__.'/auth.php';
