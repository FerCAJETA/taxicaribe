@extends('layouts.app')

@section('content')
<div class="bg-light min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    
                    <div class="card-header bg-success text-white text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-check-circle fa-4x"></i>
                        </div>
                        <h4 class="fw-bold text-uppercase ls-1 mb-1">¡Reserva Recibida!</h4>
                        <p class="mb-0 opacity-75 small">Código: <strong>{{ $reserva->codigo_reserva_corto }}</strong></p>
                    </div>

                    <div class="card-body p-4 p-md-5 bg-white relative">
                        <div class="position-absolute top-50 start-50 translate-middle opacity-10" style="z-index: 0;">
                            <i class="fas fa-palm-tree fa-10x text-secondary"></i>
                        </div>

                        <div class="position-relative" style="z-index: 1;">
                            
                            <div class="text-center mb-4">
                                <h5 class="text-muted text-uppercase small fw-bold">Servicio Reservado</h5>
                                <h3 class="text-caribe fw-bold">{{ $detalle->nombre_servicio ?? 'Servicio Turístico' }}</h3>
                                @if(isset($detalle->fecha_servicio))
                                    <span class="badge bg-light text-dark border px-3 py-2 mt-2">
                                        <i class="far fa-calendar-alt me-2"></i> {{ date('d F, Y', strtotime($detalle->fecha_servicio)) }}
                                    </span>
                                @endif
                            </div>

                            <hr class="border-dashed my-4">

                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Titular</small>
                                    <span class="fw-bold text-dark">{{ $reserva->cliente_nombre }}</span>
                                </div>
                                <div class="col-6 text-end">
                                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Pasajeros</small>
                                    <span class="fw-bold text-dark">
                                        @if(isset($detalle->pax_adultos))
                                            {{ $detalle->pax_adultos + $detalle->pax_ninos }} Pax
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                            </div>

                            @if(isset($detalle->punto_encuentro))
                            <div class="alert alert-light border-start border-4 border-caribe shadow-sm mb-4">
                                <div class="d-flex">
                                    <i class="fas fa-map-marker-alt text-caribe mt-1 me-3"></i>
                                    <div>
                                        <small class="text-muted fw-bold text-uppercase">Punto de Encuentro</small>
                                        <p class="mb-0 fw-bold small text-dark lh-sm">{{ $detalle->punto_encuentro }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if(count($extras) > 0)
                            <div class="mb-4">
                                <small class="text-muted fw-bold text-uppercase mb-2 d-block" style="font-size: 0.7rem;">Extras Incluidos</small>
                                <ul class="list-group list-group-flush small">
                                    @foreach($extras as $extra)
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-bottom-dashed">
                                        <span><i class="fas fa-plus text-success me-2"></i> {{ $extra->nombre_es }}</span>
                                        <span class="fw-bold text-muted">${{ number_format($extra->total_fila_usd, 2) }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <hr class="border-2 border-dark my-4">

                            <div class="d-flex justify-content-between align-items-end mb-2">
                                <span class="h5 fw-bold text-muted mb-0">Total a Pagar</span>
                                <span class="h2 fw-bold text-caribe mb-0">${{ number_format($reserva->total_usd, 2) }} USD</span>
                            </div>
                            <div class="text-end mb-4">
                                <small class="text-muted">aprox. ${{ number_format($reserva->total_mxn_estimado, 2) }} MXN</small>
                            </div>

                            <div class="alert alert-warning d-flex align-items-center mb-4">
                                <i class="fas fa-clock fa-2x me-3"></i>
                                <div>
                                    <strong>Reserva Pendiente de Pago</strong>
                                    <p class="mb-0 small lh-sm">Tu lugar está apartado. Por favor realiza el pago en efectivo al abordar o contacta para transferencia.</p>
                                </div>
                            </div>

                            @php
                                $mensaje = "Hola Taxi Caribe! 🌴 Acabo de reservar: {$reserva->codigo_reserva_corto}. \nServicio: " . ($detalle->nombre_servicio ?? 'Tour') . ". \nTotal: $" . $reserva->total_usd . " USD. \n¿Me confirman?";
                                $whatsappUrl = "https://wa.me/529981234567?text=" . urlencode($mensaje);
                            @endphp

                            <a href="{{ $whatsappUrl }}" target="_blank" class="btn btn-success w-100 py-3 fw-bold shadow-sm mb-2">
                                <i class="fab fa-whatsapp fa-lg me-2"></i> Confirmar por WhatsApp
                            </a>
                            
                            <a href="{{ url('/') }}" class="btn btn-link text-muted w-100 text-decoration-none small">
                                Volver al Inicio
                            </a>

                        </div>
                    </div>
                    
                    <div class="card-footer bg-light text-center py-3 border-0">
                        <small class="text-muted" style="font-size: 0.65rem;">
                            Comprobante generado el {{ date('d/m/Y H:i') }}. <br> Guarda este código para cualquier aclaración.
                        </small>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .border-dashed { border-style: dashed !important; }
    .border-bottom-dashed { border-bottom: 1px dashed #dee2e6; }
</style>
@endsection