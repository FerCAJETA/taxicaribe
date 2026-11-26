@extends('layouts.app')

@section('content')
<div class="py-5" style="background: linear-gradient(135deg, #fdfbf7 0%, #ebedee 100%);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h6 class="text-caribe fw-bold text-uppercase ls-2">Destinos Exclusivos</h6>
            <h1 class="display-5 fw-bold text-accent">¿Dónde empieza tu aventura?</h1>
            <div class="mx-auto bg-caribe mt-3" style="height: 4px; width: 60px; border-radius: 2px;"></div>
        </div>

        <div class="row g-4">
            @foreach($ciudades as $ciudad)
            <div class="col-lg-4 col-md-6">
                <a href="{{ url('/actividades/ciudad/'.$ciudad->id) }}" class="text-decoration-none">
                    <div class="city-card-wrapper">
                        <img src="{{ asset('assets/img/destinos/' . ($ciudad->imagen_portada ?: 'cenotecoba.jpg')) }}" 
                             alt="{{ $ciudad->nombre }}" 
                             class="w-100 h-100 object-fit-cover">
                        
                        <div class="city-card-content">
                            <span class="badge bg-caribe mb-2 px-3">Explorar Destino</span>
                            <h2 class="fw-bold mb-1">{{ $ciudad->nombre }}</h2>
                            <p class="small opacity-90 mb-0">
                                <i class="fas fa-map-marker-alt me-1"></i> {{ $ciudad->estado }}, México
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection