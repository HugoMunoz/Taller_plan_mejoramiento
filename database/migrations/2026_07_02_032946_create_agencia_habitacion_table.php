<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reserva_agencia', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('agencia_id')->constrained('agencias')->cascadeOnDelete();

            $table->foreignId('habitacion_id')->constrained('habitaciones')->cascadeOnDelete();

            $table->date('fecha_ini');
            $table->date('fecha_fin');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reserva_agencia');
    }
};
