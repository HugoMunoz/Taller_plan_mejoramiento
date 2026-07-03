<?php

namespace Database\Factories;

use App\Models\Particular;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Particular>
 */
class ParticularFactory extends Factory
{
    protected $model = Particular::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo' => strtoupper(fake()->unique()->bothify('PAR-###')),
            'nombre' => fake()->name(),
            'direccion' => fake()->address(),
            'telefono' => fake()->phoneNumber(),
        ];
    }
}
