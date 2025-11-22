{{-- <h1>Bienvenido USUARIO: {{ Auth::user()->name }}</h1>
<a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    Cerrar sesión
</a>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form> --}}

@extends('admin')
