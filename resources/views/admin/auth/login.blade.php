<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Taxi Caribe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; }
        .text-caribe { color: #009688; }
        .btn-caribe { background-color: #009688; color: white; border: none; }
        .btn-caribe:hover { background-color: #00796b; color: white; }
        .input-group-text { background-color: #fff; border-right: none; }
        .form-control { border-left: none; }
        .form-control:focus { box-shadow: none; border-color: #dee2e6; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="bg-dark p-3 text-center">
                        <i class="fas fa-palm-tree fa-2x text-caribe mb-2"></i>
                        <h4 class="fw-bold text-white mb-0">Taxi Caribe</h4>
                        <p class="text-secondary small mb-0">Backoffice System</p>
                    </div>

                    <div class="card-body p-4 p-md-5 bg-white">
                        
                        @if(session('error'))
                            <div class="alert alert-danger small text-center rounded-3 py-2 mb-4">
                                <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ url('/admin/login') }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Correo Electrónico</label>
                                <div class="input-group shadow-sm rounded-3">
                                    <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control py-2" placeholder="admin@taxicaribe.com" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">Contraseña</label>
                                <div class="input-group shadow-sm rounded-3">
                                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control py-2" placeholder="••••••••" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-caribe w-100 fw-bold rounded-pill py-2 mt-2 shadow hover-scale">
                                Iniciar Sesión <i class="fas fa-sign-in-alt ms-2"></i>
                            </button>
                        </form>

                    </div>
                </div>

                <div class="text-center mt-4 text-muted small">
                    &copy; {{ date('Y') }} Taxi Caribe. Acceso Restringido.
                </div>

            </div>
        </div>
    </div>

</body>
</html>