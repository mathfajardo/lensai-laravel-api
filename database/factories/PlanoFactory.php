<?php

namespace Database\Factories;

use App\Models\Plano;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plano>
 */
class PlanoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'valor' => fake()->numberBetween(10, 100),
            'limite_usuarios' => fake()->numberBetween(1, 5),
            'ativo' => 1,
        ];
    }
}
