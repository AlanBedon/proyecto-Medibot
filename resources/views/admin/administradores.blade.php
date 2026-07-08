@extends('layouts.app')

@section('title', 'Administradores')

@section('content')
<div class="page-header">
    <div>
        <div class="page-kicker">Accesos del sistema</div>
        <h1 class="page-title">Administradores</h1>
        <p class="page-subtitle">Gestiona usuarios con permisos para operar el panel administrativo, reportes, agenda y configuracion.</p>
    </div>
    <a href="{{ route('admin.administradores.create') }}" class="btn btn-primary"><i class="fas fa-user-shield"></i> Nuevo administrador</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="data-card">
    <div class="data-card-header">
        <div>
            <h2 class="data-card-title">Usuarios administrativos</h2>
            <small class="text-muted">{{ $administradores->total() }} registros encontrados</small>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Administrador</th>
                    <th>Correo</th>
                    <th>Telefono</th>
                    <th>Registro</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($administradores as $administrador)
                    <tr>
                        <td>
                            <div class="entity-cell">
                                <div class="entity-avatar">{{ substr($administrador->nombre, 0, 1) }}{{ substr($administrador->apellido, 0, 1) }}</div>
                                <div>
                                    <div class="entity-title">{{ $administrador->nombre }} {{ $administrador->apellido }}</div>
                                    <div class="entity-subtitle">Administrador</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="entity-subtitle">{{ $administrador->correo }}</span></td>
                        <td>{{ $administrador->telefono ?? '-' }}</td>
                        <td>{{ optional($administrador->created_at)->format('Y-m-d') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.administradores.edit', $administrador->idPaciente) }}" class="btn btn-sm btn-outline-primary btn-icon" title="Editar"><i class="fas fa-pen"></i></a>
                            <form action="{{ route('admin.administradores.destroy', $administrador->idPaciente) }}" method="POST" class="d-inline" onsubmit="return confirm('Eliminar este administrador?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger btn-icon" title="Eliminar"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty-state">No hay administradores registrados.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $administradores->links() }}</div>
</div>
@endsection
