<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@conafe.test'],
            [
                'name' => 'Administrador CONAFE',
                'password' => 'password',
                'role' => 'administrador',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'docente@conafe.test'],
            [
                'name' => 'Docente de prueba',
                'password' => 'password',
                'role' => 'docente',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'alumno@conafe.test'],
            [
                'name' => 'Alumno de consulta',
                'password' => 'password',
                'role' => 'alumno',
                'is_active' => true,
            ]
        );
    }
}
