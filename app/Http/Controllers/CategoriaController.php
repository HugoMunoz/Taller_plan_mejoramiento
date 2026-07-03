<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Categoria = Categoria::included()->filter()->sort()->getOrPaginate();
        return response()->json($Categoria);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'iva' => 'required|numeric|min:0',
            'descripcion' => 'required|string|max:255',
        ]);

        $categoria = Categoria::create($validated);
        return response()->json($categoria);
    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria)
    {
        return response()->json($categoria);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        $validated = $request->validate([
            'iva' => 'required|numeric|min:0',
            'descripcion' => 'required|string|max:255',
        ]);

        $categoria->update($validated);
        return $categoria;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return $categoria;
    }
}