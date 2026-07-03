<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agencia;

class AgenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencias = \App\Models\Agencia::factory(50)->make()->map(function ($a) {
            return [
                'codigo' => $a->codigo,
                'nombre' => $a->nombre,
                'direccion' => $a->direccion,
                'telefono' => $a->telefono,
                'nombre_persona' => $a->nombre_persona,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        \App\Models\Agencia::upsert($agencias, ['codigo'], ['nombre', 'direccion', 'telefono', 'nombre_persona', 'updated_at']);
    }
}
