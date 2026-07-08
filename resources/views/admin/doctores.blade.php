@extends('layouts.app')

@section('title', 'Doctores')

@section('content')
<div class="page-header">
    <div>
        <div class="page-kicker">Red medica</div>
        <h1 class="page-title">Doctores</h1>
        <p class="page-subtitle">Gestiona especialistas, horarios, credenciales y cobertura por especialidad para el agendamiento.</p>
    </div>
    <a href="{{ route('admin.doctores.create') }}" class="btn btn-primary"><i class="fas fa-user-md"></i> Nuevo doctor</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="data-card">
    <div class="data-card-header">
        <div>
            <h2 class="data-card-title">Directorio medico</h2>
            <small class="text-muted">{{ $doctores->total() }} especialistas encontrados</small>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Doctor</th>
                    <th>Especialidad</th>
                    <th>Cargo</th>
                    <th>Salario</th>
                    <th>Horas</th>
                    <th>Correo</th>
                    <th>Horario</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doctores as $doctor)
                    <tr>
                        <td>
                            <div class="entity-cell">
                                <div class="entity-avatar"><i class="fas fa-user-doctor"></i></div>
                                <div>
                                    <div class="entity-title">{{ $doctor->nombre }}</div>
                                    <div class="entity-subtitle">{{ $doctor->telefono ?? 'Sin telefono' }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge text-bg-success">{{ $doctor->especialidad?->nombre ?? '-' }}</span></td>
                        <td><span class="badge text-bg-info">{{ $doctor->cargo ?? 'Medico tratante' }}</span></td>
                        <td class="fw-bold">${{ number_format((float) ($doctor->salario ?? 0), 2) }}</td>
                        <td>{{ $doctor->horasTrabajo ?? '40 horas/semana' }}</td>
                        <td><span class="entity-subtitle">{{ $doctor->correo }}</span></td>
                        <td>{{ $doctor->horario ?? '09:00-17:00' }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.doctores.edit', $doctor->idDoctor) }}" class="btn btn-sm btn-outline-primary btn-icon" title="Editar"><i class="fas fa-pen"></i></a>
                            <form action="{{ route('admin.doctores.destroy', $doctor->idDoctor) }}" method="POST" class="d-inline" onsubmit="return confirm('Eliminar este doctor?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger btn-icon" title="Eliminar"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="empty-state">No hay doctores registrados.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $doctores->links() }}</div>
</div>
@endsection
