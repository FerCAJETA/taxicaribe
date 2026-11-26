@extends('layouts.app')

@section('content')
<div class="bg-light py-5 min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-caribe"><i class="fas fa-user-plus me-2"></i>Crear Cuenta</h3>
                            <p class="text-muted small">Únete para gestionar tus reservas y tours</p>
                        </div>
                        
                        @if(session('error_registro'))
                            <div class="alert alert-warning small rounded-3">{{ session('error_registro') }}</div>
                        @endif

                        <form action="{{ url('/register') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Nombre Completo *</label>
                                <input type="text" name="nombre" class="form-control py-2" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Correo Electrónico *</label>
                                <input type="email" name="email" class="form-control py-2" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Teléfono / WhatsApp</label>
                                <input type="text" name="telefono" class="form-control py-2" placeholder="+52 ...">
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">Crear Contraseña *</label>
                                <input type="password" name="password" class="form-control py-2" required minlength="6">
                            </div>
                            <button type="submit" class="btn btn-dark w-100 fw-bold rounded-pill py-2 shadow-sm hover-scale">
                                Crear mi cuenta
                            </button>
                        </form>

                        <div class="text-center mt-4 pt-3 border-top">
                            <p class="small text-muted mb-1">¿Ya tienes una cuenta?</p>
                            <a href="{{ url('/login') }}" class="fw-bold text-caribe text-decoration-none hover-scale d-inline-block">
                                Inicia sesión aquí
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection