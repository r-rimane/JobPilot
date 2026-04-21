<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Offres;
use App\Models\Entreprises;
use App\Models\Candidats;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Exemple user de test
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Entreprises::factory()->count(15)->create();
        Offres::factory()->count(50)->create();


        Candidats::factory()->count(20)->create();

        // Générer 50 utilisateurs aléatoires
        User::factory()->count(50)->create();

        // Créer un admin spécifique si besoin
        User::updateOrCreate(
            ['email' => 'rayanademo@gmail.com'], // unique key
            [
                'name' => 'Rayan',
                'password' => Hash::make('rootroot'),
                'role' => 'admin',
            ]
        );
    }
}
