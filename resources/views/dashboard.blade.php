<p>Tu rol es: {{ Auth::user()->getRoleNames()->first() }}</p>

@if(Auth::user()->hasRole('admin'))
    <a href="{{ route('admin.dashboard') }}">Panel Admin</a>
@endif

@if(Auth::user()->hasRole('intermedio'))
    <a href="{{ route('intermedio.dashboard') }}">Panel Intermedio</a>
@endif

@if(Auth::user()->hasRole('user'))
    <a href="{{ route('user.dashboard') }}">Panel Usuario</a>
@endif
