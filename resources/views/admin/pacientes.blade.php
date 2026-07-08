@extends('layouts.app')

@section('title', 'Pacientes')

@section('content')
<div class="page-header">
    <div>
        <div class="page-kicker">Gestion clinica</div>
        <h1 class="page-title">Pacientes</h1>
        <p class="page-subtitle">Administra cuentas, datos de contacto y acceso seguro de pacientes registrados en MEDIBOT AI.</p>
    </div>
    <a href="{{ route('admin.pacientes.create') }}" class="btn btn-primary"><i class="fas fa-user-plus"></i> Nuevo paciente</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="data-card">
    <div class="data-card-header">
        <div>
            <h2 class="data-card-title">Directorio de pacientes</h2>
            <small class="text-muted">{{ $pacientes->total() }} registros encontrados</small>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Paciente</th>
                    <th>Edad</th>
                    <th>Correo</th>
                    <th>Telefono</th>
                    <th>Registro</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pacientes as $paciente)
                    <tr>
                        <td>
                            <div class="entity-cell">
                                <div class="entity-avatar">{{ substr($paciente->nombre, 0, 1) }}{{ substr($paciente->apellido, 0, 1) }}</div>
                                <div>
                                    <div class="entity-title">{{ $paciente->nombre }} {{ $paciente->apellido }}</div>
                                    <div class="entity-subtitle">Paciente</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $paciente->edad !== null ? $paciente->edad : '-' }}</td>
                        <td><span class="entity-subtitle">{{ $paciente->correo }}</span></td>
                        <td>{{ $paciente->telefono ?? '-' }}</td>
                        <td>{{ optional($paciente->created_at)->format('Y-m-d') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.pacientes.edit', $paciente->idPaciente) }}" class="btn btn-sm btn-outline-primary btn-icon" title="Editar"><i class="fas fa-pen"></i></a>
                            <form action="{{ route('admin.pacientes.destroy', $paciente->idPaciente) }}" method="POST" class="d-inline" onsubmit="return confirm('Eliminar este paciente?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger btn-icon" title="Eliminar"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty-state">No hay pacientes registrados.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $pacientes->links() }}</div>
</div>
@endsection
