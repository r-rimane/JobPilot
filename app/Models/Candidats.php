<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class Candidats extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'cv',
        'motivation'
    ];

    // Relation Many-to-Many avec Offres
    public function offres()
    {
        return $this->belongsToMany(
            Offres::class,      // modèle lié
            'candidat_offre',   // table pivot
            'candidats_id',     // clé étrangère de ce modèle
            'offres_id'         // clé étrangère du modèle lié
        );
    }
}
