<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Hotel;

class HotelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hoteles = [
            [
                'nombre' => 'Hotel Sol y Luna',
                'direccion' => 'Calle 10 #45-12, Bogotá',
                'telefono' => '+57 1 345 6789',
                'año' => 2019,
                'categoria_codigo' => 'CAT-002',
            ],
            [
                'nombre' => 'Gran Mare Hotel',
                'direccion' => 'Av. Principal 234, Cartagena',
                'telefono' => '+57 5 678 1234',
                'año' => 2021,
                'categoria_codigo' => 'CAT-003',
            ],
            [
                'nombre' => 'Hostal Encanto',
                'direccion' => 'Calle 8 #12-34, Medellín',
                'telefono' => '+57 4 321 9876',
                'año' => 2015,
                'categoria_codigo' => 'CAT-001',
            ],
            [
                'nombre' => 'Hotel Cumbres Boutique',
                'direccion' => 'Carrera 15 #67-89, Santa Marta',
                'telefono' => '+57 5 432 1987',
                'año' => 2023,
                'categoria_codigo' => 'CAT-004',
            ],
        ];

        foreach ($hoteles as $hotelData) {
            $categoria = Categoria::where('codigo', $hotelData['categoria_codigo'])->first();

            if (! $categoria) {
                continue;
            }

            Hotel::firstOrCreate(
                ['nombre' => $hotelData['nombre']],
                [
                    'direccion' => $hotelData['direccion'],
                    'telefono' => $hotelData['telefono'],
                    'año' => $hotelData['año'],
                    'categoria_id' => $categoria->id,
                ]
            );
        }
    }
}
