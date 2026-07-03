<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Habitacion;
use App\Models\Particular;
use App\Models\ReservaParticular;

class ReservaParticularSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $particulares = Particular::all();
        $habitaciones = Habitacion::all();

        $particulares->each(function ($particular) use ($habitaciones) {
            $particular->habitaciones()->attach(
<<<<<<< HEAD
                $habitaciones->random(rand(1, 3))->pluck('id')
=======
            $habitaciones->random(rand(1, 3))->pluck('id')
>>>>>>> f4c75af (optimizacion de modelos)
            );
        });
    }
}
