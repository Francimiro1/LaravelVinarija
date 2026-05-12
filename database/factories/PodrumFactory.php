<?php

namespace Database\Factories;

use App\Models\Podrum;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Podrum>
 */
class PodrumFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'naziv' => fake()->company(),
            'lokacija' => fake()->city(),
        ];
    }
}
?>
