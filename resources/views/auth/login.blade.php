<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesion - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --conafe-guinda: #8f1238;
            --conafe-guinda-oscuro: #610b25;
            --conafe-dorado: #bc955c;
            --conafe-verde: #2f7d5b;
            --conafe-fondo: #f6f1e9;
        }

        body {
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(97,11,37,.94), rgba(143,18,56,.82)),
                radial-gradient(circle at 80% 15%, rgba(188,149,92,.4), transparent 28%),
                var(--conafe-fondo);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .login-shell {
            min-height: 100vh;
        }

        .login-card {
            border: 0;
            border-radius: .65rem;
            box-shadow: 0 28px 70px rgba(47,42,45,.28);
            overflow: hidden;
        }

        .login-side {
            background: #fff7ec;
            border-right: 1px solid rgba(143,18,56,.08);
        }

        .brand-badge {
            width: 62px;
            height: 62px;
            display: grid;
            place-items: center;
            color: #fff;
            background: var(--conafe-guinda);
        }

        .btn-conafe {
            --bs-btn-bg: var(--conafe-guinda);
            --bs-btn-border-color: var(--conafe-guinda);
            --bs-btn-hover-bg: var(--conafe-guinda-oscuro);
            --bs-btn-hover-border-color: var(--conafe-guinda-oscuro);
            --bs-btn-color: #fff;
            --bs-btn-hover-color: #fff;
            font-weight: 700;
        }

        .form-control:focus {
            border-color: var(--conafe-dorado);
            box-shadow: 0 0 0 .25rem rgba(188,149,92,.18);
        }
    </style>
</head>
<body>
<main class="container login-shell d-flex align-items-center py-4">
    <div class="row justify-content-center w-100">
        <div class="col-12 col-lg-10 col-xl-9">
            <div class="card login-card">
                <div class="row g-0">
                    <section class="col-md-5 login-side p-4 p-lg-5 d-flex flex-column justify-content-between">
                        <div>
                            <div class="brand-badge rounded-3 mb-4">
                                <i class="bi bi-mortarboard-fill fs-2"></i>
                            </div>
                            <h1 class="h2 fw-bold mb-3">CONAFE MIRY</h1>
                            <p class="text-muted mb-0">Sistema escolar para registrar usuarios, docentes, alumnos, grupos, asistencia y calificaciones desde un panel sencillo.</p>
                        </div>
                        <div class="mt-5">
                            <span class="badge rounded-pill text-bg-light border">Gestion escolar digital</span>
                        </div>
                    </section>

                    <section class="col-md-7 bg-white p-4 p-lg-5">
                        <div class="mb-4">
                            <p class="text-uppercase text-muted small fw-bold mb-1">Acceso seguro</p>
                            <h2 class="h3 fw-bold mb-0">Iniciar sesion</h2>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.store') }}" class="d-grid gap-3">
                            @csrf
                            <div>
                                <label class="form-label fw-semibold" for="email">Correo electronico</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input class="form-control form-control-lg" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                                </div>
                            </div>

                            <div>
                                <label class="form-label fw-semibold" for="password">Contrasena</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input class="form-control form-control-lg" id="password" name="password" type="password" required>
                                </div>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" id="remember" name="remember" type="checkbox">
                                <label class="form-check-label" for="remember">Mantener sesion iniciada</label>
                            </div>

                            <button class="btn btn-conafe btn-lg" type="submit">
                                Entrar al panel
                            </button>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
