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
        $reservas = [
            ['particular_codigo' => 'PAR-001', 'habitacion_codigo' => 'HAB-002', 'fecha_ini' => '2026-07-10', 'fecha_fin' => '2026-07-12'],
            ['particular_codigo' => 'PAR-002', 'habitacion_codigo' => 'HAB-005', 'fecha_ini' => '2026-07-15', 'fecha_fin' => '2026-07-18'],
            ['particular_codigo' => 'PAR-003', 'habitacion_codigo' => 'HAB-008', 'fecha_ini' => '2026-07-20', 'fecha_fin' => '2026-07-25'],
        ];

        foreach ($reservas as $reserva) {
            $particular = Particular::where('codigo', $reserva['particular_codigo'])->first();
            $habitacion = Habitacion::where('codigo', $reserva['habitacion_codigo'])->first();

            if (! $particular || ! $habitacion) {
                continue;
            }

            ReservaParticular::firstOrCreate(
                [
                    'particular_id' => $particular->id,
                    'habitacion_id' => $habitacion->id,
                    'fecha_ini' => $reserva['fecha_ini'],
                ],
                [
                    'fecha_fin' => $reserva['fecha_fin'],
                ]
            );
        }
    }
}
