<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            ['codigo' => 'CAT-001', 'descripcion' => 'Hotel económico', 'iva' => 12.00],
            ['codigo' => 'CAT-002', 'descripcion' => 'Hotel estándar', 'iva' => 12.00],
            ['codigo' => 'CAT-003', 'descripcion' => 'Hotel de lujo', 'iva' => 19.00],
            ['codigo' => 'CAT-004', 'descripcion' => 'Hotel boutique', 'iva' => 19.00],
        ];

        foreach ($categorias as $categoria) {
            Categoria::firstOrCreate(
                ['codigo' => $categoria['codigo']],
                $categoria
            );
        }
    }
}
