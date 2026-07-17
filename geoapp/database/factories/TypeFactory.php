<?php

namespace Database\Factories;

use App\Models\Type;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Type>
 */
class TypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'libelle' => fake()->word(),
            'image' => fake()->imageUrl(), // Génère une URL d'image aléatoire (ex: https://picsum.photos/640/480)
            // Ou pour une URL statique si vous préférez : 'image' => 'default.png',
        ];
    }
}
