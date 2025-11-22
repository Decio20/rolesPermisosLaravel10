<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // ✅ Primero dejamos que Spatie maneje permisos,
        //    pero evitando recursión
        Gate::before(function ($user, $ability) {

            // Estos son gates "manuales" que tú defines abajo.
            $gatesLocales = ['admin', 'intermedio', 'user'];

            // Si el ability es uno de esos, no hacemos nada aquí.
            if (in_array($ability, $gatesLocales)) {
                return null; // sigue al Gate::define correspondiente
            }

            // Si existe un permiso en la tabla permissions con ese nombre,
            // usamos el sistema de Spatie:
            if (Permission::where('name', $ability)->exists()) {
                return $user->hasPermissionTo($ability);
            }

            // Si no hay permiso con ese nombre, dejamos que otros gates
            // (o políticas) manejen la autorización.
            return null;
        });

        // 🔹 Gates por rol (para usar 'can' => 'admin', 'can' => 'intermedio', etc.)
        Gate::define('admin', function ($user) {
            return $user->hasRole('admin');
        });

        Gate::define('intermedio', function ($user) {
            return $user->hasAnyRole(['intermedio', 'admin']);
        });

        Gate::define('user', function ($user) {
            return $user->hasRole('user');
        });
    }
}

