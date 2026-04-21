<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Offres;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Candidats>
 */
class CandidatsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'email' => $this->faker->unique()->safeEmail(),
            'cv' => null,
            'motivation' => $this->faker->paragraph(4),
            'offre_id' => Offres::inRandomOrder()->first()?->id ?? Offres::factory(),
        ];
    }
}
