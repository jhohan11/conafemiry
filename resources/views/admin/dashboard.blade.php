@extends('layouts.app')

@section('title', 'Panel administrativo')
@section('page-title', 'Panel administrativo')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="panel-card p-3 d-flex align-items-center gap-3">
                <div class="stat-icon rounded-2"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="text-muted small">Usuarios</div>
                    <div class="h4 fw-bold mb-0">{{ $totalUsuarios }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="panel-card p-3 d-flex align-items-center gap-3">
                <div class="stat-icon rounded-2" style="background:#2f7d5b"><i class="bi bi-shield-lock-fill"></i></div>
                <div>
                    <div class="text-muted small">Administradores</div>
                    <div class="h4 fw-bold mb-0">{{ $administradores }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="panel-card p-3 d-flex align-items-center gap-3">
                <div class="stat-icon rounded-2" style="background:#bc955c"><i class="bi bi-person-vcard"></i></div>
                <div>
                    <div class="text-muted small">Docentes</div>
                    <div class="h4 fw-bold mb-0">{{ $docentes }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="panel-card p-3 d-flex align-items-center gap-3">
                <div class="stat-icon rounded-2" style="background:#394867"><i class="bi bi-backpack2-fill"></i></div>
                <div>
                    <div class="text-muted small">Alumnos</div>
                    <div class="h4 fw-bold mb-0">{{ $alumnos }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="panel-card p-4">
                <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-1">Usuarios recientes</h2>
                        <p class="text-muted mb-0">Control de accesos al sistema.</p>
                    </div>
                    <a class="btn btn-conafe" href="{{ route('admin.users.create') }}">
                        <i class="bi bi-plus-lg"></i> Nuevo
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($usuariosRecientes as $user)
                                <tr>
                                    <td class="fw-semibold">{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td><span class="badge badge-role">{{ ucfirst($user->role) }}</span></td>
                                    <td>
                                        <span class="badge {{ $user->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                            {{ $user->is_active ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Sin usuarios registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="panel-card p-4">
                <h2 class="h5 fw-bold mb-3">Modulos escolares</h2>
                <div class="d-grid gap-2">
                    <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-2">
                        <i class="bi bi-backpack2-fill text-danger fs-4"></i>
                        <span class="fw-semibold">Alumnos</span>
                    </div>
                    <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-2">
                        <i class="bi bi-calendar-check text-success fs-4"></i>
                        <span class="fw-semibold">Asistencia</span>
                    </div>
                    <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-2">
                        <i class="bi bi-clipboard2-data text-warning fs-4"></i>
                        <span class="fw-semibold">Calificaciones</span>
                    </div>
                    <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-2">
                        <i class="bi bi-file-earmark-bar-graph text-primary fs-4"></i>
                        <span class="fw-semibold">Reportes</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
