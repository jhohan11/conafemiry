<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalUsuarios' => User::count(),
            'administradores' => User::where('role', 'administrador')->count(),
            'docentes' => User::where('role', 'docente')->count(),
            'alumnos' => User::where('role', 'alumno')->count(),
            'usuariosRecientes' => User::latest()->take(5)->get(),
        ]);
    }
}
