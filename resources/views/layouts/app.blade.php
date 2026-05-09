<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --conafe-guinda: #8f1238;
            --conafe-guinda-oscuro: #610b25;
            --conafe-dorado: #bc955c;
            --conafe-verde: #2f7d5b;
            --conafe-tinta: #2f2a2d;
            --conafe-fondo: #f6f1e9;
        }

        body {
            background: var(--conafe-fondo);
            color: var(--conafe-tinta);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .sidebar {
            background: linear-gradient(180deg, var(--conafe-guinda), var(--conafe-guinda-oscuro));
            min-height: 100vh;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border: 2px solid rgba(255,255,255,.55);
            background: rgba(255,255,255,.12);
        }

        .nav-pill {
            color: rgba(255,255,255,.82);
            border-radius: .45rem;
            padding: .72rem .85rem;
            text-decoration: none;
            display: flex;
            gap: .7rem;
            align-items: center;
            font-weight: 600;
        }

        .nav-pill:hover,
        .nav-pill.active {
            color: #fff;
            background: rgba(255,255,255,.16);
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

        .btn-outline-conafe {
            --bs-btn-color: var(--conafe-guinda);
            --bs-btn-border-color: var(--conafe-guinda);
            --bs-btn-hover-bg: var(--conafe-guinda);
            --bs-btn-hover-border-color: var(--conafe-guinda);
            --bs-btn-hover-color: #fff;
            font-weight: 700;
        }

        .panel-card {
            background: #fff;
            border: 1px solid rgba(47,42,45,.08);
            border-radius: .5rem;
            box-shadow: 0 12px 30px rgba(47,42,45,.06);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            color: #fff;
            background: var(--conafe-guinda);
        }

        .table thead th {
            background: #f0e6d8;
            color: var(--conafe-tinta);
            border-bottom: 0;
        }

        .badge-role {
            background: rgba(143,18,56,.1);
            color: var(--conafe-guinda);
            border: 1px solid rgba(143,18,56,.16);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                min-height: auto;
            }
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-3 col-xl-2 sidebar p-3 p-lg-4">
            <div class="d-flex align-items-center gap-3 text-white mb-4">
                <div class="brand-mark rounded-2">
                    <i class="bi bi-mortarboard-fill fs-4"></i>
                </div>
                <div>
                    <div class="fw-bold">CONAFE MIRY</div>
                    <small class="text-white-50">Gestion escolar</small>
                </div>
            </div>

            <nav class="d-grid gap-1">
                <a class="nav-pill {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i> Panel
                </a>
                <a class="nav-pill {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people-fill"></i> Usuarios
                </a>
                <span class="nav-pill opacity-75">
                    <i class="bi bi-person-vcard"></i> Docentes
                </span>
                <span class="nav-pill opacity-75">
                    <i class="bi bi-backpack2-fill"></i> Alumnos
                </span>
                <span class="nav-pill opacity-75">
                    <i class="bi bi-journal-bookmark-fill"></i> Grupos y materias
                </span>
            </nav>
        </aside>

        <main class="col-lg-9 col-xl-10 p-3 p-md-4">
            <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <p class="text-uppercase text-muted fw-bold small mb-1">Panel administrativo</p>
                    <h1 class="h3 fw-bold mb-0">@yield('page-title', 'Bienvenido')</h1>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end">
                        <div class="fw-bold">{{ auth()->user()->name }}</div>
                        <small class="text-muted">{{ ucfirst(auth()->user()->role) }}</small>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-conafe" type="submit">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </header>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
