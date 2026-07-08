@extends('layouts.app')

@section('title', $administrador->exists ? 'Editar administrador' : 'Nuevo administrador')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">{{ $administrador->exists ? 'Editar administrador' : 'Nuevo administrador' }}</h3>
        <p class="text-muted mb-0">Controla acceso administrativo con credenciales cifradas.</p>
    </div>
    <a href="{{ route('admin.administradores') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ $administrador->exists ? route('admin.administradores.update', $administrador->idPaciente) : route('admin.administradores.store') }}" class="card border-0 shadow-sm">
    @csrf
    @if($administrador->exists) @method('PUT') @endif
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nombre</label>
                <input name="nombre" class="form-control" value="{{ old('nombre', $administrador->nombre) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Apellido</label>
                <input name="apellido" class="form-control" value="{{ old('apellido', $administrador->apellido) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Correo</label>
                <input type="email" name="correo" class="form-control" value="{{ old('correo', $administrador->correo) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Telefono</label>
                <input name="telefono" class="form-control" value="{{ old('telefono', $administrador->telefono) }}">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Direccion</label>
                <input name="direccion" class="form-control" value="{{ old('direccion', $administrador->direccion) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Contrasena {{ $administrador->exists ? '(opcional)' : '' }}</label>
                <input type="password" name="contrasena" class="form-control" {{ $administrador->exists ? '' : 'required' }}>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Confirmar contrasena</label>
                <input type="password" name="contrasena_confirmation" class="form-control" {{ $administrador->exists ? '' : 'required' }}>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white border-0 p-4 pt-0">
        <button class="btn btn-primary"><i class="fas fa-save"></i> Guardar administrador</button>
    </div>
</form>
@endsection
