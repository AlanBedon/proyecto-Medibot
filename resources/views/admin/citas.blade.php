@extends('layouts.app')

@section('title', 'Citas')

@push('styles')
<style>
    .appointments-layout {
        display: grid;
        grid-template-columns: 310px minmax(0, 1fr);
        gap: 1rem;
        align-items: start;
    }
    .doctor-menu {
        max-height: calc(100vh - 210px);
        overflow-y: auto;
    }
    .doctor-filter-link {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: .8rem;
        border-radius: 8px;
        color: #263445;
        text-decoration: none;
        border: 1px solid transparent;
        transition: all .18s ease;
    }
    .doctor-filter-link:hover {
        background: #F4F8FA;
        border-color: #DDE7EE;
    }
    .doctor-filter-link.active {
        background: #DDF5E6;
        border-color: #BCE8CA;
        color: #1B4D3E;
    }
    .doctor-filter-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #EEF6F4;
        color: #2D6A4F;
        font-weight: 850;
        flex: 0 0 auto;
    }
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
        .appointments-layout { grid-template-columns: 1fr; }
        .doctor-menu { max-height: none; }
        .urgency-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <div class="page-kicker">Agenda administrativa</div>
        <h1 class="page-title">Citas del sistema</h1>
        <p class="page-subtitle">
            {{ $doctorActual ? 'Mostrando citas de ' . $doctorActual->nombre . ' - ' . ($doctorActual->especialidad?->nombre ?? 'General') : 'Vista global para crear, editar, atender y filtrar citas por doctor.' }}
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.citas.create') }}" class="btn btn-primary"><i class="fas fa-calendar-plus"></i> Nueva cita</a>
        <a href="{{ route('admin.reportes.citas.pdf') }}" class="btn btn-outline-danger"><i class="fas fa-file-pdf"></i> Reporte PDF</a>
    </div>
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

<div class="appointments-layout">
    <aside class="data-card">
        <div class="data-card-header">
            <div>
                <h2 class="data-card-title">Menu de doctores</h2>
                <small class="text-muted">Selecciona un doctor para ver sus citas</small>
            </div>
        </div>
        <div class="doctor-menu p-2">
            <a href="{{ route('admin.citas') }}" class="doctor-filter-link {{ !$doctorSeleccionado ? 'active' : '' }}">
                <span class="doctor-filter-avatar"><i class="fas fa-layer-group"></i></span>
                <span class="flex-grow-1">
                    <strong>Todos los doctores</strong><br>
                    <small class="text-muted">Agenda completa</small>
                </span>
                <span class="badge text-bg-light">{{ $doctoresMenu->sum('citas_count') }}</span>
            </a>
            @forelse($doctoresMenu as $doctor)
                <a href="{{ route('admin.citas', ['doctor' => $doctor->idDoctor]) }}" class="doctor-filter-link {{ (int) $doctorSeleccionado === (int) $doctor->idDoctor ? 'active' : '' }}">
                    <span class="doctor-filter-avatar">{{ substr($doctor->nombre, 0, 1) }}</span>
                    <span class="flex-grow-1">
                        <strong>{{ $doctor->nombre }}</strong><br>
                        <small class="text-muted">{{ $doctor->especialidad?->nombre ?? 'General' }}</small>
                    </span>
                    <span class="badge text-bg-light">{{ $doctor->citas_count }}</span>
                </a>
            @empty
                <div class="empty-state py-4">No hay doctores registrados.</div>
            @endforelse
        </div>
    </aside>

    <div class="data-card">
        <div class="data-card-header">
            <div>
                <h2 class="data-card-title">{{ $doctorActual ? 'Citas de ' . $doctorActual->nombre : 'Todas las citas' }}</h2>
                <small class="text-muted">{{ $citas->total() }} citas encontradas</small>
            </div>
            @if($doctorActual)
                <a href="{{ route('admin.citas') }}" class="btn btn-sm btn-outline-secondary">Quitar filtro</a>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Paciente</th>
                        <th>Doctor</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Estado</th>
                        <th>Imagen</th>
                        <th>Urgencia</th>
                        <th>Diagnostico</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($citas as $cita)
                        <tr id="admin-cita-{{ $cita->idCita }}">
                            <td>
                                <div class="entity-cell">
                                    <span class="entity-avatar">{{ substr($cita->paciente?->nombre ?? 'P', 0, 1) }}{{ substr($cita->paciente?->apellido ?? 'A', 0, 1) }}</span>
                                    <div>
                                        <div class="entity-title">{{ $cita->paciente?->nombre }} {{ $cita->paciente?->apellido }}</div>
                                        <div class="entity-subtitle">{{ $cita->paciente?->correo }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $cita->doctor?->nombre ?? 'Sin doctor' }}</td>
                            <td>{{ optional($cita->fecha)->format('Y-m-d') }}</td>
                            <td>{{ substr($cita->hora, 0, 5) }}</td>
                            <td><span class="badge bg-{{ $cita->estado === 'Cancelada' ? 'danger' : ($cita->estado === 'Atendida' ? 'info' : ($cita->estado === 'Confirmada' ? 'success' : 'primary')) }} estado">{{ $cita->estado }}</span></td>
                            <td>
                                @if($cita->diagnostico?->imagen_path)
                                    <a href="{{ asset('storage/' . $cita->diagnostico->imagen_path) }}" target="_blank" class="btn btn-sm btn-outline-info btn-icon"><i class="fas fa-image"></i></a>
                                @else
                                    <span class="text-muted">No</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.citas.urgencia', $cita->idCita) }}" method="POST" class="urgency-form">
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
                            <td>{{ $cita->diagnostico ? Str::limit($cita->diagnostico->diagnosticoClinico ?: $cita->diagnostico->resultado, 48) : 'Pendiente' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.citas.edit', $cita->idCita) }}" class="btn btn-sm btn-outline-primary btn-icon" title="Editar"><i class="fas fa-pen"></i></a>
                                <a href="{{ route('admin.citas.atender', $cita->idCita) }}" class="btn btn-sm btn-outline-success btn-icon" title="Atender"><i class="fas fa-user-check"></i></a>
                                <a href="{{ route('admin.citas.certificado', $cita->idCita) }}" class="btn btn-sm btn-outline-danger btn-icon" title="Certificado PDF"><i class="fas fa-file-pdf"></i></a>
                                @if(in_array($cita->estado, ['Pendiente', 'Confirmada']))
                                    <button class="btn btn-sm btn-outline-danger btn-icon cancelar-cita" data-id="{{ $cita->idCita }}" title="Cancelar">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                @endif
                                <form action="{{ route('admin.citas.destroy', $cita->idCita) }}" method="POST" class="d-inline" onsubmit="return confirm('Eliminar definitivamente esta cita?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-dark btn-icon" title="Eliminar"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9"><div class="empty-state">No hay citas registradas para este filtro.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $citas->links() }}</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    $('.cancelar-cita').on('click', function() {
        if (!confirm('Seguro que deseas cancelar esta cita?')) return;

        const id = $(this).data('id');
        $.ajax({
            url: `{{ url('/admin/citas') }}/${id}/cancelar`,
            method: 'PATCH',
            data: { _token: "{{ csrf_token() }}" },
            headers: { Accept: 'application/json' }
        }).done(function() {
            const row = $(`#admin-cita-${id}`);
            row.find('.estado').removeClass('bg-primary bg-success').addClass('bg-danger').text('Cancelada');
            row.find('.cancelar-cita').remove();
        }).fail(function(xhr) {
            alert(xhr.responseJSON?.message || 'No se pudo cancelar la cita.');
        });
    });
});
</script>
@endpush
