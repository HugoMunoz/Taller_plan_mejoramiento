<?php

namespace Database\Factories;

use App\Models\Habitacion;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Habitacion>
 */
class HabitacionFactory extends Factory
{
    protected $model = Habitacion::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo' => strtoupper(fake()->unique()->bothify('HAB-###')),
            'tipo' => fake()->randomElement(['Individual', 'Doble', 'Suite', 'Familiar', 'Junior Suite']),
            'hotel_id' => function () {
                $hotel = Hotel::inRandomOrder()->first();
                return $hotel ? $hotel->id : Hotel::factory();
            },
        ];
    }
}
