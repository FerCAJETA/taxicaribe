<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Taxi Caribe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #212529; color: white; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 10px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background-color: #343a40; color: white; border-left: 4px solid #009688; }
        .text-caribe { color: #009688; }
        .bg-caribe { background-color: #009688; color: white; }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 sidebar">
            <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-4 min-vh-100">
                <a href="#" class="d-flex align-items-center pb-3 mb-md-4 me-md-auto text-white text-decoration-none border-bottom w-100">
                    <i class="fas fa-palm-tree fa-2x text-caribe me-2"></i>
                    <span class="fs-5 fw-bold d-none d-sm-inline">Taxi Caribe</span>
                </a>
                
                <div class="small text-uppercase text-muted fw-bold mb-2 d-none d-sm-block">Menú Principal</div>
                <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start w-100" id="menu">
                    <li class="w-100">
                        <a href="#" class="active"><i class="fas fa-home me-2"></i> <span class="d-none d-sm-inline">Dashboard</span></a>
                    </li>
                    <li class="w-100 mt-2">
                        <a href="#"><i class="fas fa-car me-2"></i> <span class="d-none d-sm-inline">Traslados</span></a>
                    </li>
                    <li class="w-100 mt-2">
                        <a href="#"><i class="fas fa-map-marked-alt me-2"></i> <span class="d-none d-sm-inline">Tours</span></a>
                    </li>
                </ul>
                
                <hr class="w-100 border-secondary">
                <div class="dropdown pb-4 w-100">
                    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle px-3" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle fa-2x me-2"></i>
                        <span class="d-none d-sm-inline mx-1">{{ session('admin_nombre') }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser">
                        <li><a class="dropdown-item text-danger fw-bold" href="{{ url('/admin/logout') }}">Cerrar Sesión</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col py-4 px-4 px-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Visión General</h2>
                <span class="badge bg-caribe px-3 py-2"><i class="fas fa-calendar-alt me-1"></i> {{ date('d M, Y') }}</span>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 border-start border-4 border-primary h-100">
                        <div class="card-body">
                            <p class="text-muted small fw-bold text-uppercase mb-1">Total Reservas</p>
                            <h3 class="fw-bold mb-0">{{ count($reservas) }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                    <h5 class="fw-bold mb-0"><i class="fas fa-clipboard-list text-caribe me-2"></i>Últimas Reservas</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Folio</th>
                                    <th>Cliente</th>
                                    <th>Tipo</th>
                                    <th>Total (USD)</th>
                                    <th>Estado</th>
                                    <th>Fecha Solicitud</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reservas as $reserva)
                                <tr>
                                    <td><span class="badge bg-light text-dark border">{{ $reserva->codigo_reserva_corto }}</span></td>
                                    <td>
                                        <div class="fw-bold">{{ $reserva->cliente_nombre }}</div>
                                        <div class="small text-muted">{{ $reserva->cliente_telefono }}</div>
                                    </td>
                                    <td>
                                        @if($reserva->tipo_servicio == 'traslado')
                                            <span class="badge bg-info text-dark"><i class="fas fa-car me-1"></i> Traslado</span>
                                        @else
                                            <span class="badge bg-warning text-dark"><i class="fas fa-map me-1"></i> Tour/Act.</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold text-success">${{ $reserva->total_usd }}</td>
                                    <td>
                                        @if($reserva->status == 'pendiente_validacion')
                                            <span class="badge bg-warning text-dark">Pendiente</span>
                                        @elseif($reserva->status == 'confirmada')
                                            <span class="badge bg-primary">Confirmada</span>
                                        @endif
                                    </td>
                                    <td class="small">{{ \Carbon\Carbon::parse($reserva->fecha_creacion)->diffForHumans() }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-dark rounded-pill">Ver Detalle</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No hay reservas registradas aún.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>