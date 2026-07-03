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
        $reservas = [
            ['agencia_codigo' => 'AGC-001', 'habitacion_codigo' => 'HAB-001', 'fecha_ini' => '2026-07-05', 'fecha_fin' => '2026-07-10'],
            ['agencia_codigo' => 'AGC-002', 'habitacion_codigo' => 'HAB-004', 'fecha_ini' => '2026-07-08', 'fecha_fin' => '2026-07-12'],
            ['agencia_codigo' => 'AGC-003', 'habitacion_codigo' => 'HAB-007', 'fecha_ini' => '2026-08-01', 'fecha_fin' => '2026-08-05'],
        ];

        foreach ($reservas as $reserva) {
            $agencia = Agencia::where('codigo', $reserva['agencia_codigo'])->first();
            $habitacion = Habitacion::where('codigo', $reserva['habitacion_codigo'])->first();

            if (! $agencia || ! $habitacion) {
                continue;
            }

            ReservaAgencia::firstOrCreate(
                [
                    'agencia_id' => $agencia->id,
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
