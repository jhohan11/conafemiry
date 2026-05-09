<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi cuenta - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #f6f1e9;
            color: #2f2a2d;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .topbar {
            background: #8f1238;
        }

        .panel-card {
            background: #fff;
            border: 1px solid rgba(47,42,45,.08);
            border-radius: .5rem;
            box-shadow: 0 12px 30px rgba(47,42,45,.06);
        }

        .btn-conafe {
            --bs-btn-bg: #8f1238;
            --bs-btn-border-color: #8f1238;
            --bs-btn-hover-bg: #610b25;
            --bs-btn-hover-border-color: #610b25;
            --bs-btn-color: #fff;
            --bs-btn-hover-color: #fff;
            font-weight: 700;
        }
    </style>
</head>
<body>
<header class="topbar py-3">
    <div class="container d-flex justify-content-between align-items-center text-white">
        <div class="fw-bold">CONAFE MIRY</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-light" type="submit">
                <i class="bi bi-box-arrow-right"></i> Salir
            </button>
        </form>
    </div>
</header>

<main class="container py-5">
    <div class="panel-card p-4 p-md-5">
        <p class="text-uppercase text-muted fw-bold small mb-1">{{ ucfirst(auth()->user()->role) }}</p>
        <h1 class="h3 fw-bold mb-2">Hola, {{ auth()->user()->name }}</h1>
        <p class="text-muted mb-0">Tu cuenta ya puede entrar al sistema. Los modulos para docente y alumno se conectaran en la siguiente etapa.</p>
    </div>
</main>
</body>
</html>
