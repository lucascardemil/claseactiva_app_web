<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;


class ActualizarPermisosUsuario extends Seeder
{
    public function run(): void
    {
        // Buscar usuario administrador existente
        $admin = User::where('email', 'admin@example.com')->first();

        if (!$admin) {
            $this->command->error('El usuario administrador con correo admin@example.com no existe.');
            return;
        }

        // Crear rol con guard "web" si no existe
        $role = Role::firstOrCreate(['name' => 'Administrador', 'guard_name' => 'web']);

        // Crear o actualizar permisos con guard "web"
        $permissions = ['roles', 'permisos', 'usuarios', 'perfil', 'contenido-curricular'];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Asignar permisos al rol
        $role->syncPermissions($permissions);

        // Asignar rol al usuario si no lo tiene
        if (!$admin->hasRole($role)) {
            $admin->assignRole($role);
        }

        $this->command->info('Permisos actualizados y asignados al usuario administrador.');
    }
}
