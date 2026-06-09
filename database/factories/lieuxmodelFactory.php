<?php

namespace Database\Factories;

use App\Models\lieuxmodel;
use App\Models\Type;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<lieuxmodel>
 */
class lieuxmodelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->name(),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'type_id'=>Type::factory(),
            'image'=>fake()->imageUrl(),
        ];
    }
}
