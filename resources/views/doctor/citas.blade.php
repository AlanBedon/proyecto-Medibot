@extends('layouts.app')

@section('title', 'Mis citas')

@push('styles')
<style>
    .urgency-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .85rem;
        margin-bottom: 1rem;
    }
    .urgency-card {
        border: 1px solid #DDE7EE;
        border-radius: 8px;
        background: #fff;
        padding: 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: var(--card-shadow);
    }
    .urgency-card strong { font-size: 1.65rem; line-height: 1; }
    .urgency-dot { width: 12px; height: 12px; border-radius: 999px; display: inline-block; margin-right: .45rem; }
    .urgency-normal { color: #15803d; }
    .urgency-medio { color: #b45309; }
    .urgency-grave { color: #b91c1c; }
    .urgency-dot.normal { background: #22c55e; }
    .urgency-dot.medio { background: #f59e0b; }
    .urgency-dot.grave { background: #ef4444; }
    .urgency-form {
        display: grid;
        grid-template-columns: minmax(108px, 1fr) 34px;
        gap: .35rem;
        min-width: 150px;
    }
    .urgency-form .form-select {
        border-radius: 8px;
        font-weight: 800;
        font-size: .82rem;
        padding: .38rem 2rem .38rem .6rem;
    }
    @media (max-width: 992px) {
        .urgency-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Mis citas</h3>
        <p class="text-muted mb-0">Atiende, edita y certifica tus consultas.</p>
    </div>
    <a href="{{ route('doctor.pacientes') }}" class="btn btn-outline-primary"><i class="fas fa-file-medical"></i> Historial medico</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="urgency-grid">
    @foreach([
        'NORMAL' => ['class' => 'normal', 'icon' => 'fa-circle-check', 'label' => 'Normal'],
        'MEDIO' => ['class' => 'medio', 'icon' => 'fa-triangle-exclamation', 'label' => 'Medio'],
        'GRAVE' => ['class' => 'grave', 'icon' => 'fa-kit-medical', 'label' => 'Grave'],
    ] as $nivel => $meta)
        <div class="urgency-card urgency-{{ $meta['class'] }}">
            <div>
                <div class="fw-bold"><span class="urgency-dot {{ $meta['class'] }}"></span>{{ $meta['label'] }}</div>
                <small class="text-muted">Diagnosticos {{ strtolower($meta['label']) }}</small>
            </div>
            <strong><i class="fas {{ $meta['icon'] }} me-2"></i>{{ $urgenciaStats[$nivel] ?? 0 }}</strong>
        </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Paciente</th><th>Fecha</th><th>Estado</th><th>Imagen</th><th>Urgencia</th><th>Diagnostico</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
                @forelse($citas as $cita)
                    <tr>
                        <td>{{ $cita->paciente?->nombre }} {{ $cita->paciente?->apellido }}</td>
                        <td>{{ optional($cita->fecha)->format('Y-m-d') }} {{ substr($cita->hora, 0, 5) }}</td>
                        <td><span class="badge bg-{{ $cita->estado === 'Atendida' ? 'info' : ($cita->estado === 'Cancelada' ? 'danger' : 'primary') }}">{{ $cita->estado }}</span></td>
                        <td>
                            @if($cita->diagnostico?->imagen_path)
                                <a href="{{ asset('storage/' . $cita->diagnostico->imagen_path) }}" target="_blank" class="btn btn-sm btn-outline-info"><i class="fas fa-image"></i></a>
                            @else
                                <span class="text-muted">No</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('doctor.citas.urgencia', $cita->idCita) }}" method="POST" class="urgency-form">
                                @csrf
                                @method('PATCH')
                                <select name="nivelUrgencia" class="form-select" aria-label="Nivel de urgencia">
                                    @foreach(['NORMAL', 'MEDIO', 'GRAVE'] as $nivel)
                                        <option value="{{ $nivel }}" @selected(($cita->diagnostico?->nivelUrgencia ?? 'NORMAL') === $nivel)>{{ $nivel }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-primary btn-icon" title="Actualizar urgencia"><i class="fas fa-save"></i></button>
                            </form>
                        </td>
                        <td>{{ $cita->diagnostico ? Str::limit($cita->diagnostico->diagnosticoClinico ?: $cita->diagnostico->resultado, 55) : 'Pendiente' }}</td>
                        <td class="text-end">
                            <a href="{{ route('doctor.citas.atender', $cita->idCita) }}" class="btn btn-sm btn-outline-success" title="Atender"><i class="fas fa-user-check"></i></a>
                            <a href="{{ route('doctor.citas.edit', $cita->idCita) }}" class="btn btn-sm btn-outline-primary" title="Editar"><i class="fas fa-pen"></i></a>
                            <a href="{{ route('doctor.citas.certificado', $cita->idCita) }}" class="btn btn-sm btn-outline-danger" title="Certificado"><i class="fas fa-file-pdf"></i></a>
                            <a href="{{ route('doctor.confirmar', $cita->idCita) }}" class="btn btn-sm btn-outline-success" title="Confirmar"><i class="fas fa-check"></i></a>
                            <a href="{{ route('doctor.cancelar', $cita->idCita) }}" class="btn btn-sm btn-outline-warning" title="Cancelar"><i class="fas fa-ban"></i></a>
                            <form action="{{ route('doctor.citas.destroy', $cita->idCita) }}" method="POST" class="d-inline" onsubmit="return confirm('Eliminar esta cita?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-dark"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No tienes citas asignadas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $citas->links() }}</div>
</div>
@endsection
