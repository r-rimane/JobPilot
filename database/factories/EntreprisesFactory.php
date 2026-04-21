<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Entreprises;

class EntreprisesFactory extends Factory
{
    protected $model = Entreprises::class;

    public function definition(): array
    {
        $secteurs = ['Informatique', 'Construction', 'Marketing', 'Santé', 'Finance', 'Éducation'];

        return [
            'nom' => $this->faker->company(),
            'secteur' => $this->faker->randomElement($secteurs),
            'localisation' => $this->faker->city(),
            'email' => $this->faker->unique()->companyEmail(),
            'telephone' => $this->faker->phoneNumber(),
            'description' => $this->faker->paragraphs(3, true),
        ];
    }
}
