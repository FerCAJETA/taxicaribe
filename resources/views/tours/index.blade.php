@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/activity-filters.css') }}">
@endpush

@section('content')
<div class="bg-light py-5 min-vh-100">
    <div class="container">
        <div class="row g-4">
            
            <div class="col-lg-3">
                <form action="{{ url('/tours') }}" method="GET" id="filterForm">
                    <div class="filter-box p-4 rounded-4 shadow-sm bg-white sticky-top" style="top: 100px;">
                        <h6 class="filter-title fw-bold mb-4 text-uppercase small">Filtrar Tours</h6>
                        
                        <div class="d-flex flex-column gap-2">
                            @foreach($etiquetas as $tag)
                            <div class="position-relative">
                                <input type="checkbox" 
                                       class="btn-check filter-checkbox" 
                                       name="tags[]" 
                                       value="{{ $tag->id }}" 
                                       id="tag{{ $tag->id }}"
                                       {{ is_array(request('tags')) && in_array($tag->id, request('tags')) ? 'checked' : '' }}>
                                
                                <label class="btn btn-outline-filter w-100 text-start d-flex align-items-center justify-content-between rounded-3 p-3" for="tag{{ $tag->id }}">
                                    <span>{{ $tag->nombre_es }}</span>
                                    <i class="fas {{ is_array(request('tags')) && in_array($tag->id, request('tags')) ? 'fa-check-circle' : 'fa-plus-circle' }} opacity-50"></i>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-9" id="activitiesList">
                <div class="mb-4">
                    <h2 class="fw-bold text-accent mb-1">Tours y Excursiones</h2>
                    <p class="text-muted small">Explora las mejores aventuras en Quintana Roo y Yucatán</p>
                </div>

                @forelse($tours as $tour)
                <div class="activity-ticket-card mb-4 shadow-sm border-0">
                    <div class="activity-img-box">
                        <img src="{{ asset('assets/img/actividades/' . ($tour->imagen_portada ?: 'cenotecoba.jpg')) }}" alt="{{ $tour->titulo_es }}">
                        <div class="position-absolute bottom-0 start-0 p-3 w-100">
                             <span class="feature-tag"><i class="fas fa-history text-caribe me-1"></i> {{ $tour->duracion_texto }}</span>
                        </div>
                    </div>

                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h4 class="fw-bold text-accent mb-0">{{ $tour->titulo_es }}</h4>
                            <div class="text-warning small">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        </div>
                        
                        <p class="text-muted small lh-base mb-4">
                            {{ \Illuminate\Support\Str::limit($tour->descripcion_corta_es, 160) }}
                        </p>
                        
                        <div class="mt-auto d-flex align-items-center gap-3 text-muted small">
                            <span class="d-flex align-items-center"><i class="fas fa-bus-alt text-caribe me-2"></i>Traslado incluido</span>
                            <span class="d-flex align-items-center"><i class="fas fa-utensils text-caribe me-2"></i>Comida incluida</span>
                        </div>
                    </div>

                    <div class="activity-price-box">
                        <span class="text-muted fw-bold mb-1" style="font-size: 0.6rem; letter-spacing: 1px;">DESDE</span>
                        <div class="ticket-price fw-bold mb-0">
                            <span class="fs-6 align-top mt-1">$</span>{{ number_format($tour->precio_adulto_usd, 0) }}
                        </div>
                        <span class="text-muted small mb-4">USD / Adulto</span>
                        
                        <a href="{{ url('/tours/detalle/'.$tour->id) }}" class="btn-ticket">
                            Ver Tour <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-5 bg-white rounded-4 shadow-sm border mt-5">
                    <i class="fas fa-map-marked-alt fa-4x text-muted mb-3 opacity-25"></i>
                    <h4 class="text-accent fw-bold">Sin resultados</h4>
                    <p class="text-muted">No encontramos tours con esa combinación de filtros.</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/activity-filters.js') }}"></script>
@endpush