@extends('layouts.app')

@section('title', 'Centro de control')

@push('styles')
<style>
    .admin-hero {
        background:
            linear-gradient(90deg, rgba(7,59,76,.95), rgba(15,118,110,.6)),
            url('https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1400&q=85') center/cover;
    }
    .admin-menu-image { width: 100%; height: 104px; object-fit: cover; border-radius: 8px; margin-bottom: 1rem; }
</style>
@endpush

@section('content')
<div class="hero-panel admin-hero mb-4">
    <div class="p-4 p-lg-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge text-bg-warning mb-3">Administracion MEDIBOT</span>
                <h2 class="fw-bold mb-2">Centro de control clinico y operativo</h2>
                <p class="text-white-50 mb-0">Supervisa pacientes, doctores, disponibilidad, citas, reportes y el futuro modulo inteligente de asistencia medica.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('admin.ia') }}" class="btn btn-light rounded-pill fw-bold me-2 mb-2"><i class="fas fa-brain"></i> Trabajar con IA</a>
                <a href="{{ route('admin.reportes') }}" class="btn btn-outline-light rounded-pill fw-bold mb-2"><i class="fas fa-chart-column"></i> Reportes</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card"><p class="text-muted mb-1">Pacientes</p><div class="stat-number">{{ $totalPacientes }}</div><small>Usuarios activos</small></div></div>
    <div class="col-md-3"><div class="stat-card"><p class="text-muted mb-1">Doctores</p><div class="stat-number">{{ $totalDoctores }}</div><small>Especialistas</small></div></div>
    <div class="col-md-3"><div class="stat-card"><p class="text-muted mb-1">Citas</p><div class="stat-number">{{ $totalCitas }}</div><small>Total sistema</small></div></div>
    <div class="col-md-3"><div class="stat-card"><p class="text-muted mb-1">Pendientes</p><div class="stat-number">{{ $citasPendientes }}</div><small class="text-warning">Requieren seguimiento</small></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="module-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Actividad reciente</h5>
                    <p class="text-muted mb-0">Ultimas citas registradas en el sistema.</p>
                </div>
                <a href="{{ route('admin.citas') }}" class="btn btn-sm btn-outline-primary">Ver todas</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light"><tr><th>Paciente</th><th>Doctor</th><th>Fecha</th><th>Estado</th></tr></thead>
                    <tbody>
                    @forelse($ultimasCitas as $cita)
                        <tr>
                            <td>{{ $cita->paciente?->nombre }} {{ $cita->paciente?->apellido }}</td>
                            <td>{{ $cita->doctor?->nombre ?? 'Sin doctor' }}</td>
                            <td>{{ optional($cita->fecha)->format('d/m/Y') }} {{ substr($cita->hora, 0, 5) }}</td>
                            <td><span class="badge bg-{{ $cita->estado === 'Confirmada' ? 'success' : ($cita->estado === 'Cancelada' ? 'danger' : 'warning text-dark') }}">{{ $cita->estado }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No hay citas registradas.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="module-card p-4 h-100">
            <h5 class="fw-bold mb-3">Estado operativo</h5>
            <div class="mb-3">
                <div class="d-flex justify-content-between"><span>Confirmadas</span><strong>{{ $citasConfirmadas }}</strong></div>
                <div class="progress" style="height:8px;"><div class="progress-bar bg-success" style="width: {{ $totalCitas ? round(($citasConfirmadas / $totalCitas) * 100) : 0 }}%"></div></div>
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between"><span>Pendientes</span><strong>{{ $citasPendientes }}</strong></div>
                <div class="progress" style="height:8px;"><div class="progress-bar bg-warning" style="width: {{ $totalCitas ? round(($citasPendientes / $totalCitas) * 100) : 0 }}%"></div></div>
            </div>
            <div>
                <div class="d-flex justify-content-between"><span>Canceladas</span><strong>{{ $citasCanceladas }}</strong></div>
                <div class="progress" style="height:8px;"><div class="progress-bar bg-danger" style="width: {{ $totalCitas ? round(($citasCanceladas / $totalCitas) * 100) : 0 }}%"></div></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-3"><a href="{{ route('admin.pacientes.create') }}" class="module-card p-4 d-block text-decoration-none text-dark h-100"><img class="admin-menu-image" src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=900&q=80" alt="Gestion pacientes"><i class="fas fa-user-plus text-success fs-3 mb-3"></i><h6 class="fw-bold">Nuevo paciente</h6><p class="text-muted mb-0">Registro manual con clave cifrada.</p></a></div>
    <div class="col-md-3"><a href="{{ route('admin.doctores.create') }}" class="module-card p-4 d-block text-decoration-none text-dark h-100"><img class="admin-menu-image" src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=900&q=80" alt="Gestion doctores"><i class="fas fa-user-doctor text-primary fs-3 mb-3"></i><h6 class="fw-bold">Nuevo doctor</h6><p class="text-muted mb-0">Activa especialistas para agenda.</p></a></div>
    <div class="col-md-3"><a href="{{ route('admin.ia') }}" class="module-card p-4 d-block text-decoration-none text-dark h-100"><img class="admin-menu-image" src="https://images.unsplash.com/photo-1559757175-0eb30cd8c063?auto=format&fit=crop&w=900&q=80" alt="Analitica IA"><i class="fas fa-brain text-info fs-3 mb-3"></i><h6 class="fw-bold">Modulo IA</h6><p class="text-muted mb-0">Analisis de agenda, riesgo y demanda.</p></a></div>
    <div class="col-md-3"><a href="{{ route('admin.seguridad') }}" class="module-card p-4 d-block text-decoration-none text-dark h-100"><img class="admin-menu-image" src="https://images.unsplash.com/photo-1563986768494-4dee2763ff3f?auto=format&fit=crop&w=900&q=80" alt="Seguridad"><i class="fas fa-shield-halved text-warning fs-3 mb-3"></i><h6 class="fw-bold">Seguridad</h6><p class="text-muted mb-0">Politicas, accesos y auditoria.</p></a></div>
</div>
@endsection
