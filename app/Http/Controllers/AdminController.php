<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminController extends Controller
{
    // Panel principal (solo dashboard)
    public function index()
    {
        return view('admin'); // Vista principal del admin
    }

    // Gestión de usuarios
    public function usuarios()
    {
        $usuarios = User::with('roles')->get();
        $roles = Role::all();

        return view('admin.usuarios', compact('usuarios', 'roles'));
    }

    // Actualizar el rol de un usuario
    public function updateRole(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        // Validar el rol
        $request->validate([
            'role' => 'required|exists:roles,name',
        ]);

        // Remover roles anteriores y asignar el nuevo
        $usuario->syncRoles([$request->role]);

        return redirect()->back()->with('success', 'Rol actualizado correctamente.');
    }

     public function roles()
    {
        $roles = Role::all();
        $permisos = Permission::all();

        return view('admin.roles', compact('roles', 'permisos'));
    }

    // 👉 Actualizar permisos de un rol
    public function updateRolePermissions(Request $request, $id)
    {
        $rol = Role::findOrFail($id);

        // permissions[] puede venir null si no se marcó nada
        $permisosSeleccionados = $request->input('permissions', []);

        // sincroniza permisos (borra los que no estén en el array y agrega los nuevos)
        $rol->syncPermissions($permisosSeleccionados);

        return redirect()->back()->with('success', 'Permisos del rol actualizados correctamente.');
    }
}
