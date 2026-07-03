<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Habitacion;

class HabitacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Habitacion = Habitacion::included()->filter()->sort()->getOrPaginate();
        return response()->json($Habitacion);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo' => 'required|string|max:100',
            'hotel_id' => 'required|exists:hoteles,id',
        ]);

        $habitacion = Habitacion::create($validated);
        return response()->json($habitacion);
    }

    /**
     * Display the specified resource.
     */
    public function show(Habitacion $habitacion)
    {
        return response()->json($habitacion);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Habitacion $habitacion)
    {
        $validated = $request->validate([
            'tipo' => 'required|string|max:100',
            'hotel_id' => 'required|exists:hoteles,id',
        ]);

        $habitacion->update($validated);
        return $habitacion;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Habitacion $habitacion)
    {
        $habitacion->delete();
        return $habitacion;
    }
}