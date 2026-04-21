<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Offres;
use App\Models\Entreprises;

class OffresFactory extends Factory
{
    protected $model = Offres::class;

    public function definition(): array
    {
        $types = ['CDI', 'CDD', 'Indépendant'];
        $cities = ['Mâcon','Lyon','Villefranche','Paris','Marseille','Toulouse','Bordeaux'];

        return [
            'poste' => ucfirst($this->faker->jobTitle()),
            'entreprise_id' => Entreprises::inRandomOrder()->first()->id,
            'lieu' => $this->faker->randomElement($cities),
            'type' => $this->faker->randomElement($types),
            'date' => $this->faker->dateTimeBetween('-2 months', '+1 month')->format('Y-m-d'),
            'description' => $this->faker->paragraphs(3, true),

        ];
    }
}
