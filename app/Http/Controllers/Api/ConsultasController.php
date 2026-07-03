<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agencia;
use App\Models\Habitacion;
use Illuminate\Http\Request;

class ConsultasController extends Controller
{
    public function index()
    {
        return Habitacion::query()
            ->included()
            ->filter()
            ->sort()
            ->getOrPaginate();
    }

    public function reservasPorAgencia(Agencia $agencia)
    {
        $agencia->load('habitaciones');

        return response()->json($agencia->habitaciones);
    }

    public function show(Habitacion $habitacion)
    {
        if (request('included')) {
            $habitacion->load(...explode(',', request('included')));
        }

        return response()->json($habitacion);
    }
}
