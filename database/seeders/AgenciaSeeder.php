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
        $agencias = [
            ['codigo' => 'AGC-001', 'nombre' => 'Agencia Viajes Alfa', 'direccion' => 'Calle 12 #34-56, Bogotá', 'telefono' => '+57 1 234 5678', 'nombre_persona' => 'Ana María Ruiz'],
            ['codigo' => 'AGC-002', 'nombre' => 'Tours Caribe', 'direccion' => 'Av. 3 #45-67, Cartagena', 'telefono' => '+57 5 987 6543', 'nombre_persona' => 'Juan Pablo Gómez'],
            ['codigo' => 'AGC-003', 'nombre' => 'Rutas Andinas', 'direccion' => 'Cra. 9 #23-45, Medellín', 'telefono' => '+57 4 765 4321', 'nombre_persona' => 'Laura Fernández'],
        ];

        foreach ($agencias as $agencia) {
            Agencia::firstOrCreate(
                ['codigo' => $agencia['codigo']],
                $agencia
            );
        }
    }
}
