@extends('layouts.app')

@section('content')
<div class="bg-light py-5 min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-caribe"><i class="fas fa-user-circle me-2"></i>Iniciar Sesión</h3>
                            <p class="text-muted small">Bienvenido de nuevo a Taxi Caribe</p>
                        </div>
                        
                        @if(session('error_login'))
                            <div class="alert alert-danger small rounded-3"><i class="fas fa-exclamation-triangle me-1"></i> {{ session('error_login') }}</div>
                        @endif

                        <form action="{{ url('/login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Correo Electrónico</label>
                                <input type="email" name="email" class="form-control py-2" placeholder="tu@correo.com" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">Contraseña</label>
                                <input type="password" name="password" class="form-control py-2" placeholder="••••••••" required>
                            </div>
                            <button type="submit" class="btn btn-caribe w-100 fw-bold rounded-pill py-2 shadow-sm hover-scale">
                                Entrar <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </form>

                        <div class="text-center mt-4 pt-3 border-top">
                            <p class="small text-muted mb-1">¿Aún no tienes cuenta?</p>
                            <a href="{{ url('/register') }}" class="fw-bold text-accent text-decoration-none hover-scale d-inline-block">
                                ¡Regístrate gratis aquí!
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection