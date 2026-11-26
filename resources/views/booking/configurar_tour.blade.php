@extends('layouts.app')

@section('content')
<div class="bg-light py-5">
    <div class="container">
        
        <div class="alert alert-white shadow-sm border-start border-5 border-caribe rounded-3 mb-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <div class="bg-light rounded-circle p-3 me-3 text-caribe">
                    <i class="fas fa-check-circle fa-2x"></i>
                </div>
                <div>
                    <small class="text-muted text-uppercase fw-bold ls-1">Estás reservando para:</small>
                    <h5 class="mb-0 fw-bold text-dark">
                        {{ date('d/m/Y', strtotime($request->fecha)) }} 
                        <span class="mx-2">|</span> 
                        <i class="fas fa-user-friends me-1"></i> {{ $totalPersonas }} Pasajeros
                    </h5>
                </div>
            </div>
            <a href="{{ url('/tours/detalle/' . $item->id) }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-pencil-alt me-1"></i> Editar
            </a>
        </div>

        <form action="{{ url('/booking/procesar-actividad') }}" method="POST" id="formCheckout">
            @csrf
            <input type="hidden" name="actividad_id" value="{{ $item->id }}">
            <input type="hidden" name="tipo_servicio" value="tour"> <input type="hidden" name="fecha" value="{{ $request->fecha }}">
            <input type="hidden" name="adultos" value="{{ $request->adultos }}">
            <input type="hidden" name="ninos" value="{{ $request->ninos ?? 0 }}">
            
            <div id="data-config" 
                 data-colonias='@json($colonias)'
                 data-zonas='@json($zonasGenerales)'
                 data-hoteles='@json($hoteles)'
                 data-aeropuertos='@json($aeropuertos)'
                 data-costo-actividad="{{ ($request->adultos * $item->precio_adulto_usd) + ($request->ninos * $item->precio_nino_usd) }}"
                 data-adultos="{{ $request->adultos }}"
                 data-ninos="{{ $request->ninos ?? 0 }}">
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold text-accent"><i class="fas fa-car me-2 text-caribe"></i>Elige tu transporte</h5>
                        </div>
                        <div class="card-body p-4">
                            @if($vehiculos->isEmpty())
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i> 
                                    Lo sentimos, no tenemos un vehículo único disponible para {{ $totalPersonas }} personas. Por favor contáctanos para un grupo grande.
                                </div>
                            @else
                                <div class="row g-3">
                                    @foreach($vehiculos as $vehiculo)
                                    <div class="col-md-6">
                                        <input type="radio" class="btn-check vehiculo-radio" 
                                               name="vehiculo_id" 
                                               id="v_{{ $vehiculo->id }}" 
                                               value="{{ $vehiculo->id }}"
                                               data-precio="{{ $vehiculo->precio_extra_usd }}"
                                               data-nombre="{{ $vehiculo->nombre }}"
                                               {{ $loop->first ? 'checked' : '' }}>
                                        
                                        <label class="btn btn-outline-light text-dark border p-3 w-100 h-100 d-flex align-items-center text-start vehicle-card" for="v_{{ $vehiculo->id }}">
                                            <div class="me-3 bg-light rounded-circle p-2 text-caribe">
                                                <i class="fas {{ $vehiculo->capacidad_pax > 4 ? 'fa-shuttle-van' : 'fa-car' }} fa-lg"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <span class="d-block fw-bold">{{ $vehiculo->nombre }}</span>
                                                <small class="text-muted"><i class="fas fa-user me-1"></i> Hasta {{ $vehiculo->capacidad_pax }} pax</small>
                                            </div>
                                            <div class="text-end">
                                                @if($vehiculo->precio_extra_usd > 0)
                                                    <span class="badge bg-success">+${{ number_format($vehiculo->precio_extra_usd, 0) }}</span>
                                                @else
                                                    <span class="badge bg-light text-dark border">Incluido</span>
                                                @endif
                                            </div>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold text-accent"><i class="fas fa-map-marker-alt me-2 text-caribe"></i>¿Dónde pasamos por ti?</h5>
                        </div>
                        <div class="card-body p-4">
                            
                            <div class="btn-group w-100 mb-4" role="group">
                                <input type="radio" class="btn-check" name="tipo_ubicacion" id="optionHotel" value="hotel" checked>
                                <label class="btn btn-outline-light text-dark border py-3" for="optionHotel">
                                    <i class="fas fa-hotel d-block mb-1 fs-5"></i>Hotel
                                </label>

                                <input type="radio" class="btn-check" name="tipo_ubicacion" id="optionAirbnb" value="airbnb">
                                <label class="btn btn-outline-light text-dark border py-3" for="optionAirbnb">
                                    <i class="fas fa-home d-block mb-1 fs-5"></i>Airbnb
                                </label>

                                <input type="radio" class="btn-check" name="tipo_ubicacion" id="optionAeropuerto" value="aeropuerto">
                                <label class="btn btn-outline-light text-dark border py-3" for="optionAeropuerto">
                                    <i class="fas fa-plane-arrival d-block mb-1 fs-5"></i>Aeropuerto
                                </label>
                            </div>

                            <div id="hotelSection">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">NOMBRE DEL HOTEL</label>
                                    <select class="form-select" name="lugar_hotel_id">
                                        <option value="" selected disabled>Buscar hotel...</option>
                                        @foreach($hoteles as $hotel)
                                            <option value="{{ $hotel->id }}">{{ $hotel->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">REFERENCIAS / OBSERVACIONES</label>
                                    <textarea name="referencias_hotel" class="form-control" rows="2" placeholder="Ej: Estaré en el lobby principal, torre B..."></textarea>
                                </div>
                            </div>

                            <div id="airbnbSection" style="display: none;">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-muted">ZONA / CIUDAD</label>
                                        <select class="form-select" id="selectZonaGeneral" name="lugar_zona_id">
                                            <option value="" selected disabled>Selecciona Ciudad...</option>
                                            @foreach($zonasGenerales as $zona)
                                                <option value="{{ $zona->id }}">{{ $zona->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-muted">COLONIA / BARRIO</label>
                                        <select class="form-select" name="lugar_colonia_id" id="selectColonia" disabled>
                                            <option value="">Selecciona zona primero...</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold text-muted">CALLE Y NÚMERO</label>
                                        <input type="text" class="form-control" name="direccion_airbnb" placeholder="Ej: Calle 38 entre 5ta y 10ma...">
                                    </div>
                                </div>
                            </div>

                            <div id="aeropuertoSection" style="display: none;">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label small fw-bold text-muted">SELECCIONA AEROPUERTO</label>
                                        <select class="form-select" name="lugar_aeropuerto_id" id="selectAeropuerto">
                                            <option value="" selected disabled>Elige aeropuerto...</option>
                                            @foreach($aeropuertos as $aero) 
                                                <option value="{{ $aero->id }}">{{ $aero->nombre }}</option> 
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-muted">AEROLÍNEA Y VUELO</label>
                                        <input type="text" class="form-control" name="num_vuelo" placeholder="Ej: Volaris Y4 123">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-muted">HORA LLEGADA</label>
                                        <input type="time" class="form-control" name="hora_llegada">
                                    </div>
                                    <div class="col-12">
                                        <div class="alert alert-info small mb-0 p-2">
                                            <i class="fas fa-info-circle me-1"></i> Monitoreamos tu vuelo por si hay retrasos.
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    @if($extras->count() > 0)
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold text-accent"><i class="fas fa-plus-circle me-2 text-caribe"></i>Extras Opcionales</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                @foreach($extras as $extra)
                                <div class="col-md-6">
                                    <label class="d-flex align-items-center justify-content-between border rounded-3 p-3 h-100 cursor-pointer extra-card" for="extra_{{ $extra->id }}">
                                        <div class="d-flex align-items-center">
                                            <input type="checkbox" class="form-check-input me-3 extra-chk" 
                                                   id="extra_{{ $extra->id }}" 
                                                   name="extras[]" 
                                                   value="{{ $extra->id }}"
                                                   data-precio="{{ $extra->precio_usd }}"
                                                   data-tipo="{{ $extra->tipo_cobro }}">
                                            <div>
                                                <span class="fw-bold text-dark">{{ $extra->nombre_es }}</span>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span class="d-block fw-bold text-success">+${{ number_format($extra->precio_usd, 0) }}</span>
                                        </div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-accent mb-3">Tus Datos</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" name="cliente_nombre" class="form-control" placeholder="Nombre completo" required value="{{ session('cliente_nombre', '') }}">
                                </div>
                                <div class="col-md-6">
                                    <input type="tel" name="cliente_telefono" class="form-control" placeholder="WhatsApp" required value="{{ session('cliente_telefono', '') }}">
                                </div>
                                <div class="col-12">
                                    <input type="email" name="cliente_email" class="form-control" placeholder="Correo electrónico" required value="{{ session('cliente_email', '') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-lg rounded-4 sticky-top" style="top: 20px;">
                        <div class="card-header bg-caribe text-white text-center py-3">
                            <h5 class="mb-0 fw-bold">Total a Pagar</h5>
                        </div>
                        <div class="card-body p-4">
                            <h6 class="fw-bold">{{ $item->titulo_es }}</h6>
                            <small class="text-muted d-block mb-3">{{ date('d/m/Y', strtotime($request->fecha)) }} | {{ $totalPersonas }} Pax</small>
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tour Base</span>
                                <span class="fw-bold">${{ number_format(($request->adultos * $item->precio_adulto_usd) + ($request->ninos * $item->precio_nino_usd), 2) }}</span>
                            </div>
                            
                            <div id="summaryVehicle" class="d-flex justify-content-between mb-2 text-primary" style="display:none;"></div>
                            
                            <div id="summaryPickup" class="d-flex justify-content-between mb-2 text-info" style="display:none;">
                                <span><i class="fas fa-map-pin me-1"></i>Zona Pickup</span>
                                <span id="pickupPriceDisplay" class="fw-bold">$0.00</span>
                            </div>

                            <div id="summaryExtras"></div>

                            <hr>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="h5 mb-0 fw-bold">Total</span>
                                <span class="h3 mb-0 fw-bold text-caribe" id="totalFinalDisplay">$0.00</span>
                            </div>
                            
                            <button type="submit" class="btn btn-warning w-100 py-3 fw-bold text-uppercase shadow-sm">Confirmar Reserva</button>
                            
                            <div class="text-center mt-3">
                                <small class="text-muted" style="font-size: 0.7rem;">Pago seguro. Confirmación inmediata.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/activity-checkout.js') }}"></script>
    <style>
        .vehicle-card { transition: all 0.2s; }
        .vehiculo-radio:checked + label { border-color: var(--color-caribe, #00abbd) !important; background-color: #f0fdf4; }
        .extra-chk:checked + div .text-dark { color: var(--color-caribe, #00abbd) !important; }
        .extra-card { transition: border-color 0.2s; border-width: 2px !important; }
        .extra-chk:checked + div { font-weight: bold; }
        .btn-outline-caribe { color: var(--color-caribe, #00abbd); border-color: var(--color-caribe, #00abbd); }
        .btn-outline-caribe:hover, .btn-check:checked + .btn-outline-caribe { background-color: var(--color-caribe, #00abbd); color: white; border-color: var(--color-caribe, #00abbd); }
    </style>
@endpush