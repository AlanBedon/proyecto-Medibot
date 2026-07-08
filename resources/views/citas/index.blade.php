@extends('layouts.app')

@section('title', 'Mis citas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Mis citas</h3>
        <p class="text-muted mb-0">Consulta, actualiza, cancela y limpia tu historial de citas.</p>
    </div>
    <a href="{{ route('chat') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nueva cita</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Doctor</th>
                    <th>Especialidad</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($citas as $cita)
                    <tr id="cita-{{ $cita->idCita }}">
                        <td>{{ $cita->doctor?->nombre ?? 'Sin doctor' }}</td>
                        <td>{{ $cita->doctor?->especialidad?->nombre ?? 'General' }}</td>
                        <td>{{ optional($cita->fecha)->format('Y-m-d') }}</td>
                        <td>{{ substr($cita->hora, 0, 5) }}</td>
                        <td><span class="badge bg-{{ $cita->estado === 'Cancelada' ? 'danger' : ($cita->estado === 'Confirmada' ? 'success' : 'primary') }} estado">{{ $cita->estado }}</span></td>
                        <td class="text-end">
                            @if(in_array($cita->estado, ['Pendiente', 'Confirmada']))
                                <a href="{{ route('citas.edit', $cita->idCita) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-pen"></i> Editar
                                </a>
                                <button class="btn btn-sm btn-outline-danger cancelar-cita" data-id="{{ $cita->idCita }}">
                                    <i class="fas fa-ban"></i> Cancelar
                                </button>
                            @else
                                <form action="{{ route('citas.destroy', $cita->idCita) }}" method="POST" class="d-inline" onsubmit="return confirm('Eliminar esta cita del historial?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> Eliminar historial</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Aun no tienes citas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $citas->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    $('.cancelar-cita').on('click', function() {
        if (!confirm('Seguro que deseas cancelar esta cita?')) return;

        const id = $(this).data('id');
        $.ajax({
            url: `{{ url('/cita/cancelar') }}/${id}`,
            method: 'PATCH',
            data: { _token: "{{ csrf_token() }}" },
            headers: { Accept: 'application/json' }
        }).done(function() {
            const row = $(`#cita-${id}`);
            row.find('.estado').removeClass('bg-primary bg-success').addClass('bg-danger').text('Cancelada');
            row.find('.cancelar-cita').closest('td').html(`<form action="{{ url('/mis-citas') }}/${id}" method="POST" class="d-inline" onsubmit="return confirm('Eliminar esta cita del historial?')">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="_method" value="DELETE">
                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> Eliminar historial</button>
            </form>`);
        }).fail(function(xhr) {
            alert(xhr.responseJSON?.message || 'No se pudo cancelar la cita.');
        });
    });
});
</script>
@endpush
