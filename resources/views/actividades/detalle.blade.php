@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/activity-detail.css') }}">
@endpush

@section('content')
@php
    $fotoPortada = $actividad->imagen_portada ?: 'cenotecoba.jpg';
    $urlImagen = asset("assets/img/actividades/{$fotoPortada}");
@endphp

<section class="hero-activity-detail" style="background-image: url('{{ $urlImagen }}'); height: 400px; background-size: cover; background-position: center;">
</section>

<div class="container py-5">
    <div class="row g-5">
        
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold text-accent mb-2">{{ $actividad->titulo_es }}</h1>
            <div class="d-flex align-items-center mb-4">
                <div class="text-warning me-2 small">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <span class="text-muted small fw-bold">(5.0 Opiniones)</span>
            </div>

            <div class="d-flex flex-wrap gap-4 py-3 border-top border-bottom mb-4 text-muted small fw-bold bg-light rounded-3 px-3">
                <div class="d-flex align-items-center">
                    <i class="far fa-clock text-caribe me-2 fs-5"></i>
                    <span>Duración Flexible</span>
                </div>
                <div class="d-flex align-items-center">
                    <i class="far fa-calendar-alt text-caribe me-2 fs-5"></i>
                    <span>Todos los días</span>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-users text-caribe me-2 fs-5"></i>
                    <span>Familiar</span>
                </div>
            </div>

            <p class="text-muted lh-lg mb-5 lead fs-6">{{ $actividad->descripcion_larga_es }}</p>

            <div class="row g-4">
                <div class="col-12">
                    <h5 class="fw-bold text-accent mb-3 border-start border-4 border-success ps-3">Incluye</h5>
                    <ul class="list-unstyled activity-list ms-2">
                        @foreach(explode("\n", $actividad->que_incluye_es) as $item)
                            @if(trim($item))
                                <li class="d-flex align-items-start mb-2">
                                    <i class="fas fa-check-circle text-success mt-1 me-3 fs-6"></i>
                                    <span class="text-muted">{{ ltrim(trim($item), '•- ') }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>

                @if(!empty($actividad->que_no_incluye_es))
                <div class="col-12">
                    <h5 class="fw-bold text-accent mb-3 border-start border-4 border-danger ps-3">No incluye</h5>
                    <ul class="list-unstyled activity-list ms-2">
                        @foreach(explode("\n", $actividad->que_no_incluye_es) as $item)
                            @if(trim($item))
                                <li class="d-flex align-items-start mb-2">
                                    <i class="fas fa-times-circle text-danger mt-1 me-3 fs-6"></i>
                                    <span class="text-muted">{{ ltrim(trim($item), '•- ') }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="col-12">
                    <h5 class="fw-bold text-accent mb-3 border-start border-4 border-info ps-3">Recomendaciones</h5>
                    <ul class="list-unstyled activity-list ms-2">
                        @foreach(explode("\n", $actividad->que_llevar_es) as $item)
                            @if(trim($item))
                                <li class="d-flex align-items-start mb-2">
                                    <i class="fas fa-info-circle text-info mt-1 me-3 fs-6"></i>
                                    <span class="text-muted">{{ ltrim(trim($item), '•- ') }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 rounded-4 activity-booking-card bg-white shadow-lg sticky-top" style="top: 20px;">
                <div class="card-body p-4">
                    
                    <div class="text-center mb-4">
                        <h5 class="fw-bold text-orange mb-1 text-uppercase ls-1">¡No se lo pierda!</h5>
                        <span class="text-muted small">Reserve su lugar hoy mismo</span>
                    </div>

                    <form action="{{ url('/booking/configurar-actividad') }}" method="POST">
                        @csrf
                        <input type="hidden" name="actividad_id" value="{{ $actividad->id }}">
                        
                        <input type="hidden" name="tipo_servicio" value="actividad">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Fecha de visita</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-caribe"><i class="far fa-calendar-alt"></i></span>
                                <input type="date" name="fecha" class="form-control border-start-0 ps-0" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">Adultos</label>
                                <select class="form-select" id="adultos" name="adultos">
                                    @for($i=1; $i<=10; $i++) <option value="{{ $i }}">{{ $i }}</option> @endfor
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">Niños</label>
                                <select class="form-select" id="ninos" name="ninos">
                                    @for($i=0; $i<=10; $i++) <option value="{{ $i }}">{{ $i }}</option> @endfor
                                </select>
                            </div>
                        </div>

                        <div class="text-center mb-4 py-3 bg-light rounded-3 border-dashed">
                            <span class="d-block small text-muted mb-1 text-uppercase fw-bold">Total Estimado</span>
                            <span id="totalDisplay" class="display-6 fw-bold text-caribe mb-0" 
                                  data-precio-adulto="{{ number_format($actividad->precio_adulto_usd, 2, '.', '') }}" 
                                  data-precio-nino="{{ number_format($actividad->precio_nino_usd, 2, '.', '') }}">
                                $0.00 USD
                            </span>
                        </div>

                        <button type="submit" class="btn btn-caribe w-100 fw-bold py-3 shadow-sm text-uppercase ls-1">
                            Reservar Ahora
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