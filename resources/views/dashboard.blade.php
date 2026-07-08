@extends('layouts.app')

@section('title', 'Resumen del paciente')

@push('styles')
<style>
    .patient-hero {
        background:
            linear-gradient(90deg, rgba(7,59,76,.94), rgba(15,118,110,.6)),
            url('https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1400&q=85') center/cover;
    }
    .menu-image { width: 100%; height: 120px; object-fit: cover; border-radius: 8px; margin-bottom: 1rem; }
</style>
@endpush

@section('content')
<div class="hero-panel patient-hero mb-4">
    <div class="p-4 p-lg-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge text-bg-warning mb-3">Portal del paciente</span>
                <h2 class="fw-bold mb-2">Hola, {{ Auth::user()->nombre }}. Tu salud organizada en un solo lugar.</h2>
                <p class="text-white-50 mb-0">Consulta citas, revisa historial, usa el asistente medico y prepara tu proxima atencion sin perder tiempo.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('ia.workspace') }}" class="btn btn-light rounded-pill fw-bold me-2 mb-2">
                    <i class="fas fa-wand-magic-sparkles"></i> Trabajar con IA
                </a>
                <a href="{{ route('mis-citas') }}" class="btn btn-outline-light rounded-pill fw-bold mb-2">
                    <i class="fas fa-calendar-check"></i> Ver citas
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card"><p class="text-muted mb-1">Total citas</p><div class="stat-number">{{ $totalCitas }}</div><small class="text-muted">Historial general</small></div>
    </div>
    <div class="col-md-3">
        <div class="stat-card"><p class="text-muted mb-1">Pendientes</p><div class="stat-number">{{ $citasPendientes }}</div><small class="text-warning">Por confirmar</small></div>
    </div>
    <div class="col-md-3">
        <div class="stat-card"><p class="text-muted mb-1">Confirmadas</p><div class="stat-number">{{ $citasConfirmadas }}</div><small class="text-success">Agenda activa</small></div>
    </div>
    <div class="col-md-3">
        <div class="stat-card"><p class="text-muted mb-1">Canceladas</p><div class="stat-number">{{ $citasCanceladas }}</div><small class="text-danger">Sin asistencia</small></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="module-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Proximas citas</h5>
                    <p class="text-muted mb-0">Seguimiento rapido de tu agenda medica.</p>
                </div>
                <a href="{{ route('chat') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Agendar</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light"><tr><th>Fecha</th><th>Hora</th><th>Doctor</th><th>Especialidad</th><th>Estado</th></tr></thead>
                    <tbody>
                    @forelse($citas as $cita)
                        <tr>
                            <td>{{ optional($cita->fecha)->format('d/m/Y') }}</td>
                            <td>{{ substr($cita->hora, 0, 5) }}</td>
                            <td>{{ $cita->doctor?->nombre ?? 'No asignado' }}</td>
                            <td>{{ $cita->doctor?->especialidad?->nombre ?? 'General' }}</td>
                            <td><span class="badge bg-{{ $cita->estado === 'Confirmada' ? 'success' : ($cita->estado === 'Cancelada' ? 'danger' : 'warning text-dark') }}">{{ $cita->estado }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Aun no tienes citas. Puedes empezar con el asistente IA.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="module-card p-4 h-100">
            <h5 class="fw-bold">Tu proxima atencion</h5>
            @if($proximaCita)
                <div class="border rounded-3 p-3 my-3">
                    <div class="fw-bold">{{ $proximaCita->doctor?->nombre }}</div>
                    <div class="text-muted">{{ $proximaCita->doctor?->especialidad?->nombre }}</div>
                    <div class="mt-3"><i class="fas fa-calendar-day text-success"></i> {{ $proximaCita->fecha->format('d/m/Y') }} a las {{ substr($proximaCita->hora, 0, 5) }}</div>
                </div>
            @else
                <p class="text-muted mt-3">No hay citas futuras activas.</p>
            @endif
            <div class="d-grid gap-2">
                <a href="{{ route('ia.workspace') }}" class="btn btn-outline-primary"><i class="fas fa-brain"></i> Analizar sintomas</a>
                <a href="{{ route('historial') }}" class="btn btn-outline-secondary"><i class="fas fa-file-medical"></i> Ver historial</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <a href="{{ route('ia.workspace') }}" class="module-card p-4 d-block text-decoration-none text-dark h-100">
            <img class="menu-image" src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=900&q=80" alt="Asistente IA">
            <i class="fas fa-wand-magic-sparkles text-info fs-3 mb-3"></i>
            <h5 class="fw-bold">Trabajar con IA</h5>
            <p class="text-muted mb-0">Espacio preparado para triaje, recomendaciones y resumen inteligente.</p>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('perfil') }}" class="module-card p-4 d-block text-decoration-none text-dark h-100">
            <img class="menu-image" src="https://images.unsplash.com/photo-1550831107-1553da8c8464?auto=format&fit=crop&w=900&q=80" alt="Perfil paciente">
            <i class="fas fa-user-shield text-success fs-3 mb-3"></i>
            <h5 class="fw-bold">Datos personales</h5>
            <p class="text-muted mb-0">Mantén tu informacion de contacto lista para futuras notificaciones.</p>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('soporte') }}" class="module-card p-4 d-block text-decoration-none text-dark h-100">
            <img class="menu-image" src="https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=900&q=80" alt="Soporte medico">
            <i class="fas fa-headset text-warning fs-3 mb-3"></i>
            <h5 class="fw-bold">Soporte y emergencia</h5>
            <p class="text-muted mb-0">Canales de ayuda y recomendaciones de uso seguro del sistema.</p>
        </a>
    </div>
</div>
@endsection
