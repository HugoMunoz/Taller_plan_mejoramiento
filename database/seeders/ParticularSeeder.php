<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Particular;

class ParticularSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $particulares = \App\Models\Particular::factory(50)->make()->map(function ($p) {
            return [
                'codigo' => $p->codigo,
                'nombre' => $p->nombre,
                'direccion' => $p->direccion,
                'telefono' => $p->telefono,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        \App\Models\Particular::upsert($particulares, ['codigo'], ['nombre', 'direccion', 'telefono', 'updated_at']);
    }
}
