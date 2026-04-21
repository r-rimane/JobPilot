<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entreprises extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'secteur',
        'localisation',
        'email',
        'telephone',
        'description',
    ];

    public function offres()
{
    return $this->hasMany(Offres::class, 'entreprise_id');
}

}
