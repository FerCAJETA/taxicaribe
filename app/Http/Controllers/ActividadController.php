<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActividadController extends Controller
{
    /**
     * Paso 1: Mostrar Ciudades de Destino
     */
    public function index()
    {
        // Obtenemos todas las ciudades para la selección inicial
        $ciudades = DB::table('ciudades_destino')->get();
        return view('actividades.ciudades', compact('ciudades'));
    }

    /**
     * Paso 2: Mostrar Actividades filtradas por Ciudad Y por Etiquetas Múltiples
     */
    public function porCiudad($id, Request $request)
    {
        // 1. Buscamos la ciudad específica
        $ciudad = DB::table('ciudades_destino')->where('id', $id)->first();
        
        if (!$ciudad) {
            abort(404, 'Ciudad no encontrada');
        }

        // 2. Iniciamos la consulta base (Actividades de esta ciudad y activas)
        $query = DB::table('actividades')
            ->where('ciudad_destino_id', $id)
            ->where('activo', 1);

        // 3. LÓGICA DE FILTRADO MÚLTIPLE
        // Si el request trae el array 'tags', filtramos
        if ($request->has('tags') && is_array($request->tags)) {
            // Filtramos actividades que tengan al menos una de las etiquetas seleccionadas
            $query->whereIn('id', function($subquery) use ($request) {
                $subquery->select('actividad_id')
                         ->from('actividad_tags')
                         ->whereIn('etiqueta_id', $request->tags);
            });
        }

        // Ejecutamos la consulta final
        $actividades = $query->get();

        // 4. Obtenemos todas las etiquetas para pintar los filtros laterales
        $etiquetas = DB::table('etiquetas_filtro')->get();

        return view('actividades.index', compact('actividades', 'ciudad', 'etiquetas'));
    }

    /**
     * Paso 3: Mostrar el detalle de una actividad específica
     */
    public function detalle($id)
    {
        // Buscamos la actividad por ID
        $actividad = DB::table('actividades')->where('id', $id)->first();
    
        if (!$actividad) {
            abort(404, 'Actividad no encontrada');
        }

        // Decodificamos la galería JSON de la base de datos (si existe)
        $galeria = json_decode($actividad->galeria_imagenes) ?? [];

        return view('actividades.detalle', compact('actividad', 'galeria'));
    }
}