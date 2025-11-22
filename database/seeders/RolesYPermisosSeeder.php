<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesYPermisosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        // Crear permisos
        Permission::firstOrCreate(['name' => 'ver_panel_admin']);
        Permission::firstOrCreate(['name' => 'ver_panel_admin_usuarios']);
        Permission::firstOrCreate(['name' => 'ver_roles_permisos']);

        Permission::firstOrCreate(['name' => 'ver_panel_intermedio']);
        Permission::firstOrCreate(['name' => 'ver_prueba01']);

        Permission::firstOrCreate(['name' => 'ver_panel_usuario']);
        Permission::firstOrCreate(['name' => 'ver_prueba02']);

        // Crear roles (si no existen)
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $intermedio = Role::firstOrCreate(['name' => 'intermedio']);
        $user = Role::firstOrCreate(['name' => 'user']);

        // 👑 ADMIN: todos los permisos
        $admin->syncPermissions([
            'ver_panel_admin',
            'ver_panel_admin_usuarios',
            'ver_roles_permisos',
            'ver_panel_intermedio',
            'ver_prueba01',
            'ver_panel_usuario',
            'ver_prueba02',
        ]);

        // 🟡 INTERMEDIO: tú decides qué darle
        $intermedio->syncPermissions([
            'ver_panel_intermedio',
            'ver_prueba01',
            // si quieres que también vea lo de user → descomentar:
            // 'ver_panel_usuario',
            // 'ver_prueba02',
        ]);

        // 🔵 USER: sólo su panel y prueba02
        $user->syncPermissions([
            'ver_panel_usuario',
            'ver_prueba02',
        ]);
    }
}
