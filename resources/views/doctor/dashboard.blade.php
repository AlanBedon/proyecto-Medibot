@extends('layouts.app')

@section('title', 'Panel Doctor')

@push('styles')
<style>
    .doctor-hero {
        border-radius: 8px;
        overflow: hidden;
        color: white;
        background:
            linear-gradient(90deg, rgba(7,59,76,.94), rgba(14,116,144,.62)),
            url('https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=1400&q=85') center/cover;
        box-shadow: var(--card-shadow);
    }
    .doctor-menu-image { width: 100%; height: 116px; object-fit: cover; border-radius: 8px; margin-bottom: 1rem; }
</style>
@endpush

@section('content')
<div class="doctor-hero mb-4">
    <div class="p-4 p-lg-5 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="badge text-bg-warning mb-3">Portal medico</span>
            <h3 class="fw-bold mb-1">Panel medico</h3>
            <p class="text-white-50 mb-0">{{ $doctor->nombre }} - {{ $doctor->especialidad?->nombre }}</p>
        </div>
        <a href="{{ route('doctor.citas') }}" class="btn btn-light rounded-pill fw-bold"><i class="fas fa-calendar-check"></i> Ver citas</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="stat-card"><p class="text-muted mb-1">Pendientes</p><div class="stat-number">{{ $citasPendientes }}</div></div></div>
    <div class="col-md-4"><div class="stat-card"><p class="text-muted mb-1">Confirmadas</p><div class="stat-number">{{ $citasConfirmadas }}</div></div></div>
    <div class="col-md-4"><div class="stat-card"><p class="text-muted mb-1">Atendidas</p><div class="stat-number">{{ $citasAtendidas }}</div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><a href="{{ route('doctor.citas') }}" class="module-card p-4 d-block text-decoration-none text-dark h-100"><img class="doctor-menu-image" src="https://images.unsplash.com/photo-1504813184591-01572f98c85f?auto=format&fit=crop&w=900&q=80" alt="Citas medicas"><h6 class="fw-bold">Mis citas</h6><p class="text-muted mb-0">Atiende, confirma y certifica consultas.</p></a></div>
    <div class="col-md-4"><a href="{{ route('doctor.pacientes') }}" class="module-card p-4 d-block text-decoration-none text-dark h-100"><img class="doctor-menu-image" src="https://images.unsplash.com/photo-1581056771107-24ca5f033842?auto=format&fit=crop&w=900&q=80" alt="Pacientes"><h6 class="fw-bold">Mis pacientes</h6><p class="text-muted mb-0">Consulta historiales y atenciones.</p></a></div>
    <div class="col-md-4"><a href="{{ route('perfil') }}" class="module-card p-4 d-block text-decoration-none text-dark h-100"><img class="doctor-menu-image" src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=900&q=80" alt="Perfil medico"><h6 class="fw-bold">Mi perfil</h6><p class="text-muted mb-0">Actualiza datos, foto y clave.</p></a></div>
</div>

<div class="module-card p-4">
    <h5 class="fw-bold mb-3">Proximas citas</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light"><tr><th>Paciente</th><th>Fecha</th><th>Estado</th><th>Prioridad</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
                @forelse($proximasCitas as $cita)
                    <tr>
                        <td>{{ $cita->paciente?->nombre }} {{ $cita->paciente?->apellido }}</td>
                        <td>{{ optional($cita->fecha)->format('Y-m-d') }} {{ substr($cita->hora, 0, 5) }}</td>
                        <td><span class="badge bg-secondary">{{ $cita->estado }}</span></td>
                        <td>{{ $cita->diagnostico?->nivelUrgencia ?? 'NORMAL' }}</td>
                        <td class="text-end">
                            <a href="{{ route('doctor.citas.atender', $cita->idCita) }}" class="btn btn-sm btn-outline-success"><i class="fas fa-user-check"></i> Atender</a>
                            <a href="{{ route('doctor.citas.edit', $cita->idCita) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No tienes citas proximas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
