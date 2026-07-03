<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agencia;
use App\Models\Habitacion;
use App\Models\ReservaAgencia;

class ReservaAgenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencias = Agencia::all();
        $habitaciones = Habitacion::all();

        $agencias->each(function ($agencia) use ($habitaciones) {
            $selected = $habitaciones->random(rand(1, 3))->mapWithKeys(function ($hab) {
                $inicio = fake()->dateTimeBetween('-30 days', '+10 days')->format('Y-m-d');
                $fin = fake()->dateTimeBetween($inicio, '+30 days')->format('Y-m-d');
                return [$hab->id => ['fecha_ini' => $inicio, 'fecha_fin' => $fin, 'created_at' => now(), 'updated_at' => now()]];
            });

            if ($selected->isNotEmpty()) {
                $agencia->habitaciones()->attach($selected->toArray());
            }
        });
    }
}
