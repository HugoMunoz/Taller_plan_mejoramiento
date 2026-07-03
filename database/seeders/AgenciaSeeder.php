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
        \App\Models\Agencia::factory(50)->create();
    }
}
