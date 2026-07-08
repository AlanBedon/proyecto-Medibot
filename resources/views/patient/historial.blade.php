@extends('layouts.app')

@section('title', 'Historial medico')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Historial medico</h3>
        <p class="text-muted mb-0">Solo se muestran diagnosticos de tus citas registradas.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('ia.workspace') }}" class="btn btn-primary"><i class="fas fa-brain"></i> Trabajar con IA</a>
        @if($diagnosticos->total() > 0)
            <form action="{{ route('historial.limpiar') }}" method="POST" onsubmit="return confirm('Limpiar tu historial visible? Los registros internos y certificados se conservan.')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger"><i class="fas fa-broom"></i> Limpiar historial</button>
            </form>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="module-card p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light"><tr><th>Fecha</th><th>Doctor</th><th>Imagen</th><th>Sintomas</th><th>Diagnostico</th><th>Indicaciones</th><th>Prioridad</th></tr></thead>
            <tbody>
            @forelse($diagnosticos as $diagnostico)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($diagnostico->fechaDiagnostico)->format('d/m/Y H:i') }}</td>
                    <td>{{ $diagnostico->cita?->doctor?->nombre ?? 'MEDIBOT AI' }}</td>
                    <td>
                        @if($diagnostico->imagen_path)
                            <a href="{{ asset('storage/' . $diagnostico->imagen_path) }}" target="_blank" class="btn btn-sm btn-outline-info"><i class="fas fa-image"></i></a>
                        @else
                            <span class="text-muted">No</span>
                        @endif
                    </td>
                    <td>{{ Str::limit($diagnostico->sintomas, 70) }}</td>
                    <td>{{ $diagnostico->diagnosticoClinico ?? 'Pendiente' }}</td>
                    <td>{{ $diagnostico->resultado }}</td>
                    <td><span class="badge bg-{{ $diagnostico->nivelUrgencia === 'GRAVE' ? 'danger' : ($diagnostico->nivelUrgencia === 'MEDIO' ? 'warning text-dark' : 'success') }}">{{ $diagnostico->nivelUrgencia }}</span></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aun no hay diagnosticos registrados en tu historial.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $diagnosticos->links() }}
</div>
@endsection
