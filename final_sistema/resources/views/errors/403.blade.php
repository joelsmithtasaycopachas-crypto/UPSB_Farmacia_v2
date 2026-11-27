<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FARM SJB | Acceso denegado</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="bg-light">
    <main class="min-vh-100 d-flex align-items-center justify-content-center p-4">
        <section class="card border-0 shadow-sm text-center" style="max-width: 480px;">
            <div class="card-body p-5">
                <div class="rounded-circle bg-danger-subtle d-inline-flex align-items-center justify-content-center mb-4"
                     style="width:72px;height:72px">
                    <i class="bi bi-shield-lock text-danger fs-2"></i>
                </div>
                <h1 class="h3 fw-bold mb-2">Acceso denegado</h1>
                <p class="text-secondary mb-4">No tienes permisos para acceder a esta sección del sistema.</p>
                <a href="{{ route('dashboard.index') }}" class="btn btn-primary text-white">
                    <i class="bi bi-house-door me-1"></i>Volver al inicio
                </a>
            </div>
        </section>
    </main>
</body>
</html>
