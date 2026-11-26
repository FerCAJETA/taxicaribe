<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TourController extends Controller
{
    /**
     * Mostrar todos los Tours con filtros múltiples
     */
    public function index(Request $request)
    {
        // 1. Consulta base: Todos los tours activos
        $query = DB::table('tours')->where('activo', 1);

        // 2. Lógica de Filtros Múltiples
        if ($request->has('tags') && is_array($request->tags)) {
            $query->whereIn('id', function($subquery) use ($request) {
                $subquery->select('tour_id')
                         ->from('tour_tags')
                         ->whereIn('etiqueta_id', $request->tags);
            });
        }

        $tours = $query->get();

        // 3. Obtener etiquetas para el panel lateral
        $etiquetas = DB::table('etiquetas_filtro')->get();

        return view('tours.index', compact('tours', 'etiquetas'));
    }

    /**
     * Detalle del Tour
     */
    public function detalle($id)
    {
        $tour = DB::table('tours')->where('id', $id)->first();
        
        if (!$tour) {
            abort(404, 'Tour no encontrado');
        }

        // Buscamos el itinerario relacionado si existe
        $itinerario = DB::table('tour_itinerarios')
            ->where('tour_id', $id)
            ->orderBy('orden', 'asc')
            ->get();

        $galeria = json_decode($tour->galeria_imagenes) ?? [];

        return view('tours.detalle', compact('tour', 'galeria', 'itinerario'));
    }

    /**
     * PASO 2: Configurar Tour (Vehículo, Pickup, Datos Cliente)
     * Esta función conecta el detalle con la reserva final
     */
    public function configurarTour(Request $request)
    {
        $request->validate([
            'actividad_id' => 'required|integer',
            'fecha' => 'required|date',
            'adultos' => 'required|integer|min:1',
            'ninos' => 'nullable|integer|min:0'
        ]);

        // Buscamos el tour (lo llamamos $item para que sea compatible con la vista)
        $item = DB::table('tours')->where('id', $request->actividad_id)->first();
        
        if (!$item) abort(404);

        $totalPersonas = $request->adultos + ($request->ninos ?? 0);

        // 1. VEHÍCULOS (Filtramos por capacidad según el grupo)
        $vehiculos = DB::table('vehiculos')
            ->where('activo', 1)
            ->where('capacidad_pax', '>=', $totalPersonas)
            ->orderBy('precio_extra_usd', 'asc')
            ->get();

        // 2. EXTRAS (Opcionales para el tour)
        $extras = DB::table('extras')->where('activo', 1)->get();

        // 3. HOTELES (Para el pickup)
        $hoteles = DB::table('lugares')
            ->where('tipo', 'hotel')
            ->select('id', 'nombre', 'zona_id')
            ->orderBy('nombre', 'asc')
            ->get();

        // 4. ZONAS GENERALES Y AEROPUERTOS
        $zonasGenerales = DB::table('zonas')->where('tipo', 'general')->get();
        $aeropuertos = DB::table('zonas')->where('tipo', 'aeropuerto')->get();

        // 5. COLONIAS (Con su precio de pickup individual)
        $colonias = DB::table('lugares')
            ->where('tipo', 'colonia')
            ->select('id', 'nombre', 'zona_id', 'precio_pickup_usd')
            ->get();

        // Retornamos la vista específica de Tours que creamos
        return view('booking.configurar_tour', compact(
            'item', 'extras', 'hoteles', 'vehiculos', 
            'zonasGenerales', 'aeropuertos', 'colonias', 
            'request', 'totalPersonas'
        ));
    }
}