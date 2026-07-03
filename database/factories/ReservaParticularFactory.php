<?php

namespace Database\Factories;

use App\Models\Habitacion;
use App\Models\Particular;
use App\Models\ReservaParticular;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReservaParticular>
 */
class ReservaParticularFactory extends Factory
{
    protected $model = ReservaParticular::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inicio = fake()->dateTimeBetween('-60 days', '+10 days');
        return [
            'particular_id' => Particular::factory(),
            'habitacion_id' => Habitacion::factory(),
            'fecha_ini' => $inicio->format('Y-m-d'),
            'fecha_fin' => fake()->dateTimeBetween($inicio, '+30 days')->format('Y-m-d'),
        ];
    }
}
