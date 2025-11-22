<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermisosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear permisos
        $verPanelIntermedio = Permission::firstOrCreate(['name' => 'ver_panel_intermedio']);
        $verPrueba01        = Permission::firstOrCreate(['name' => 'ver_prueba01']);
        $verPrueba02        = Permission::firstOrCreate(['name' => 'ver_prueba02']);

        // Roles
        $admin       = Role::firstOrCreate(['name' => 'admin']);
        $intermedio  = Role::firstOrCreate(['name' => 'intermedio']);
        $user        = Role::firstOrCreate(['name' => 'user']);

        // 🔐 Admin puede todo (le damos todos los permisos existentes)
        $admin->syncPermissions(Permission::all());

        // ⚙️ Intermedio: por ahora puede ver panel intermedio y prueba01
        $intermedio->syncPermissions([
            $verPanelIntermedio,
            $verPrueba01,
        ]);

        // 👤 Usuario normal: solo prueba02
        $user->syncPermissions([
            $verPrueba02,
        ]);
    }
}
