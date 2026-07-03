<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HabitacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $habitaciones = \App\Models\Habitacion::factory(50)->make()->map(function ($h) {
            return [
                'codigo' => $h->codigo,
                'tipo' => $h->tipo,
                'hotel_id' => $h->hotel_id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        \App\Models\Habitacion::upsert($habitaciones, ['codigo'], ['tipo', 'hotel_id', 'updated_at']);
    }
}
