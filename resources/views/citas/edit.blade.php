@extends('layouts.app')

@section('title', 'Editar cita')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Editar cita</h3>
        <p class="text-muted mb-0">Cambia doctor, fecha u hora. El sistema valida que no exista doble reserva.</p>
    </div>
    <a href="{{ route('mis-citas') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('citas.update', $cita->idCita) }}" class="module-card p-4">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Doctor</label>
            <select name="doctor_id" class="form-select" required>
                @foreach($doctores as $doctor)
                    <option value="{{ $doctor->idDoctor }}" @selected(old('doctor_id', $cita->idDoctor) == $doctor->idDoctor)>
                        {{ $doctor->nombre }} - {{ $doctor->especialidad?->nombre ?? 'General' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Fecha</label>
            <input type="date" name="fecha" class="form-control" value="{{ old('fecha', optional($cita->fecha)->format('Y-m-d')) }}" min="{{ now()->toDateString() }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Hora</label>
            <select name="hora" class="form-select" required>
                @foreach(['09:00','10:00','11:00','12:00','14:00','15:00','16:00','17:00'] as $hora)
                    <option value="{{ $hora }}" @selected(old('hora', substr($cita->hora, 0, 5)) === $hora)>{{ $hora }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="mt-4">
        <button class="btn btn-primary"><i class="fas fa-save"></i> Actualizar cita</button>
    </div>
</form>
@endsection
