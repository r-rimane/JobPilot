<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offres extends Model
{
    use HasFactory;

    protected $fillable = [
        'poste',
        'entreprise_id',
        'lieu',
        'type',
        'date',
        'description'
    ];

    // Relation Many-to-Many avec Candidats
    public function candidats()
    {
        return $this->belongsToMany(
            Candidats::class,
            'candidat_offre',
            'offres_id',
            'candidats_id'
        );
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprises::class, 'entreprise_id');
    }
}
