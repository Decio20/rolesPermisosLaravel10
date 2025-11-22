<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar cache de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos
        Permission::create(['name' => 'gestionar usuarios']);
        Permission::create(['name' => 'ver panel admin']);
        Permission::create(['name' => 'ver panel usuario']);

        // Crear roles y asignar permisos
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(['gestionar usuarios', 'ver panel admin', 'ver panel usuario']);

        $intermedio = Role::create(['name' => 'usuario_intermedio']);
        $intermedio->givePermissionTo(['ver panel admin', 'ver panel usuario']);

        $normal = Role::create(['name' => 'usuario_normal']);
        $normal->givePermissionTo(['ver panel usuario']);
    }
}
