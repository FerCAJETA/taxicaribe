<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Taxi Caribe') }}</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: var(--color-caribe);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ url('/') }}">
        <i class="fas fa-palm-tree me-2"></i> {{ config('app.name', 'Taxi Caribe') }}
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a class="nav-link text-white" href="{{ url('/') }}">Inicio</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="{{ url('/transfers') }}">Traslados</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="{{ url('/actividades') }}">Actividades</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="{{ url('/tours') }}">Tours</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">Nosotros</a></li>
        
        @if(session()->has('cliente_id'))
            <li class="nav-item dropdown ms-lg-3">
                <a class="nav-link dropdown-toggle text-white fw-bold" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle me-1"></i> Hola, {{ explode(' ', session('cliente_nombre'))[0] }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3">
                    <li><a class="dropdown-item fw-bold text-caribe" href="{{ url('/mi-cuenta') }}"><i class="fas fa-ticket-alt me-2"></i>Mis Reservas</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="{{ url('/logout') }}"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a></li>
                </ul>
            </li>
        @else
            <li class="nav-item ms-lg-3">
                <a class="nav-link text-white fw-bold" href="{{ url('/login') }}">
                    <i class="fas fa-user me-1"></i> Entrar
                </a>
            </li>
        @endif
        <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
            <a href="{{ url('/transfers') }}" class="btn btn-light text-success fw-bold rounded-pill px-4" style="color: var(--color-caribe) !important;">
                ¡Reserva Ya!
            </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<main style="min-height: 70vh;">
    @yield('content')
</main>

<footer class="bg-dark text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="text-caribe fw-bold">Taxi Caribe</h5>
                <p class="small text-secondary">Tu conexión segura con el paraíso. Transporte y tours con alma local.</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Enlaces</h5>
                <ul class="list-unstyled small">
                    <li><a href="{{ url('/transfers') }}" class="text-secondary text-decoration-none">Traslados</a></li>
                    <li><a href="{{ url('/activities') }}" class="text-secondary text-decoration-none">Actividades</a></li>
                    <li><a href="{{ url('/tours') }}" class="text-secondary text-decoration-none">Tours</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold">Contacto</h5>
                <p class="small text-secondary mb-1"><i class="fab fa-whatsapp"></i> +52</p>
                <p class="small text-secondary"><i class="fas fa-envelope"></i> reservas@taxicaribe.com</p>
            </div>
        </div>
        <div class="text-center small text-secondary mt-4 border-top border-secondary pt-3">
            &copy; {{ date('Y') }} Taxi Caribe. Todos los derechos reservados.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

@stack('scripts')

</body>
</html>