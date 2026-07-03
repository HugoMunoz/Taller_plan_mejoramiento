<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agencia;

class AgenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Agencia = Agencia::included()->filter()->sort()->getOrPaginate();
        return response()->json($Agencia);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',            
            'nombre_persona' => 'required|string|max:150',
        ]);

        $agencia = Agencia::create($validated);
        return response()->json($agencia);
    }

    /**
     * Display the specified resource.
     */
    public function show(Agencia $agencia)
    {
        return response()->json($agencia);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Agencia $agencia)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',            
            'nombre_persona' => 'required|string|max:150',
        ]);

        $agencia->update($validated);
        return $agencia;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Agencia $agencia)
    {
        $agencia->delete();
        return $agencia;
    }
}