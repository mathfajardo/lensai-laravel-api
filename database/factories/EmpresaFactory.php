<?php

namespace Database\Factories;

use App\Models\Empresa;
use App\Models\Plano;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Empresa>
 */
class EmpresaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'plano_id' => Plano::factory(),
            'tipo_documento' => fake()->randomElement(['cpf', 'cnpj']),
            'documento' => fake()->randomNumber(9, true),
            'nome' => fake()->company(),
            'data_vencimento' => '2030-01-01',
            'ativo' => 1,
            'cep' => fake()->randomNumber(8, true),
            'estado' => fake()->state(),
            'cidade' => fake()->city(),
            'bairro' => fake()->streetName(),
            'rua' => fake()->streetName(),
            'numero' => fake()->randomNumber(5, true),
            'email' => fake()->unique()->safeEmail(),
            'razao_social' => fake()->company(),
        ];
    }
}
