@extends('layouts.app')

@section('title', 'Editar cita')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Editar cita</h3>
        <p class="text-muted mb-0">Actualiza horario y estado de tu consulta.</p>
    </div>
    <a href="{{ route('doctor.citas') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('doctor.citas.update', $cita->idCita) }}" class="card border-0 shadow-sm">
    @csrf @method('PUT')
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="{{ old('fecha', optional($cita->fecha)->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Hora</label>
                <input type="time" name="hora" class="form-control" value="{{ old('hora', substr($cita->hora, 0, 5)) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Estado</label>
                <select name="estado" class="form-select" required>
                    @foreach(['Pendiente', 'Confirmada', 'Cancelada', 'Atendida'] as $estado)
                        <option value="{{ $estado }}" @selected(old('estado', $cita->estado) === $estado)>{{ $estado }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white border-0 p-4 pt-0">
        <button class="btn btn-primary"><i class="fas fa-save"></i> Guardar cambios</button>
    </div>
</form>
@endsection
