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
        $categories = \App\Models\Categoria::factory(50)->make()->map(function ($cat) {
            return [
                'codigo' => $cat->codigo,
                'descripcion' => $cat->descripcion,
                'iva' => $cat->iva,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        // Use upsert to avoid duplicate-key errors when seeding multiple times
        \App\Models\Categoria::upsert($categories, ['codigo'], ['descripcion', 'iva', 'updated_at']);
    }
}
