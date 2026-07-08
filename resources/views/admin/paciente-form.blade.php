@extends('layouts.app')

@section('title', $paciente->exists ? 'Editar paciente' : 'Nuevo paciente')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">{{ $paciente->exists ? 'Editar paciente' : 'Nuevo paciente' }}</h3>
        <p class="text-muted mb-0">La contrasena se guarda cifrada. Nunca se muestra el valor actual.</p>
    </div>
    <a href="{{ route('admin.pacientes') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ $paciente->exists ? route('admin.pacientes.update', $paciente->idPaciente) : route('admin.pacientes.store') }}" class="card border-0 shadow-sm">
    @csrf
    @if($paciente->exists) @method('PUT') @endif
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nombre</label>
                <input name="nombre" class="form-control" value="{{ old('nombre', $paciente->nombre) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Apellido</label>
                <input name="apellido" class="form-control" value="{{ old('apellido', $paciente->apellido) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Edad</label>
                <input type="number" name="edad" class="form-control" value="{{ old('edad', $paciente->edad) }}" min="0" max="120">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Correo</label>
                <input type="email" name="correo" class="form-control" value="{{ old('correo', $paciente->correo) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Telefono</label>
                <input name="telefono" class="form-control" value="{{ old('telefono', $paciente->telefono) }}">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Direccion</label>
                <input name="direccion" class="form-control" value="{{ old('direccion', $paciente->direccion) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Contrasena {{ $paciente->exists ? '(opcional)' : '' }}</label>
                <input type="password" name="contrasena" class="form-control" {{ $paciente->exists ? '' : 'required' }}>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Confirmar contrasena</label>
                <input type="password" name="contrasena_confirmation" class="form-control" {{ $paciente->exists ? '' : 'required' }}>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white border-0 p-4 pt-0">
        <button class="btn btn-primary"><i class="fas fa-save"></i> Guardar paciente</button>
    </div>
</form>
@endsection
