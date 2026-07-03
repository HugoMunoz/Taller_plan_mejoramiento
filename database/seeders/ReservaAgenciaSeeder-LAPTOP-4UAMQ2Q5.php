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
<<<<<<< HEAD
     {
=======
    {
>>>>>>> f4c75af (optimizacion de modelos)
        $agencias = Agencia::all();
        $habitaciones = Habitacion::all();

        $agencias->each(function ($agencia) use ($habitaciones) {
            $agencia->habitaciones()->attach(
                $habitaciones->random(rand(1, 3))->pluck('id')
            );
        });
    }
}
