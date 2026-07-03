<?php

namespace Database\Factories;

use App\Models\Agencia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agencia>
 */
class AgenciaFactory extends Factory
{
    protected $model = Agencia::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo' => strtoupper(fake()->unique()->bothify('AGC-###')),
            'nombre' => fake()->company(),
            'direccion' => fake()->address(),
            'telefono' => fake()->phoneNumber(),
            'nombre_persona' => fake()->name(),
        ];
    }
}
