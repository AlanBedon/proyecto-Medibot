@extends('layouts.app')

@section('title', $cita->exists ? 'Editar cita' : 'Nueva cita')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">{{ $cita->exists ? 'Editar cita' : 'Nueva cita' }}</h3>
        <p class="text-muted mb-0">Administra paciente, doctor, horario, estado y nota clinica inicial.</p>
    </div>
    <a href="{{ route('admin.citas') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ $cita->exists ? route('admin.citas.update', $cita->idCita) : route('admin.citas.store') }}" class="card border-0 shadow-sm">
    @csrf
    @if($cita->exists) @method('PUT') @endif
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Paciente</label>
                <select name="idPaciente" class="form-select" required>
                    <option value="">Seleccionar paciente</option>
                    @foreach($pacientes as $paciente)
                        <option value="{{ $paciente->idPaciente }}" @selected(old('idPaciente', $cita->idPaciente) == $paciente->idPaciente)>{{ $paciente->nombre }} {{ $paciente->apellido }} - {{ $paciente->correo }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Doctor</label>
                <select name="idDoctor" class="form-select" required>
                    <option value="">Seleccionar doctor</option>
                    @foreach($doctores as $doctor)
                        <option value="{{ $doctor->idDoctor }}" @selected(old('idDoctor', $cita->idDoctor) == $doctor->idDoctor)>{{ $doctor->nombre }} - {{ $doctor->especialidad?->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="{{ old('fecha', optional($cita->fecha)->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Hora</label>
                <input type="time" name="hora" class="form-control" value="{{ old('hora', $cita->hora ? substr($cita->hora, 0, 5) : '') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Estado</label>
                <select name="estado" class="form-select" required>
                    @foreach(['Pendiente', 'Confirmada', 'Cancelada', 'Atendida'] as $estado)
                        <option value="{{ $estado }}" @selected(old('estado', $cita->estado ?: 'Pendiente') === $estado)>{{ $estado }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Sintomas / motivo</label>
                <textarea name="sintomas" class="form-control" rows="4">{{ old('sintomas', $cita->diagnostico?->sintomas) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Urgencia</label>
                <select name="nivelUrgencia" class="form-select">
                    @foreach(['NORMAL', 'MEDIO', 'GRAVE'] as $nivel)
                        <option value="{{ $nivel }}" @selected(old('nivelUrgencia', $cita->diagnostico?->nivelUrgencia ?: 'NORMAL') === $nivel)>{{ $nivel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Diagnostico del paciente</label>
                <textarea name="diagnosticoClinico" class="form-control" rows="3">{{ old('diagnosticoClinico', $cita->diagnostico?->diagnosticoClinico) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Tratamiento / indicaciones / observacion</label>
                <textarea name="resultado" class="form-control" rows="4">{{ old('resultado', $cita->diagnostico?->resultado) }}</textarea>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white border-0 p-4 pt-0">
        <button class="btn btn-primary"><i class="fas fa-save"></i> Guardar cita</button>
    </div>
</form>
@endsection
