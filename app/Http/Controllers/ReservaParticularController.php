<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReservaParticular;

class HabitacionParticularController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $HabitacionParticular = ReservaParticular::included()->filter()->sort()->getOrPaginate();
        return response()->json($HabitacionParticular);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'habitacion_id' => 'required|exists:habitaciones,id',
            'particular_id' => 'required|exists:particulares,id',
            'fecha_ini' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_ini',
        ]);

        $habitacionParticular = ReservaParticular::create($validated);
        return response()->json($habitacionParticular);
    }

    /**
     * Display the specified resource.
     */
    public function show(ReservaParticular $reservaParticular)
    {
        return response()->json($reservaParticular);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReservaParticular $reservaParticular)
    {
        $validated = $request->validate([
            'habitacion_id' => 'required|exists:habitaciones,id',
            'particular_id' => 'required|exists:particulares,id',
            'fecha_ini' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_ini',
        ]);

        $reservaParticular->update($validated);
        return $reservaParticular;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReservaParticular $reservaParticular)
    {
        $reservaParticular->delete();
        return $reservaParticular;
    }
}
