<?php

namespace App\Http\Controllers;

use App\Models\Agencia;
use App\Models\Categoria;
use App\Models\Habitacion;
use App\Models\Hotel;
use App\Models\Particular;
use App\Models\ReservaAgencia;
use App\Models\ReservaParticular;
use Illuminate\Http\Request;

class ConsultasController extends Controller
{
    public function index()
    {
        return response()->json([
            'routes' => [
                'hoteles' => url('consultas/hoteles'),
                'habitaciones' => url('consultas/habitaciones'),
                'agencias' => url('consultas/agencias'),
                'particulares' => url('consultas/particulares'),
                'categorias' => url('consultas/categorias'),
                'reservas-agencia' => url('consultas/reservas-agencia'),
                'reservas-particulares' => url('consultas/reservas-particulares'),
            ],
            'instructions' => 'Use query string parameters included, filter and sort. Example: ?included=hotel&filter[tipo]=Suite&sort=-codigo',
        ]);
    }

    public function hoteles(Request $request)
    {
        $data = Hotel::included()->filter()->sort()->getOrPaginate();
        return response()->json($data);
    }

    public function habitaciones(Request $request)
    {
        $data = Habitacion::included()->filter()->sort()->getOrPaginate();
        return response()->json($data);
    }

    public function agencias(Request $request)
    {
        $data = Agencia::included()->filter()->sort()->getOrPaginate();
        return response()->json($data);
    }

    public function particulares(Request $request)
    {
        $data = Particular::included()->filter()->sort()->getOrPaginate();
        return response()->json($data);
    }

    public function categorias(Request $request)
    {
        $data = Categoria::included()->filter()->sort()->getOrPaginate();
        return response()->json($data);
    }

    public function reservasAgencia(Request $request)
    {
        $data = ReservaAgencia::included()->filter()->sort()->getOrPaginate();
        return response()->json($data);
    }

    public function reservasParticulares(Request $request)
    {
        $data = ReservaParticular::included()->filter()->sort()->getOrPaginate();
        return response()->json($data);
    }
}
