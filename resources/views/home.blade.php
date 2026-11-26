@extends('layouts.app')

@section('content')
<section class="hero-home d-flex align-items-center position-relative">
    <div class="container position-relative z-index-2">
        <div class="row align-items-center">
            
            <div class="col-lg-7 text-white mb-5 mb-lg-0 text-center text-lg-start">
                <span class="badge bg-accent text-white mb-3 px-3 py-2 rounded-pill fw-bold text-uppercase ls-2">
                    <i class="fas fa-star me-1"></i> Servicio Premium
                </span>
                <h1 class="display-3 fw-bold mb-3 text-shadow">
                    Tu viaje comienza <br> 
                    con <span class="fw-bold" style="border-bottom: 4px solid var(--color-acento);">Taxi Caribe</span>
                </h1>
                <p class="lead mb-4 fs-4 text-shadow opacity-90">
                    Transporte privado seguro y tours exclusivos en la Riviera Maya. 
                    Sin filas, sin esperas, directo a tu hotel.
                </p>
                
                <div class="d-none d-lg-block">
                    <p class="small opacity-75"><i class="fas fa-check-circle text-accent me-2"></i> Atención 24/7 en Español e Inglés</p>
                    <p class="small opacity-75"><i class="fas fa-check-circle text-accent me-2"></i> Conductores Certificados</p>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden hero-form-card">
                    <div class="card-header bg-white border-0 pt-4 px-4 text-center">
                        <h4 class="fw-bold text-caribe mb-0">Cotiza tu Traslado</h4>
                        <p class="text-muted small">Respuesta inmediata</p>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ url('/transfers') }}" method="GET">
                            <div class="btn-group w-100 mb-3" role="group">
                                <input type="radio" class="btn-check" name="tripType" id="oneWay" value="sencillo" checked>
                                <label class="btn btn-outline-caribe btn-sm" for="oneWay">Sencillo</label>

                                <input type="radio" class="btn-check" name="tripType" id="roundTrip" value="redondo">
                                <label class="btn btn-outline-caribe btn-sm" for="roundTrip">Redondo</label>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Origen</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-plane-arrival text-muted"></i></span>
                                    <select class="form-select bg-light border-start-0 ps-0" name="origin">
                                        <option value="airport">Aeropuerto Cancún (CUN)</option>
                                        <option value="hotel">Hotel / Airbnb</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Destino</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-map-marker-alt text-muted"></i></span>
                                    <select class="form-select bg-light border-start-0 ps-0" name="destination">
                                        <option>Zona Hotelera Cancún</option>
                                        <option>Playa del Carmen</option>
                                        <option>Tulum</option>
                                        <option>Puerto Morelos</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-caribe btn-lg fw-bold shadow-sm hover-scale">
                                    Ver Precios <i class="fas fa-search ms-2"></i>
                                </button>
                            </div>
                            
                            <div class="text-center mt-3">
                                <small class="text-muted" style="font-size: 0.75rem;">
                                    <i class="fas fa-lock text-success"></i> Mejor precio garantizado online
                                </small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container services-overlap">
    <div class="row g-4">
        
        <div class="col-md-6">
            <a href="{{ url('/tours') }}" class="quick-access-card">
                <div>
                    <h4 class="fw-bold mb-1">Expediciones</h4>
                    <p class="text-muted mb-0 small">Chichén Itzá, Tulum y Ruinas. Historia pura.</p>
                </div>
                <div class="quick-icon">
                    <i class="fas fa-landmark"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6">
            <a href="{{ url('/activities') }}" class="quick-access-card">
                <div>
                    <h4 class="fw-bold mb-1">Actividades</h4>
                    <p class="text-muted mb-0 small">Cenotes, Snorkel y Parques. Diversión rápida.</p>
                </div>
                <div class="quick-icon">
                    <i class="fas fa-water text-accent"></i> 
                </div>
            </a>
        </div>

    </div>
</div>

<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold">¿Cómo funciona?</h2>
            <p class="text-muted">Tu traslado en 3 simples pasos</p>
        </div>
        
        <div class="row text-center g-4">
            <div class="col-md-4 position-relative">
                <div class="step-icon mb-3 text-caribe">
                    <i class="fas fa-mouse-pointer fa-3x"></i>
                </div>
                <h5 class="fw-bold">1. Reserva Online</h5>
                <p class="text-muted small px-4">Elige tu destino y fecha en nuestro formulario seguro. Recibe confirmación instantánea.</p>
                <div class="d-none d-md-block position-absolute top-50 end-0 translate-middle-y text-muted opacity-25">
                    <i class="fas fa-chevron-right fa-2x"></i>
                </div>
            </div>
            <div class="col-md-4 position-relative">
                <div class="step-icon mb-3 text-accent">
                    <i class="fas fa-user-check fa-3x"></i>
                </div>
                <h5 class="fw-bold">2. Te recibimos</h5>
                <p class="text-muted small px-4">Nuestro piloto te esperará en el punto de encuentro</p>
                <div class="d-none d-md-block position-absolute top-50 end-0 translate-middle-y text-muted opacity-25">
                    <i class="fas fa-chevron-right fa-2x"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-icon mb-3 text-success">
                    <i class="fas fa-umbrella-beach fa-3x"></i>
                </div>
                <h5 class="fw-bold">3. Disfruta</h5>
                <p class="text-muted small px-4">Viaja cómodo, seguro y directo a tu destino. ¡Tus vacaciones empiezan ya!</p>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="row align-items-center">
            
            <div class="col-lg-5 mb-4 mb-lg-0">
                <h2 class="fw-bold mb-3">Viaja con estilo y espacio</h2>
                <p class="text-muted mb-4">
                    Nuestras unidades son modernas, cuentan con aire acondicionado (vital en el Caribe), 
                    seguro de viajero y espacio suficiente para todo tu equipaje.
                </p>
                
                <ul class="list-unstyled mb-4">
                    <li class="mb-3 d-flex align-items-center">
                        <span class="bg-white p-2 rounded-circle shadow-sm me-3 text-caribe"><i class="fas fa-shuttle-van"></i></span>
                        <strong>Urvan</strong> (Hasta 8 Pax)
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <span class="bg-white p-2 rounded-circle shadow-sm me-3 text-caribe"><i class="fas fa-car"></i></span>
                        <strong>Autos Sedán</strong> (1-3 Pax)
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <span class="bg-white p-2 rounded-circle shadow-sm me-3 text-caribe"><i class="fas fa-baby"></i></span>
                        <strong>Asiento de bebé</strong> 
                    </li>
                </ul>
                
                <a href="{{ url('/transfers') }}" class="btn btn-outline-dark rounded-pill">Ver Precios de Flota</a>
            </div>

            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="fleet-hover-container">
                            <img src="{{ asset('assets/img/system/taxiadentro.jpeg') }}" class="fleet-img-main" alt="Van Principal">
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="fleet-hover-container">
                            <img src="{{ asset('assets/img/system/taxiadentrobien.jpeg') }}" class="fleet-img-small" alt="Van Interior">
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="fleet-hover-container">
                            <img src="{{ asset('assets/img/system/servicio.png') }}" class="fleet-img-small" alt="Servicio">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="py-5 bg-white text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <span class="badge bg-light text-caribe border mb-3">Servicio Oficial</span>
                <h2 class="fw-bold mb-3">Más que una App, somos Taxistas Locales</h2>
                <p class="text-muted lead">
                    A diferencia de las plataformas internacionales, <strong>Taxi Caribe Piloto</strong> es una red de unidades oficiales y reguladas. 
                    Conocemos las rutas mejor que nadie porque esta es nuestra casa. Sin tarifas dinámicas sorpresa, sin cancelaciones de último minuto.
                </p>
                <div class="d-flex justify-content-center gap-4 mt-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-id-card text-accent fa-2x me-3"></i>
                        <div class="text-start">
                            <h6 class="fw-bold mb-0">Choferes Identificados</h6>
                            <small class="text-muted">Registro oficial</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-shield-alt text-accent fa-2x me-3"></i>
                        <div class="text-start">
                            <h6 class="fw-bold mb-0">Seguro de Viajero</h6>
                            <small class="text-muted">Cobertura total</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 text-center">
    <div class="container">
        <p class="text-uppercase text-muted ls-2 small mb-4">Confían en nosotros</p>
    </div>
</section>
@endsection