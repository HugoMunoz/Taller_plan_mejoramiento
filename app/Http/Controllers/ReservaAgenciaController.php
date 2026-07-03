<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReservaAgencia;

class ReservaAgenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ReservaAgencia = ReservaAgencia::included()->filter()->sort()->getOrPaginate();
        return response()->json($ReservaAgencia);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'habitacion_id' => 'required|exists:habitaciones,id',
            'agencia_id' => 'required|exists:agencias,id',
            'fecha_ini' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_ini',
        ]);

        $reservaAgencia = ReservaAgencia::create($validated);
        return response()->json($reservaAgencia);
    }

    /**
     * Display the specified resource.
     */
    public function show(ReservaAgencia $reservaAgencia)
    {
        return response()->json($reservaAgencia);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReservaAgencia $reservaAgencia)
    {
        $validated = $request->validate([
            'habitacion_id' => 'required|exists:habitaciones,id',
            'agencia_id' => 'required|exists:agencias,id',
            'fecha_ini' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_ini',
        ]);

        $reservaAgencia->update($validated);
        return $reservaAgencia;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReservaAgencia $reservaAgencia)
    {
        $reservaAgencia->delete();
        return $reservaAgencia;
    }
}