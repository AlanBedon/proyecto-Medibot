@extends('layouts.app')

@section('title', 'Reportes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h3 class="fw-bold mb-1">Reportes</h3><p class="text-muted mb-0">Indicadores y documentos PDF para administracion.</p></div>
    <a href="{{ route('admin.reportes.citas.pdf') }}" class="btn btn-outline-danger"><i class="fas fa-file-pdf"></i> Descargar reporte PDF</a>
</div>

<div class="row g-3">
    @foreach($citasPorEstado as $estado => $total)
        <div class="col-md-4"><div class="stat-card"><p class="text-muted mb-1">{{ $estado }}</p><div class="stat-number">{{ $total }}</div><small>Citas por estado</small></div></div>
    @endforeach
</div>

<div class="module-card p-4 mt-4">
    <h5 class="fw-bold">Especialidades y cobertura</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light"><tr><th>Especialidad</th><th>Doctores</th></tr></thead>
            <tbody>
            @foreach($especialidades as $especialidad)
                <tr><td>{{ $especialidad->nombre }}</td><td>{{ $especialidad->doctores_count }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="module-card p-4 mt-4">
    <h5 class="fw-bold">Ultimas atenciones y citas</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light"><tr><th>Paciente</th><th>Doctor</th><th>Fecha</th><th>Estado</th><th>PDF</th></tr></thead>
            <tbody>
            @forelse($ultimasCitas as $cita)
                <tr>
                    <td>{{ $cita->paciente?->nombre }} {{ $cita->paciente?->apellido }}</td>
                    <td>{{ $cita->doctor?->nombre }}</td>
                    <td>{{ optional($cita->fecha)->format('Y-m-d') }} {{ substr($cita->hora, 0, 5) }}</td>
                    <td><span class="badge bg-secondary">{{ $cita->estado }}</span></td>
                    <td><a href="{{ route('admin.citas.certificado', $cita->idCita) }}" class="btn btn-sm btn-outline-danger"><i class="fas fa-file-pdf"></i> Certificado</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No hay citas para reportar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
