{{-- <h1>Bienvenido ADMIN: {{ Auth::user()->name }}</h1>
<a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    Cerrar sesión
</a>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form> --}}

@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Bienvenido: {{ Auth::user()->name }}</h1>
    <p>Tu rol es: {{ Auth::user()->getRoleNames()->first() }}</p>
@stop

@section('content')
    
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Cerrar sesión
        </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop