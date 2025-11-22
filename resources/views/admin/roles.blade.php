@extends('adminlte::page')

@section('title', 'Roles y Permisos')

@section('content_header')
    <h1>Roles y Permisos</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @foreach($roles as $rol)
        <div class="card mb-3">
            <div class="card-header">
                <strong>Rol: {{ $rol->name }}</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.roles.update', $rol->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @foreach($permisos as $permiso)
                        <div class="form-check">
                            <input
                                type="checkbox"
                                class="form-check-input"
                                name="permissions[]"
                                value="{{ $permiso->name }}"
                                id="perm_{{ $rol->id }}_{{ $permiso->id }}"
                                {{ $rol->hasPermissionTo($permiso->name) ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="perm_{{ $rol->id }}_{{ $permiso->id }}">
                                {{ $permiso->name }}
                            </label>
                        </div>
                    @endforeach

                    <button type="submit" class="btn btn-primary mt-2">Guardar permisos</button>
                </form>
            </div>
        </div>
    @endforeach
@stop
