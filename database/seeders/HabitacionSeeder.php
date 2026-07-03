<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Habitacion;
use App\Models\Hotel;

class HabitacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $habitaciones = [
            ['codigo' => 'HAB-001', 'tipo' => 'Individual', 'hotel_nombre' => 'Hotel Sol y Luna'],
            ['codigo' => 'HAB-002', 'tipo' => 'Doble', 'hotel_nombre' => 'Hotel Sol y Luna'],
            ['codigo' => 'HAB-003', 'tipo' => 'Suite', 'hotel_nombre' => 'Hotel Sol y Luna'],
            ['codigo' => 'HAB-004', 'tipo' => 'Individual', 'hotel_nombre' => 'Gran Mare Hotel'],
            ['codigo' => 'HAB-005', 'tipo' => 'Doble', 'hotel_nombre' => 'Gran Mare Hotel'],
            ['codigo' => 'HAB-006', 'tipo' => 'Familiar', 'hotel_nombre' => 'Gran Mare Hotel'],
            ['codigo' => 'HAB-007', 'tipo' => 'Doble', 'hotel_nombre' => 'Hostal Encanto'],
            ['codigo' => 'HAB-008', 'tipo' => 'Suite', 'hotel_nombre' => 'Hostal Encanto'],
            ['codigo' => 'HAB-009', 'tipo' => 'Junior Suite', 'hotel_nombre' => 'Hotel Cumbres Boutique'],
            ['codigo' => 'HAB-010', 'tipo' => 'Suite', 'hotel_nombre' => 'Hotel Cumbres Boutique'],
        ];

        foreach ($habitaciones as $habitacionData) {
            $hotel = Hotel::where('nombre', $habitacionData['hotel_nombre'])->first();

            if (! $hotel) {
                continue;
            }

            Habitacion::firstOrCreate(
                ['codigo' => $habitacionData['codigo']],
                [
                    'tipo' => $habitacionData['tipo'],
                    'hotel_id' => $hotel->id,
                ]
            );
        }
    }
}
