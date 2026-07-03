<?php

namespace Database\Factories;

use App\Models\Agencia;
use App\Models\Habitacion;
use App\Models\ReservaAgencia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReservaAgencia>
 */
class ReservaAgenciaFactory extends Factory
{
    protected $model = ReservaAgencia::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inicio = fake()->dateTimeBetween('-60 days', '+10 days');
        return [
            'agencia_id' => Agencia::factory(),
            'habitacion_id' => Habitacion::factory(),
            'fecha_ini' => $inicio->format('Y-m-d'),
            'fecha_fin' => fake()->dateTimeBetween($inicio, '+30 days')->format('Y-m-d'),
        ];
    }
}
