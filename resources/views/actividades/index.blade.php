@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/activity-filters.css') }}">
@endpush

@section('content')
<div class="bg-light py-5 min-vh-100">
    <div class="container">
        <div class="row g-4">
            
            <div class="col-lg-3">
                <form action="{{ url()->current() }}" method="GET" id="filterForm">
                    <div class="filter-box p-4 rounded-4 shadow-sm sticky-top" style="top: 100px;">
                        <h6 class="filter-title fw-bold mb-4 text-uppercase small">Filtrar por interés</h6>
                        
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
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold text-accent mb-1">{{ $ciudad->nombre }}</h2>
                        <p class="text-muted small">Descubre {{ $actividades->count() }} experiencias inolvidables</p>
                    </div>
                </div>

                @forelse($actividades as $act)
                <div class="activity-ticket-card mb-4 shadow-sm">
                    <div class="activity-img-box">
                        <img src="{{ asset('assets/img/actividades/' . ($act->imagen_portada ?: 'cenotecoba.jpg')) }}" alt="{{ $act->titulo_es }}">
                        <div class="position-absolute bottom-0 start-0 p-3 w-100">
                             <span class="feature-tag"><i class="fas fa-bolt text-warning me-1"></i> Reserva Instantánea</span>
                        </div>
                    </div>

                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h4 class="fw-bold text-accent mb-0">{{ $act->titulo_es }}</h4>
                            <div class="text-warning small">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        </div>
                        
                        <p class="text-muted small lh-base mb-4">
                            {{ \Illuminate\Support\Str::limit($act->descripcion_corta_es, 160) }}
                        </p>
                        
                        <div class="mt-auto d-flex align-items-center gap-3 text-muted small">
                            <span class="d-flex align-items-center"><i class="far fa-clock text-caribe me-2"></i>Duración flexible</span>
                            <span class="d-flex align-items-center"><i class="fas fa-user-shield text-caribe me-2"></i>Seguro incluido</span>
                        </div>
                    </div>

                    <div class="activity-price-box">
                        <span class="text-muted fw-bold mb-1" style="font-size: 0.6rem; letter-spacing: 1px;">PRECIO DESDE</span>
                        <div class="ticket-price fw-bold mb-0">
                            <span class="fs-6 align-top mt-1">$</span>{{ number_format($act->precio_adulto_usd, 0) }}
                        </div>
                        <span class="text-muted small mb-4">USD / Adulto</span>
                        
                        <a href="{{ url('/actividades/detalle/'.$act->id) }}" class="btn-ticket">
                            Ver Detalles <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-5 bg-white rounded-4 shadow-sm border mt-5">
                    <img src="{{ asset('assets/img/no-results.png') }}" alt="" style="width: 120px; opacity: 0.5;" class="mb-4">
                    <h4 class="text-accent fw-bold">Sin coincidencias</h4>
                    <p class="text-muted px-5">No encontramos actividades que coincidan con todos esos filtros. Intenta desmarcar algunos.</p>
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