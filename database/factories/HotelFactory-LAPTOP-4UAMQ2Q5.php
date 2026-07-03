<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Hotel>
 */
class HotelFactory extends Factory
{
    protected $model = Hotel::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->company() . ' Hotel',
            'direccion' => fake()->address(),
            'telefono' => fake()->phoneNumber(),
            'año' => fake()->numberBetween(1995, 2025),
            'categoria_id' => function () {
                $categoria = Categoria::inRandomOrder()->first();
                return $categoria ? $categoria->id : Categoria::factory();
            },
        ];
    }
}
