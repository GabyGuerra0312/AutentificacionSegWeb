<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdmin = Role::firstOrCreate(['name' => 'Administrador']);
        $rolEditor = Role::firstOrCreate(['name' => 'Editor']);
        $rolUsuario = Role::firstOrCreate(['name' => 'Usuario']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'name' => 'Admin Demo',
                'password' => Hash::make('password'),
            ]
        );

        $editor = User::firstOrCreate(
            ['email' => 'editor@demo.com'],
            [
                'name' => 'Editor Demo',
                'password' => Hash::make('password'),
            ]
        );

        $usuario = User::firstOrCreate(
            ['email' => 'usuario@demo.com'],
            [
                'name' => 'Usuario Demo',
                'password' => Hash::make('password'),
            ]
        );

        $admin->syncRoles([$rolAdmin]);
        $editor->syncRoles([$rolEditor]);
        $usuario->syncRoles([$rolUsuario]);

        Task::firstOrCreate(
            ['titulo' => 'Preparar exposición'],
            ['descripcion' => 'Armar las diapositivas del proyecto.', 'estado' => 'pendiente']
        );

        Task::firstOrCreate(
            ['titulo' => 'Revisar base de datos'],
            ['descripcion' => 'Validar relaciones y migraciones.', 'estado' => 'en progreso']
        );

        Task::firstOrCreate(
            ['titulo' => 'Entregar informe final'],
            ['descripcion' => 'Subir el informe académico al aula virtual.', 'estado' => 'completada']
        );
    }
}
