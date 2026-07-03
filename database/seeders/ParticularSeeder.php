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
        $particulares = [
            ['codigo' => 'PAR-001', 'nombre' => 'Carlos Herrera', 'direccion' => 'Calle 20 #11-22, Bogotá', 'telefono' => '+57 1 765 4321'],
            ['codigo' => 'PAR-002', 'nombre' => 'Mariana López', 'direccion' => 'Av. 12 #34-56, Cali', 'telefono' => '+57 2 345 6789'],
            ['codigo' => 'PAR-003', 'nombre' => 'Sofía Martínez', 'direccion' => 'Cra. 15 #67-89, Barranquilla', 'telefono' => '+57 5 123 4567'],
            ['codigo' => 'PAR-004', 'nombre' => 'Miguel Sánchez', 'direccion' => 'Calle 30 #14-15, Pereira', 'telefono' => '+57 6 987 6543'],
        ];

        foreach ($particulares as $particular) {
            Particular::firstOrCreate(
                ['codigo' => $particular['codigo']],
                $particular
            );
        }
    }
}
