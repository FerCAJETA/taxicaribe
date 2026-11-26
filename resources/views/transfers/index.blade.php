@extends('layouts.app')

@section('content')
<div class="bg-dark py-5 text-white text-center hero-transfers d-flex align-items-center justify-content-center">
    <div class="container py-4">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Traslados Privados</h1>
        <p class="lead animate__animated animate__fadeInUp">Sin filas, sin esperas. Del aeropuerto directo a tu hotel.</p>
    </div>
</div>

<div class="container py-5">
    
    <div class="text-center mb-5">
        <h2 class="fw-bold text-caribe">Nuestras Tarifas Oficiales</h2>
        <p class="text-muted">Selecciona tu destino o punto de partida</p>
    </div>

    @if($grouped_zones->isNotEmpty())
        
        @foreach($grouped_zones as $categoryName => $locations)
            
            <div class="d-flex align-items-center mb-4 mt-5">
                <h3 class="fw-bold text-caribe me-3 border-bottom border-3 border-warning pb-1">
                    {{ $categoryName ?: 'Otras Zonas' }}
                </h3>
                <div class="flex-grow-1 border-bottom"></div>
            </div>

            <div class="row g-4">
                @foreach($locations as $zone)
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100 border-0 shadow-sm hover-shadow transition-300 text-center">
                        
                        <div class="card-header bg-white border-0 pt-3">
                            <span class="badge bg-light text-muted border mb-2">
                                <i class="far fa-clock"></i> {{ $zone->time ?? 'N/A' }}
                            </span>
                            <h6 class="fw-bold text-dark mb-0" style="min-height: 40px; display: flex; align-items: center; justify-content: center;">
                                {{ $zone->name }}
                            </h6>
                        </div>

                        <div class="card-body">
                            <h4 class="text-caribe fw-bold mb-0">${{ $zone->price_one_way }}</h4>
                            <small class="text-muted d-block mb-2">Sencillo</small>
                            
                            <div class="border-top pt-2 mt-2">
                                <h5 class="text-success fw-bold mb-0">${{ $zone->price_round }}</h5>
                                <small class="text-muted">Redondo</small>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-0 pb-3">
                            <a href="{{ url('/booking/transfer/' . $zone->id) }}" class="btn btn-sm btn-outline-caribe w-100 rounded-pill">
                                Reservar
                            </a>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>

        @endforeach
    @else
        <p class="text-center text-muted">No hay zonas o tarifas cargadas por el momento.</p>
    @endif
    
    <div class="row mt-5 align-items-center bg-light rounded-4 p-4 mx-1 border border-light">
        <div class="col-md-2 text-center text-caribe display-4">
            <i class="fas fa-shuttle-van"></i>
        </div>
        <div class="col-md-10">
            <h5 class="fw-bold text-dark">¿Viajas con mucho equipaje?</h5>
            <p class="mb-0 text-muted">Todas nuestras vans son modelo reciente, con A/C y espacio suficiente para equipaje de 8 personas. Si traes equipo especial (golf, surf), avísanos al reservar.</p>
        </div>
    </div>

</div>
@endsection