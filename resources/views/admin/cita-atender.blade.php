@extends('layouts.app')

@section('title', 'Atender cita')

@push('styles')
<style>
    .patient-profile-card {
        overflow: hidden;
    }
    .patient-cover {
        min-height: 88px;
        background:
            linear-gradient(90deg, rgba(7,59,76,.88), rgba(14,116,144,.62)),
            url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=900&q=80') center/cover;
    }
    .patient-photo {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 14px 28px -18px rgba(15, 23, 42, .75);
        background: #D8F3DC;
        margin-top: -46px;
    }
    .patient-photo-fallback {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        border: 4px solid #fff;
        background: linear-gradient(145deg, #2D6A4F, #0E7490);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        font-weight: 850;
        box-shadow: 0 14px 28px -18px rgba(15, 23, 42, .75);
        margin-top: -46px;
    }
    .patient-detail-row {
        display: flex;
        gap: .75rem;
        padding: .72rem 0;
        border-bottom: 1px solid #E7EEF3;
    }
    .patient-detail-row:last-child {
        border-bottom: 0;
    }
    .patient-detail-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #EEF6F4;
        color: #2D6A4F;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
    }
    .patient-detail-label {
        font-size: .74rem;
        color: #64748B;
        text-transform: uppercase;
        font-weight: 850;
        letter-spacing: .04em;
    }
    .patient-detail-value {
        font-weight: 750;
        color: #182536;
        word-break: break-word;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Atender cita</h3>
        <p class="text-muted mb-0">Registra el diagnostico y marca la cita como atendida.</p>
    </div>
    <a href="{{ route('admin.citas') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="row g-3">
    <div class="col-lg-4">
        <div class="module-card patient-profile-card">
            <div class="patient-cover"></div>
            <div class="p-4 pt-0">
                <div class="text-center mb-3">
                    @if($cita->paciente?->foto_perfil)
                        <img src="{{ asset('storage/' . $cita->paciente->foto_perfil) }}" alt="Foto de {{ $cita->paciente?->nombre }}" class="patient-photo">
                    @else
                        <div class="patient-photo-fallback mx-auto">{{ substr($cita->paciente?->nombre ?? 'P', 0, 1) }}{{ substr($cita->paciente?->apellido ?? 'A', 0, 1) }}</div>
                    @endif
                    <h5 class="fw-bold mt-3 mb-1">{{ $cita->paciente?->nombre }} {{ $cita->paciente?->apellido }}</h5>
                    <span class="badge text-bg-success">Paciente #{{ $cita->paciente?->idPaciente }}</span>
                </div>

                <div class="patient-detail-row">
                    <span class="patient-detail-icon"><i class="fas fa-envelope"></i></span>
                    <div><div class="patient-detail-label">Correo</div><div class="patient-detail-value">{{ $cita->paciente?->correo ?? 'No registrado' }}</div></div>
                </div>
                <div class="patient-detail-row">
                    <span class="patient-detail-icon"><i class="fas fa-cake-candles"></i></span>
                    <div><div class="patient-detail-label">Edad</div><div class="patient-detail-value">{{ $cita->paciente?->edad !== null ? $cita->paciente->edad . ' anios' : 'No registrada' }}</div></div>
                </div>
                <div class="patient-detail-row">
                    <span class="patient-detail-icon"><i class="fas fa-phone"></i></span>
                    <div><div class="patient-detail-label">Telefono</div><div class="patient-detail-value">{{ $cita->paciente?->telefono ?? 'No registrado' }}</div></div>
                </div>
                <div class="patient-detail-row">
                    <span class="patient-detail-icon"><i class="fas fa-location-dot"></i></span>
                    <div><div class="patient-detail-label">Direccion</div><div class="patient-detail-value">{{ $cita->paciente?->direccion ?? 'No registrada' }}</div></div>
                </div>
                <div class="patient-detail-row">
                    <span class="patient-detail-icon"><i class="fas fa-user-doctor"></i></span>
                    <div><div class="patient-detail-label">Doctor</div><div class="patient-detail-value">{{ $cita->doctor?->nombre ?? 'No asignado' }}</div></div>
                </div>
                <div class="patient-detail-row">
                    <span class="patient-detail-icon"><i class="fas fa-stethoscope"></i></span>
                    <div><div class="patient-detail-label">Especialidad</div><div class="patient-detail-value">{{ $cita->doctor?->especialidad?->nombre ?? 'General' }}</div></div>
                </div>
                <div class="patient-detail-row">
                    <span class="patient-detail-icon"><i class="fas fa-calendar-day"></i></span>
                    <div><div class="patient-detail-label">Cita</div><div class="patient-detail-value">{{ optional($cita->fecha)->format('Y-m-d') }} a las {{ substr($cita->hora, 0, 5) }}</div></div>
                </div>
                <div class="patient-detail-row">
                    <span class="patient-detail-icon"><i class="fas fa-circle-check"></i></span>
                    <div><div class="patient-detail-label">Estado</div><div class="patient-detail-value">{{ $cita->estado }}</div></div>
                </div>
            </div>
        </div>
        @if($cita->diagnostico?->imagen_path)
            <div class="module-card p-4 mt-3">
                <h6 class="fw-bold mb-3"><i class="fas fa-image text-info"></i> Imagen enviada por paciente</h6>
                <img src="{{ asset('storage/' . $cita->diagnostico->imagen_path) }}" alt="Imagen del escaner IA" class="img-fluid rounded border">
                <a href="{{ asset('storage/' . $cita->diagnostico->imagen_path) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100 mt-3">Ver imagen completa</a>
            </div>
        @endif
    </div>
    <div class="col-lg-8">
        <form method="POST" action="{{ route('admin.citas.atender.store', $cita->idCita) }}" class="card border-0 shadow-sm">
            @csrf
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sintomas observados</label>
                    <textarea name="sintomas" class="form-control" rows="4" required>{{ old('sintomas', $cita->diagnostico?->sintomas) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Diagnostico del paciente</label>
                    <textarea name="diagnosticoClinico" class="form-control" rows="4" required>{{ old('diagnosticoClinico', $cita->diagnostico?->diagnosticoClinico) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tratamiento / indicaciones / observaciones</label>
                    <textarea name="resultado" class="form-control" rows="5" required>{{ old('resultado', $cita->diagnostico?->resultado) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nivel de urgencia</label>
                    <select name="nivelUrgencia" class="form-select" required>
                        @foreach(['NORMAL', 'MEDIO', 'GRAVE'] as $nivel)
                            <option value="{{ $nivel }}" @selected(old('nivelUrgencia', $cita->diagnostico?->nivelUrgencia ?: 'NORMAL') === $nivel)>{{ $nivel }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-primary"><i class="fas fa-user-check"></i> Guardar diagnostico y marcar atendida</button>
            </div>
        </form>
    </div>
</div>
@endsection
