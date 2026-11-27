<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ingreso al Sistema de Venta de Medicamentos San Juan">
    <title>FARM SJB | Iniciar sesión</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>
    <main class="login-wrapper d-flex min-vh-100">
        <section class="login-brand d-none d-lg-flex flex-column justify-content-between text-white p-5 bg-dark">
            <div class="d-flex align-items-center gap-3">
                <div class="brand-icon rounded-circle bg-primary d-flex align-items-center justify-content-center">
                    <i class="bi bi-plus-lg fs-4 fw-bold"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4 lh-1">SJB</div>
                    <div class="text-white-50 small">Sistema de Venta de Medicamentos</div>
                </div>
            </div>

            <div class="login-brand-copy">
                <span class="badge bg-primary-subtle text-primary mb-3">Gestión farmacéutica</span>
                <h1 class="display-6 fw-bold mb-3">Bienvenido al sistema</h1>
                <p class="text-white-50 mb-0">Administra medicamentos, ventas y clientes desde un solo lugar.</p>
            </div>

            <p class="text-white-50 small mb-0">&copy; {{ date('Y') }} Farmacia San Juan Bautista</p>
        </section>

        <section class="flex-grow-1 d-flex align-items-center justify-content-center bg-light p-4">
            <div class="login-card w-100">
                <div class="text-center d-lg-none mb-4">
                    <div class="brand-icon rounded-circle bg-primary d-inline-flex align-items-center justify-content-center text-white mb-2">
                        <i class="bi bi-plus-lg fs-4 fw-bold"></i>
                    </div>
                    <div class="fw-bold fs-5">FARM SJB</div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-sm-5">
                        <div class="mb-4">
                            <h2 class="h4 fw-bold mb-1">Iniciar sesión</h2>
                            <p class="text-secondary small mb-0">Ingresa tus credenciales para continuar</p>
                        </div>

                        @if (session('ok'))
                            <div class="alert alert-success small py-2" role="alert">
                                {{ session('ok') }}
                            </div>
                        @endif

                        @error('email')
                            <div class="alert alert-danger small py-2" role="alert">
                                {{ $message }}
                            </div>
                        @enderror

                        <form method="POST" action="{{ route('login') }}" class="needs-validation">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold">Correo electrónico</label>
                                <div class="input-group login-input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-envelope text-secondary"></i>
                                    </span>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           id="email" name="email" value="{{ old('email') }}"
                                           placeholder="usuario@sanjuan.com" required autocomplete="username">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="loginPassword" class="form-label small fw-semibold">Contraseña</label>
                                <div class="input-group login-input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-lock text-secondary"></i>
                                    </span>
                                    <input type="password" class="form-control"
                                           id="loginPassword" name="password"
                                           placeholder="Ingresa tu contraseña" required autocomplete="current-password">
                                    <button type="button" class="btn btn-outline-secondary border-start-0" id="togglePassword"
                                            aria-label="Mostrar contraseña">
                                        <i class="bi bi-eye text-secondary"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1"
                                       {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small" for="remember">Recordarme</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2" id="loginSubmit">
                                <span class="spinner-border spinner-border-sm d-none me-1" aria-hidden="true"></span>
                                <span class="btn-label">Ingresar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        const passwordInput = document.getElementById('loginPassword');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword?.addEventListener('click', () => {
            const visible = passwordInput.type === 'text';
            passwordInput.type = visible ? 'password' : 'text';
            togglePassword.setAttribute('aria-label', visible ? 'Mostrar contraseña' : 'Ocultar contraseña');
            togglePassword.querySelector('i').className = `bi ${visible ? 'bi-eye' : 'bi-eye-slash'} text-secondary`;
        });

        const loginForm = document.querySelector('form[action="{{ route('login') }}"]');

        loginForm?.addEventListener('submit', () => {
            if (!loginForm.checkValidity()) {
                loginForm.classList.add('was-validated');
                return;
            }

            const submitButton = document.getElementById('loginSubmit');
            submitButton.disabled = true;
            submitButton.querySelector('.spinner-border').classList.remove('d-none');
            submitButton.querySelector('.btn-label').textContent = 'Ingresando...';
        });
    </script>
</body>
</html>
