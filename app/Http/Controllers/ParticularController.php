<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Particular;

class ParticularController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Particular = Particular::included()->filter()->sort()->getOrPaginate();
        return response()->json($Particular);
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
        ]);

        $particular = Particular::create($validated);
        return response()->json($particular);
    }

    /**
     * Display the specified resource.
     */
    public function show(Particular $particular)
    {
        return response()->json($particular);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Particular $particular)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
        ]);

        $particular->update($validated);
        return $particular;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Particular $particular)
    {
        $particular->delete();
        return $particular;
    }
}