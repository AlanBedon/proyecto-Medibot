@extends('layouts.app')

@section('title', 'IA administrativa')

@push('styles')
<style>
    .admin-ai-hero {
        background:
            linear-gradient(90deg, rgba(7,59,76,.95), rgba(15,118,110,.64)),
            url('https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1400&q=85') center/cover;
    }
    .analysis-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(330px, .65fr);
        gap: 1rem;
        align-items: start;
    }
    .recommendation-card {
        border: 1px solid var(--line);
        border-radius: 8px;
        background: #FBFDFE;
        padding: 1rem;
    }
    .priority-pill {
        border-radius: 999px;
        padding: .25rem .6rem;
        font-size: .72rem;
        font-weight: 850;
    }
    .analysis-result-card {
        border: 1px solid var(--line);
        border-radius: 8px;
        padding: 1rem;
        background: #fff;
    }
    .mini-metric {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        border-bottom: 1px solid #E7EEF3;
        padding: .72rem 0;
    }
    .mini-metric:last-child { border-bottom: 0; }
    @media (max-width: 992px) {
        .analysis-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="hero-panel admin-ai-hero mb-4">
    <div class="p-4 p-lg-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge text-bg-warning mb-3">Groq conectado</span>
                <h2 class="fw-bold mb-2">IA administrativa operativa</h2>
                <p class="text-white-50 mb-0">Convierte datos de citas, doctores, urgencias, imagenes IA y productividad en acciones administrativas concretas.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('admin.citas') }}" class="btn btn-outline-light rounded-pill fw-bold"><i class="fas fa-calendar-check"></i> Revisar citas</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card"><p class="text-muted mb-1">Citas proximas</p><div class="stat-number">{{ $datos['citas_proximas'] }}</div><small>Pendientes o confirmadas</small></div></div>
    <div class="col-md-3"><div class="stat-card"><p class="text-muted mb-1">Vencidas</p><div class="stat-number">{{ $datos['citas_vencidas_sin_atender'] }}</div><small class="text-danger">Sin cerrar atencion</small></div></div>
    <div class="col-md-3"><div class="stat-card"><p class="text-muted mb-1">Imagenes IA</p><div class="stat-number">{{ $datos['citas_con_imagen_ia'] }}</div><small>Escaner del paciente</small></div></div>
    <div class="col-md-3"><div class="stat-card"><p class="text-muted mb-1">Doctores</p><div class="stat-number">{{ $datos['doctores_totales'] }}</div><small>{{ $datos['especialidades_totales'] }} especialidades</small></div></div>
</div>

<div class="analysis-grid">
    <section class="module-card p-4">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
            <div>
                <div class="page-kicker">Analisis inteligente</div>
                <h3 class="fw-bold mb-1">Plan administrativo recomendado</h3>
                <p class="text-muted mb-0">Genera acciones priorizadas con datos resumidos para ahorrar tokens.</p>
            </div>
            <button id="generarAnalisis" class="btn btn-primary">
                <i class="fas fa-wand-magic-sparkles"></i> Generar plan IA
            </button>
        </div>

        <div id="resultadoIa" class="soft-panel p-4 mb-4">
            <div class="text-muted">Pulsa <strong>Generar plan IA</strong> para obtener resumen, alerta, acciones y oportunidades.</div>
        </div>

        <h5 class="fw-bold mb-3">Recomendaciones inmediatas del sistema</h5>
        <div class="row g-3">
            @foreach($recomendacionesLocales as $recomendacion)
                @php
                    $prioridadColor = $recomendacion['prioridad'] === 'Alta' ? 'text-bg-danger' : ($recomendacion['prioridad'] === 'Media' ? 'text-bg-warning' : 'text-bg-success');
                @endphp
                <div class="col-md-6">
                    <div class="recommendation-card h-100">
                        <div class="d-flex justify-content-between gap-2 mb-2">
                            <span class="badge text-bg-light">{{ $recomendacion['tipo'] }}</span>
                            <span class="priority-pill {{ $prioridadColor }}">{{ $recomendacion['prioridad'] }}</span>
                        </div>
                        <h6 class="fw-bold mb-2">{{ $recomendacion['titulo'] }}</h6>
                        <p class="text-muted mb-0">{{ $recomendacion['detalle'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <aside>
        <div class="module-card p-4 mb-3">
            <h6 class="fw-bold mb-3"><i class="fas fa-triangle-exclamation text-warning"></i> Urgencia por diagnostico</h6>
            @forelse($datos['diagnosticos_por_nivel'] as $nivel => $total)
                <div class="mini-metric"><span>{{ $nivel }}</span><strong>{{ $total }}</strong></div>
            @empty
                <p class="text-muted mb-0">Aun no hay diagnosticos.</p>
            @endforelse
        </div>

        <div class="module-card p-4 mb-3">
            <h6 class="fw-bold mb-3"><i class="fas fa-user-doctor text-primary"></i> Doctores con carga pendiente</h6>
            @forelse($datos['doctores_con_mas_citas_pendientes'] as $doctor => $total)
                <div class="mini-metric"><span>{{ $doctor }}</span><strong>{{ $total }}</strong></div>
            @empty
                <p class="text-muted mb-0">No hay citas pendientes asignadas.</p>
            @endforelse
        </div>

        <div class="module-card p-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-stethoscope text-success"></i> Demanda por especialidad</h6>
            @forelse($datos['especialidades_mas_demandadas'] as $especialidad => $info)
                <div class="mini-metric">
                    <span>{{ $especialidad }}</span>
                    <strong>{{ $info['citas'] ?? 0 }}</strong>
                </div>
            @empty
                <p class="text-muted mb-0">Aun no hay demanda registrada.</p>
            @endforelse
        </div>
    </aside>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    function renderList(items) {
        if (!items || !items.length) return '<p class="text-muted mb-0">Sin elementos.</p>';
        return `<ol class="mb-0">${items.map(item => `<li class="mb-2">${item}</li>`).join('')}</ol>`;
    }

    function renderAnalysis(analisis) {
        return `
            <div class="row g-3">
                <div class="col-12">
                    <div class="analysis-result-card">
                        <div class="page-kicker">Resumen</div>
                        <p class="mb-0">${analisis.resumen || 'Sin resumen.'}</p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="analysis-result-card border-warning">
                        <div class="page-kicker text-warning">Alerta</div>
                        <p class="mb-0">${analisis.alerta || 'No se detecta alerta critica.'}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="analysis-result-card h-100">
                        <h6 class="fw-bold mb-3">Acciones priorizadas</h6>
                        ${renderList(analisis.acciones)}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="analysis-result-card h-100">
                        <h6 class="fw-bold mb-3">Oportunidades</h6>
                        ${renderList(analisis.oportunidades)}
                    </div>
                </div>
            </div>
        `;
    }

    $('#generarAnalisis').on('click', function() {
        const button = $(this);
        const output = $('#resultadoIa');

        button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Analizando');
        output.html('<div class="text-muted"><i class="fas fa-spinner fa-spin"></i> Groq esta revisando datos resumidos del sistema...</div>');

        $.ajax({
            url: "{{ route('admin.ia.analisis') }}",
            method: 'POST',
            data: { _token: "{{ csrf_token() }}" },
            headers: { Accept: 'application/json' }
        }).done(function(response) {
            output.html(renderAnalysis(response.analisis || {}));
        }).fail(function(xhr) {
            output.html(`<div class="alert alert-danger mb-0">${xhr.responseJSON?.message || 'No se pudo generar el analisis administrativo.'}</div>`);
        }).always(function() {
            button.prop('disabled', false).html('<i class="fas fa-wand-magic-sparkles"></i> Generar plan IA');
        });
    });
});
</script>
@endpush
