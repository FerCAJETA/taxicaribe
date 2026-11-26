<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    public function index()
    {
        // 1. Buscamos todas las rutas en la base de datos y las unimos con su Zona y Ciudad
        $rutas = DB::table('rutas')
            ->join('zonas as destino', 'rutas.destino_zona_id', '=', 'destino.id')
            ->leftJoin('ciudades_destino', 'destino.ciudad_destino_id', '=', 'ciudades_destino.id')
            ->select(
                'destino.id',
                'destino.nombre as name',
                'ciudades_destino.nombre as category_name',
                'rutas.tiempo_estimado_texto as time',
                'rutas.precio_base_usd as price_one_way',
                'rutas.precio_redondo_usd as price_round'
            )
            ->get();

        // 2. Agrupamos los resultados por el nombre de la ciudad (Ej: "Cancún", "Riviera Maya")
        // Laravel agrupa todo mágicamente en una colección.
        $grouped_zones = $rutas->groupBy('category_name');

        // 3. Mandamos esa información a la vista de Blade
        return view('transfers.index', compact('grouped_zones'));
    }
}