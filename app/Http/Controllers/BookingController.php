<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // =========================================================
    // SECCIÓN 1: TRASLADOS (TRANSFERS)
    // =========================================================
    public function createTransfer($id) { 
        $ruta = DB::table('rutas')
            ->join('zonas as destino', 'rutas.destino_zona_id', '=', 'destino.id')
            ->where('destino.id', $id)
            ->select('rutas.id as ruta_id', 'destino.nombre as destino_nombre', 'rutas.precio_base_usd', 'rutas.precio_redondo_usd')
            ->first();

        if (!$ruta) abort(404, 'Ruta no encontrada');
        $vehiculos = DB::table('vehiculos')->where('activo', 1)->get();
        return view('booking.transfer', compact('ruta', 'vehiculos'));
    }

    public function storeTransfer(Request $request) { 
        $ruta = DB::table('rutas')->where('id', $request->ruta_id)->first();
        $vehiculo = DB::table('vehiculos')->where('id', $request->vehiculo_id)->first();
        $precioBase = $request->tipo_viaje == 'redondo' ? $ruta->precio_redondo_usd : $ruta->precio_base_usd;
        $costoExtraVehiculo = $vehiculo->precio_extra_usd * ($request->tipo_viaje == 'redondo' ? 2 : 1);
        $totalUsd = $precioBase + $costoExtraVehiculo;
        
        $setting = DB::table('settings')->where('clave', 'tipo_cambio_usd_mxn')->first();
        $tipoCambio = $setting ? $setting->valor : 20.50;
        
        $codigoCorto = 'RES-' . strtoupper(Str::random(5));
        
        $reservaId = DB::table('reservas')->insertGetId([
            'uuid_ticket' => Str::uuid(), 
            'codigo_reserva_corto' => $codigoCorto, 
            'cliente_nombre' => $request->cliente_nombre, 
            'cliente_email' => $request->cliente_email, 
            'cliente_telefono' => $request->cliente_telefono, 
            'tipo_servicio' => 'traslado', 
            'status' => 'pendiente_validacion', 
            'total_usd' => $totalUsd, 
            'tipo_cambio_aplicado' => $tipoCambio, 
            'total_mxn_estimado' => $totalUsd * $tipoCambio, 
            'fecha_creacion' => now(),
        ]);

        DB::table('reservas_traslado_detalles')->insert([
            'reserva_id' => $reservaId, 
            'ruta_id' => $request->ruta_id, 
            'vehiculo_id' => $request->vehiculo_id, 
            'tipo_viaje' => $request->tipo_viaje, 
            'origen_texto' => 'Aeropuerto Cancún (CUN)', 
            'destino_texto' => 'Destino reservado', 
            'num_vuelo' => $request->num_vuelo, 
            'fecha_servicio' => $request->fecha_servicio, 
            'hora_servicio' => $request->hora_servicio,
        ]);

        return redirect('/booking/success/' . $codigoCorto);
    }

    // =========================================================
    // SECCIÓN 2: ACTIVIDADES Y TOURS (UNIFICADO)
    // =========================================================

    public function configurarActividad(Request $request)
    {
        // Forzamos el tipo de servicio a 'actividad' si no viene en el request
        $tipoServicio = $request->input('tipo_servicio', 'actividad');

        $request->validate([
            'actividad_id' => 'required|integer', 
            'fecha' => 'required|date', 
            'adultos' => 'required|integer|min:1', 
            'ninos' => 'nullable|integer|min:0'
        ]);

        // Determinar tabla
        $tabla = ($tipoServicio == 'tour') ? 'tours' : 'actividades';
        
        $item = DB::table($tabla)->where('id', $request->actividad_id)->first();
        if (!$item) abort(404, 'Servicio no encontrado');

        $totalPersonas = $request->adultos + ($request->ninos ?? 0);

        // 1. VEHÍCULOS
        $vehiculos = DB::table('vehiculos')
            ->where('activo', 1)
            ->where('capacidad_pax', '>=', $totalPersonas)
            ->orderBy('precio_extra_usd', 'asc')
            ->get();

        $extras = DB::table('extras')->where('activo', 1)->get();
        $hoteles = DB::table('lugares')->where('tipo', 'hotel')->select('id', 'nombre', 'zona_id')->orderBy('nombre', 'asc')->get();
        $zonasGenerales = DB::table('zonas')->where('tipo', 'general')->select('id', 'nombre', 'precio_pickup_usd')->orderBy('nombre', 'asc')->get();
        $aeropuertos = DB::table('zonas')->where('tipo', 'aeropuerto')->select('id', 'nombre', 'precio_pickup_usd')->get();
        $colonias = DB::table('lugares')->where('tipo', 'colonia')->select('id', 'nombre', 'zona_id', 'precio_pickup_usd')->orderBy('nombre', 'asc')->get();

        // IMPORTANTE: Retornamos la vista enviando $item (que puede ser tour o actividad)
        return view('booking.configurar_actividad', compact(
            'item', 'extras', 'hoteles', 'vehiculos',
            'zonasGenerales', 'aeropuertos', 'colonias',
            'request', 'totalPersonas'
        ));
    }

    public function storeActividad(Request $request)
    {
        $tipoServicio = $request->input('tipo_servicio', 'actividad');
        $tabla = ($tipoServicio == 'tour') ? 'tours' : 'actividades';
        
        $item = DB::table($tabla)->where('id', $request->actividad_id)->first();
        
        $setting = DB::table('settings')->where('clave', 'tipo_cambio_usd_mxn')->first();
        $tipoCambio = $setting ? $setting->valor : 20.50;

        $costoBase = ($request->adultos * $item->precio_adulto_usd) + ($request->ninos * $item->precio_nino_usd);
        
        $vehiculoPrecio = 0;
        if($request->has('vehiculo_id')) {
            $vehiculo = DB::table('vehiculos')->where('id', $request->vehiculo_id)->first();
            if($vehiculo) $vehiculoPrecio = $vehiculo->precio_extra_usd;
        }

        $costoExtras = 0;
        $extrasSeleccionados = []; 
        $totalPersonas = $request->adultos + ($request->ninos ?? 0);

        if ($request->has('extras')) {
            foreach($request->extras as $extraId) {
                $extraDb = DB::table('extras')->where('id', $extraId)->first();
                if($extraDb) {
                    $precioAplicar = ($extraDb->tipo_cobro == 'por_persona') ? $extraDb->precio_usd * $totalPersonas : $extraDb->precio_usd;
                    $costoExtras += $precioAplicar;
                    $extrasSeleccionados[] = ['extra_id' => $extraDb->id, 'precio_unitario' => $extraDb->precio_usd, 'total_fila' => $precioAplicar];
                }
            }
        }

        $costoPickup = 0;
        $puntoEncuentro = '';

        if ($request->tipo_ubicacion == 'hotel') {
            $hotel = DB::table('lugares')->where('id', $request->lugar_hotel_id)->first();
            if ($hotel) {
                $zona = DB::table('zonas')->where('id', $hotel->zona_id)->first();
                if ($zona) $costoPickup = $zona->precio_pickup_usd;
                $puntoEncuentro = "Hotel: " . $hotel->nombre . ($request->referencias_hotel ? " | Ref: " . $request->referencias_hotel : "");
            }
        } 
        elseif ($request->tipo_ubicacion == 'airbnb') {
            if ($request->lugar_colonia_id) {
                $colonia = DB::table('lugares')->where('id', $request->lugar_colonia_id)->first();
                if ($colonia) {
                    $costoPickup = $colonia->precio_pickup_usd;
                    $puntoEncuentro = "Airbnb: " . ($request->direccion_airbnb ?? '') . " (" . $colonia->nombre . ")";
                }
            } 
            elseif ($request->lugar_zona_id) {
                $zona = DB::table('zonas')->where('id', $request->lugar_zona_id)->first();
                if ($zona) {
                    $costoPickup = $zona->precio_pickup_usd;
                    $puntoEncuentro = "Airbnb: " . ($request->direccion_airbnb ?? '') . " (Zona: " . $zona->nombre . ")";
                }
            }
        } 
        elseif ($request->tipo_ubicacion == 'aeropuerto') {
            if ($request->lugar_aeropuerto_id) {
                $aeropuerto = DB::table('zonas')->where('id', $request->lugar_aeropuerto_id)->first();
                if ($aeropuerto) {
                    $costoPickup = $aeropuerto->precio_pickup_usd;
                    $puntoEncuentro = "Aeropuerto: " . $aeropuerto->nombre . " | Vuelo: " . $request->num_vuelo . " " . $request->hora_llegada;
                }
            }
        }

        $totalUsd = $costoBase + $vehiculoPrecio + $costoExtras + $costoPickup;
        $prefijo = ($tipoServicio == 'tour') ? 'TOU-' : 'ACT-';
        $codigoCorto = $prefijo . strtoupper(Str::random(5));
        
        $reservaId = DB::table('reservas')->insertGetId([
            'uuid_ticket' => Str::uuid(), 
            'codigo_reserva_corto' => $codigoCorto, 
            'cliente_nombre' => $request->cliente_nombre, 
            'cliente_email' => $request->cliente_email, 
            'cliente_telefono' => $request->cliente_telefono, 
            'tipo_servicio' => $tipoServicio, 
            'status' => 'pendiente_validacion', 
            'total_usd' => $totalUsd, 
            'tipo_cambio_aplicado' => $tipoCambio, 
            'total_mxn_estimado' => $totalUsd * $tipoCambio, 
            'fecha_creacion' => now(),
        ]);

        DB::table('reservas_experiencia_detalles')->insert([
            'reserva_id' => $reservaId, 
            'actividad_id' => ($tipoServicio == 'actividad') ? $item->id : null, 
            'tour_id' => ($tipoServicio == 'tour') ? $item->id : null,
            'fecha_servicio' => $request->fecha, 
            'pax_adultos' => $request->adultos, 
            'pax_ninos' => $request->ninos, 
            'asistencia_confirmada' => 0, 
            'punto_encuentro' => $puntoEncuentro, 
            'notas_cliente' => 'Pickup Cost: $' . $costoPickup
        ]);

        foreach($extrasSeleccionados as $extraItem) {
            DB::table('reserva_extras')->insert([
                'reserva_id' => $reservaId, 
                'extra_id' => $extraItem['extra_id'], 
                'cantidad' => 1, 
                'precio_unitario_aplicado_usd' => $extraItem['precio_unitario'], 
                'total_fila_usd' => $extraItem['total_fila']
            ]);
        }

        // =========================================================
        // NOTIFICACIÓN AUTOMÁTICA POR TELEGRAM
        // =========================================================
        try {
            $mensaje = " *NUEVA RESERVA* \n\n";
            $mensaje .= " *Reserva:* " . $codigoCorto . "\n";
            $mensaje .= " *Cliente:* " . $request->cliente_nombre . "\n";
            $mensaje .= " *WhatsApp:* " . $request->cliente_telefono . "\n";
            $mensaje .= " *Servicio:* " . strtoupper($tipoServicio) . "\n";
            $mensaje .= " *Fecha:* " . $request->fecha . "\n";
            $mensaje .= " *Pax:* " . $request->adultos . " Adultos, " . ($request->ninos ?? 0) . " Niños\n";
            $mensaje .= " *Pickup:* " . ($puntoEncuentro ?: 'No especificado') . "\n";
            $mensaje .= " *TOTAL:* $" . number_format($totalUsd, 2) . " USD\n\n";
            $mensaje .= " *Acción:* Contactar al cliente para confirmar.";

            // Laravel enviará la petición HTTP en segundo plano a Telegram
            \Illuminate\Support\Facades\Http::post("https://api.telegram.org/bot" . env('TELEGRAM_BOT_TOKEN') . "/sendMessage", [
                'chat_id' => env('TELEGRAM_CHAT_ID'),
                'text' => $mensaje,
                'parse_mode' => 'Markdown'
            ]);
        } catch (\Exception $e) {
            // Si el internet falla, guardamos el error en el log pero la reserva se completa igual
            \Illuminate\Support\Facades\Log::error('Error Telegram: ' . $e->getMessage());
        }
        // =========================================================

        return redirect('/booking/success/' . $codigoCorto);
    }

    public function success($codigo)
    {
        $reserva = DB::table('reservas')->where('codigo_reserva_corto', $codigo)->first();
        if(!$reserva) abort(404);

        $detalle = null;
        $extras = [];

        if (in_array($reserva->tipo_servicio, ['actividad', 'tour'])) {
            $detalle = DB::table('reservas_experiencia_detalles')
                ->leftJoin('actividades', 'reservas_experiencia_detalles.actividad_id', '=', 'actividades.id')
                ->leftJoin('tours', 'reservas_experiencia_detalles.tour_id', '=', 'tours.id')
                ->where('reservas_experiencia_detalles.reserva_id', $reserva->id)
                ->select(
                    'reservas_experiencia_detalles.*', 
                    DB::raw('COALESCE(actividades.titulo_es, tours.titulo_es) as nombre_servicio'),
                    DB::raw('COALESCE(actividades.imagen_portada, tours.imagen_portada) as imagen_portada')
                )
                ->first();
        } 
        elseif ($reserva->tipo_servicio == 'traslado') {
             $detalle = DB::table('reservas_traslado_detalles')
                ->where('reserva_id', $reserva->id)
                ->first();
             $detalle->nombre_servicio = "Traslado Privado";
        }

        $extras = DB::table('reserva_extras')
            ->join('extras', 'reserva_extras.extra_id', '=', 'extras.id')
            ->where('reserva_id', $reserva->id)
            ->select('extras.nombre_es', 'reserva_extras.cantidad', 'reserva_extras.total_fila_usd')
            ->get();

        return view('booking.success', compact('reserva', 'detalle', 'extras'));
    }
}