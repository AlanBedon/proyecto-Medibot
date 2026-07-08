@extends('layouts.app')

@section('title', $doctor->exists ? 'Editar doctor' : 'Nuevo doctor')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">{{ $doctor->exists ? 'Editar doctor' : 'Nuevo doctor' }}</h3>
        <p class="text-muted mb-0">Estos medicos son los que aparecen en el chat y agenda.</p>
    </div>
    <a href="{{ route('admin.doctores') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ $doctor->exists ? route('admin.doctores.update', $doctor->idDoctor) : route('admin.doctores.store') }}" class="card border-0 shadow-sm">
    @csrf
    @if($doctor->exists) @method('PUT') @endif
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nombre completo</label>
                <input name="nombre" class="form-control" value="{{ old('nombre', $doctor->nombre) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Especialidad</label>
                <select name="idEspecialidad" class="form-select" required>
                    <option value="">Selecciona una especialidad</option>
                    @foreach($especialidades as $especialidad)
                        <option value="{{ $especialidad->idEspecialidad }}" @selected(old('idEspecialidad', $doctor->idEspecialidad) == $especialidad->idEspecialidad)>
                            {{ $especialidad->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Correo</label>
                <input type="email" name="correo" class="form-control" value="{{ old('correo', $doctor->correo) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Telefono</label>
                <input name="telefono" class="form-control" value="{{ old('telefono', $doctor->telefono) }}">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Horario visible</label>
                <input name="horario" class="form-control" value="{{ old('horario', $doctor->horario) }}" placeholder="Lunes a viernes, 09:00-17:00">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Salario mensual</label>
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" step="0.01" min="0" name="salario" class="form-control" value="{{ old('salario', $doctor->salario ?? 0) }}">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Horas que trabaja</label>
                <input name="horasTrabajo" class="form-control" value="{{ old('horasTrabajo', $doctor->horasTrabajo) }}" placeholder="40 horas/semana">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Cargo</label>
                <select name="cargo" class="form-select" required>
                    @foreach(['Medico residente', 'Medico tratante', 'Especialista senior', 'Jefe de especialidad', 'Director medico'] as $cargo)
                        <option value="{{ $cargo }}" @selected(old('cargo', $doctor->cargo ?? 'Medico tratante') === $cargo)>{{ $cargo }}</option>
                    @endforeach
                </select>
                <small class="text-muted">Cambia este campo para subirlo de cargo.</small>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white border-0 p-4 pt-0">
        <button class="btn btn-primary"><i class="fas fa-save"></i> Guardar doctor</button>
    </div>
</form>
@endsection
