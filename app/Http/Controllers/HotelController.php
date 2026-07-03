<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;

class HotelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Hotel = Hotel::included()->filter()->sort()->getOrPaginate();
        return response()->json($Hotel);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150|unique:hoteles,nombre',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'año' => 'nullable|digits:4|integer',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $hotel = Hotel::create($validated);
        return response()->json($hotel);
    }

    /**
     * Display the specified resource.
     */
    public function show(Hotel $hotel)
    {
        return response()->json($hotel);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hotel $hotel)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150|unique:hoteles,nombre,' . $hotel->id,
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'año' => 'nullable|digits:4|integer',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $hotel->update($validated);
        return $hotel;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hotel $hotel)
    {
        $hotel->delete();
        return $hotel;
    }
}