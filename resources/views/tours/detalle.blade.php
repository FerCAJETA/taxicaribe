@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/activity-detail.css') }}">
@endpush

@section('content')
@php
    $fotoPortada = $tour->imagen_portada ?: 'cenotecoba.jpg';
    $urlImagen = asset("assets/img/actividades/{$fotoPortada}");
@endphp

<section class="hero-activity-detail" style="background-image: url('{{ $urlImagen }}'); height: 400px; background-size: cover; background-position: center;">
    <div class="hero-overlay"></div>
</section>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold text-accent mb-4">{{ $tour->titulo_es }}</h1>

            <div class="d-flex flex-wrap gap-4 py-3 border-top border-bottom mb-4 text-muted small fw-bold bg-light rounded-3 px-3">
                <div class="d-flex align-items-center">
                    <i class="far fa-clock text-caribe me-2 fs-5"></i>
                    <span>{{ $tour->duracion_texto }}</span>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-map-marked-alt text-caribe me-2 fs-5"></i>
                    <span>Tour Guiado</span>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-shield-alt text-caribe me-2 fs-5"></i>
                    <span>Seguro Incluido</span>
                </div>
            </div>

            <p class="text-muted lh-lg mb-5 lead fs-6">{{ $tour->descripcion_larga_es ?: $tour->descripcion_corta_es }}</p>

            <div class="row g-4">
                <div class="col-md-6">
                    <h5 class="fw-bold text-accent border-start border-4 border-success ps-3">¿Qué incluye?</h5>
                    <ul class="list-unstyled mt-3 small text-muted">
                        @foreach(explode("\n", $tour->que_incluye_es) as $item)
                            @if(trim($item)) 
                                <li class="mb-2 d-flex align-items-start">
                                    <i class="fas fa-check text-success me-2 mt-1"></i>
                                    <span>{{ ltrim(trim($item), '•- ') }}</span>
                                </li> 
                            @endif
                        @endforeach
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold text-accent border-start border-4 border-info ps-3">Recomendaciones</h5>
                    <ul class="list-unstyled mt-3 small text-muted">
                        @foreach(explode("\n", $tour->que_llevar_es) as $item)
                            @if(trim($item)) 
                                <li class="mb-2 d-flex align-items-start">
                                    <i class="fas fa-info-circle text-info me-2 mt-1"></i>
                                    <span>{{ ltrim(trim($item), '•- ') }}</span>
                                </li> 
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-lg sticky-top" style="top: 20px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-center mb-4 text-accent">RESERVAR TOUR</h5>
                    
                    <form action="{{ url('/booking/configurar-tour') }}" method="POST">
                        @csrf
                        <input type="hidden" name="actividad_id" value="{{ $tour->id }}">
                        <input type="hidden" name="tipo_servicio" value="tour">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">FECHA DEL VIAJE</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-caribe"><i class="far fa-calendar-alt"></i></span>
                                <input type="date" name="fecha" class="form-control border-start-0 ps-0" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">ADULTOS</label>
                                <select class="form-select" name="adultos" id="adultos">
                                    @for($i=1; $i<=10; $i++) <option value="{{ $i }}">{{ $i }}</option> @endfor
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">NIÑOS</label>
                                <select class="form-select" name="ninos" id="ninos">
                                    @for($i=0; $i<=10; $i++) <option value="{{ $i }}">{{ $i }}</option> @endfor
                                </select>
                            </div>
                        </div>

                        <div class="text-center mb-4 py-3 bg-light rounded-3 border-dashed">
                            <span class="d-block small text-muted fw-bold text-uppercase mb-1">Total Estimado</span>
                            <span id="totalDisplay" class="display-6 fw-bold text-caribe" 
                                  data-precio-adulto="{{ number_format($tour->precio_adulto_usd, 2, '.', '') }}" 
                                  data-precio-nino="{{ number_format($tour->precio_nino_usd, 2, '.', '') }}">
                                $0.00
                            </span>
                            <small class="d-block text-muted mt-1" style="font-size: 0.6rem;">USD (Dólares)</small>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 fw-bold py-3 text-uppercase shadow-sm">
                            Continuar Reserva <i class="fas fa-chevron-right ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/activity-detail.js') }}"></script>
@endpush