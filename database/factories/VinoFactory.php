<?php

namespace Database\Factories;

use App\Models\Vino;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vino>
 */
class VinoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'naziv' => fake()->word(),
            'vrsta' => fake()->randomElement(['Crno', 'Bijelo']),
            'cijena' => fake()->randomFloat(2, 10, 100),
            'podrum_id' => \App\Models\Podrum::factory(),
        ];
    }
}
?>
