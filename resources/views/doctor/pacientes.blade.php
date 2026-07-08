@extends('layouts.app')

@section('title', 'Historial medico')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Historial medico</h3>
        <p class="text-muted mb-0">Pacientes atendidos y diagnosticos asociados a tus citas.</p>
    </div>
    <a href="{{ route('doctor.citas') }}" class="btn btn-outline-secondary"><i class="fas fa-calendar-check"></i> Mis citas</a>
</div>

<div class="row g-3">
    @forelse($pacientes as $paciente)
        <div class="col-lg-6">
            <div class="module-card p-4 h-100">
                <h5 class="fw-bold">{{ $paciente->nombre }} {{ $paciente->apellido }}</h5>
                <p class="text-muted mb-3">{{ $paciente->correo }} · {{ $paciente->telefono ?? 'Sin telefono' }}</p>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead class="table-light"><tr><th>Fecha</th><th>Estado</th><th>Nivel</th><th>PDF</th></tr></thead>
                        <tbody>
                        @foreach($paciente->citas as $cita)
                            <tr>
                                <td>{{ optional($cita->fecha)->format('Y-m-d') }}</td>
                                <td>{{ $cita->estado }}</td>
                                <td>{{ $cita->diagnostico?->nivelUrgencia ?? 'NORMAL' }}</td>
                                <td><a href="{{ route('doctor.citas.certificado', $cita->idCita) }}" class="btn btn-sm btn-outline-danger"><i class="fas fa-file-pdf"></i></a></td>
                            </tr>
                            @if($cita->diagnostico)
                                <tr><td colspan="4" class="text-muted">{{ Str::limit($cita->diagnostico->diagnosticoClinico ?: $cita->diagnostico->resultado, 120) }}</td></tr>
                            @endif
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Aun no tienes pacientes con citas asignadas.</div></div>
    @endforelse
</div>

<div class="mt-3">{{ $pacientes->links() }}</div>
@endsection
