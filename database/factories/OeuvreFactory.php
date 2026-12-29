<?php

namespace Database\Factories;

use App\Models\Studio;
use Illuminate\Database\Eloquent\Factories\Factory;

class OeuvreFactory extends Factory
{
    public function definition(): array
    {
        return [
            'titre' => fake()->words(3, true),
            'type_oeuvre' => fake()->randomElement(['Anime', 'Manga']),
            'annee' => fake()->numberBetween(1980, 2025),
            'status' => fake()->randomElement(['en_cours', 'termine']),
            'nb_episodes_tomes' => fake(),
            'studio_id' => Studio::inRandomOrder()->first()?->id,
            'image' => fake()->imageUrl(300, 450),
            'synopsis' => fake()->paragraph(),
            'note' => fake()->randomFloat(1, 1, 10),
        ];
    }
}
