@extends('layouts.app')

@section('content')
<div class="bg-light py-5">
    <div class="container">
        
        <div class="mb-4">
            <a href="{{ url('/transfers') }}" class="text-decoration-none text-muted">
                <i class="fas fa-arrow-left me-2"></i> Volver a Tarifas
            </a>
            <h2 class="fw-bold text-caribe mt-2">Completa tu Reserva</h2>
            <p class="text-muted">Estás a un paso de asegurar tu transporte hacia <strong>{{ $ruta->destino_nombre }}</strong>.</p>
        </div>

        <form action="{{ url('/booking/transfer/store') }}" method="POST" id="formReserva" 
              data-precio-sencillo="{{ $ruta->precio_base_usd }}" 
              data-precio-redondo="{{ $ruta->precio_redondo_usd }}">
            @csrf 
            <input type="hidden" name="ruta_id" value="{{ $ruta->ruta_id }}">

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 p-md-5">
                            
                            <h5 class="fw-bold mb-4 border-bottom pb-2">1. Elige tu Vehículo</h5>
                            <div class="row g-3 mb-5">
                                @foreach($vehiculos as $vehiculo)
                                <div class="col-md-12">
                                    <input type="radio" class="btn-check vehiculo-radio" name="vehiculo_id" id="vehiculo_{{ $vehiculo->id }}" value="{{ $vehiculo->id }}" 
                                        data-name="{{ $vehiculo->nombre }}" 
                                        data-pax="{{ $vehiculo->capacidad_pax }}" 
                                        data-extra="{{ $vehiculo->precio_extra_usd }}" 
                                        required {{ $loop->first ? 'checked' : '' }}>
                                    
                                    <label class="btn btn-outline-secondary w-100 text-start p-3 rounded-3 shadow-sm hover-scale transition-300" for="vehiculo_{{ $vehiculo->id }}">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="fw-bold mb-1 text-dark">
                                                    <i class="fas {{ $vehiculo->capacidad_pax > 4 ? 'fa-shuttle-van' : 'fa-car' }} text-caribe me-2"></i> 
                                                    {{ $vehiculo->nombre }}
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="fas fa-users"></i> Hasta {{ $vehiculo->capacidad_pax }} Pax | 
                                                    <i class="fas fa-suitcase"></i> {{ $vehiculo->capacidad_maletas }} Maletas
                                                </small>
                                            </div>
                                            @if($vehiculo->precio_extra_usd > 0)
                                                <span class="badge bg-success rounded-pill px-3 py-2">
                                                    + ${{ $vehiculo->precio_extra_usd }} USD
                                                </span>
                                            @else
                                                <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                                                    Incluido
                                                </span>
                                            @endif
                                        </div>
                                    </label>
                                </div>
                                @endforeach
                            </div>

                            <h5 class="fw-bold mb-4 border-bottom pb-2">2. Datos del Contacto</h5>
                            <div class="row g-3 mb-5">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Nombre Completo *</label>
                                    <input type="text" class="form-control" name="cliente_nombre" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Correo Electrónico *</label>
                                    <input type="email" class="form-control" name="cliente_email" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Teléfono / WhatsApp *</label>
                                    <input type="text" class="form-control" name="cliente_telefono" placeholder="+52 ..." required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Número de Pasajeros *</label>
                                    <input type="number" class="form-control" name="pasajeros" id="inputPasajeros" min="1" max="15" value="1" required>
                                </div>
                            </div>

                            <h5 class="fw-bold mb-4 border-bottom pb-2">3. Detalles de Llegada</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Fecha de Llegada *</label>
                                    <input type="date" class="form-control" name="fecha_servicio" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Hora Estimada de Aterrizaje *</label>
                                    <input type="time" class="form-control" name="hora_servicio" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold">Aerolínea y Número de Vuelo *</label>
                                    <input type="text" class="form-control" name="num_vuelo" placeholder="Ej: Volaris Y4 712" required>
                                </div>
                            </div>

                            <div class="d-grid mt-5">
                                <button type="submit" class="btn btn-caribe btn-lg fw-bold rounded-pill shadow-sm">
                                    Confirmar Reserva <i class="fas fa-check-circle ms-2"></i>
                                </button>
                            </div>
                            
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                            <h5 class="fw-bold text-dark mb-0">Resumen de Viaje</h5>
                        </div>
                        <div class="card-body p-4">
                            
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-light p-3 rounded-circle text-caribe me-3">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Destino</small>
                                    <strong class="text-dark">{{ $ruta->destino_nombre }}</strong>
                                </div>
                            </div>

                            <hr class="text-muted opacity-25">

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Servicio Privado</span>
                                <span class="fw-bold" id="resumen-vehiculo"><i class="fas fa-car"></i> Seleccionando...</span>
                            </div>
                            
                            <div class="bg-light p-3 rounded-3 border mt-4">
                                <p class="small text-muted mb-2 text-center">Selecciona tu tipo de viaje:</p>
                                
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tipo_viaje" id="radioSencillo" value="sencillo" checked>
                                        <label class="form-check-label fw-bold" for="radioSencillo">
                                            Viaje Sencillo
                                        </label>
                                    </div>
                                    <span class="fw-bold text-caribe" id="resumen-precio-sencillo">${{ $ruta->precio_base_usd }} USD</span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tipo_viaje" id="radioRedondo" value="redondo">
                                        <label class="form-check-label fw-bold" for="radioRedondo">
                                            Viaje Redondo
                                        </label>
                                    </div>
                                    <span class="fw-bold text-success" id="resumen-precio-redondo">${{ $ruta->precio_redondo_usd }} USD</span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </form> </div>
</div>

<script src="{{ asset('assets/js/booking.js') }}"></script>
@endsection