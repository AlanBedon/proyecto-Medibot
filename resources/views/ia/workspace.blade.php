@extends('layouts.app')

@section('title', 'Trabajar con IA')

@push('styles')
<style>
    .ia-hero {
        background:
            linear-gradient(90deg, rgba(7,59,76,.95), rgba(15,118,110,.7)),
            url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1400&q=85') center/cover;
    }
    .scanner-preview {
        width: 100%;
        aspect-ratio: 16 / 9;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #dbe7ea;
        background: #f8fafc;
    }
    .ia-section-nav {
        display: flex;
        flex-wrap: wrap;
        gap: .75rem;
        margin-bottom: 1rem;
    }
    .ia-section-nav a {
        display: inline-flex;
        align-items: center;
        gap: .55rem;
        padding: .8rem 1rem;
        border-radius: 999px;
        background: #fff;
        border: 1px solid var(--line);
        color: #263445;
        font-weight: 800;
        text-decoration: none;
        box-shadow: 0 16px 36px -30px rgba(15,23,42,.45);
    }
    .ia-section-nav a:hover {
        background: #EEF6F4;
        color: var(--primary);
    }
    .ai-triage-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 280px;
        gap: 1rem;
        align-items: start;
    }
    .vision-workspace {
        display: grid;
        grid-template-columns: minmax(300px, .8fr) minmax(0, 1fr);
        gap: 1rem;
        align-items: start;
    }
    .vision-panel {
        background:
            linear-gradient(135deg, rgba(7,59,76,.96), rgba(15,118,110,.84)),
            url('https://images.unsplash.com/photo-1581093458791-9d15482442f6?auto=format&fit=crop&w=1200&q=85') center/cover;
        color: white;
        border-radius: 8px;
        padding: 1.5rem;
        min-height: 100%;
    }
    .vision-upload-card {
        border: 1px dashed #b7d7d0;
        border-radius: 8px;
        padding: 1rem;
        background: #F8FCFB;
    }
    .vision-result-shell {
        min-height: 260px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background: #fff;
        padding: 1rem;
    }
    .ai-feature-card {
        border: 1px solid var(--line);
        border-radius: 8px;
        padding: 1rem;
        background: #FBFDFE;
        height: 100%;
    }
    .ai-result-card .soft-panel {
        background: #F8FBFC;
    }
    @media (max-width: 992px) {
        .ai-triage-grid,
        .vision-workspace { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="hero-panel ia-hero mb-4">
    <div class="p-4 p-lg-5">
        <span class="badge text-bg-warning mb-3">Modulo IA del paciente</span>
        <h2 class="fw-bold mb-2">Trabajar con IA y escaner medico</h2>
        <p class="text-white-50 mb-0">Describe sintomas o sube una imagen para recibir orientacion, prioridad, especialidad sugerida y horarios disponibles.</p>
    </div>
</div>

<div class="ia-section-nav">
    <a href="#triaje-ia"><i class="fas fa-comment-medical"></i> Sintomas y agenda</a>
    <a href="#vision-ia"><i class="fas fa-camera-retro"></i> Vision IA</a>
</div>

<section id="triaje-ia" class="module-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
        <div>
            <div class="page-kicker">Triaje inteligente</div>
            <h3 class="fw-bold mb-1">Sintomas y agenda asistida</h3>
            <p class="text-muted mb-0">La IA orienta, sugiere especialidad y te ayuda a elegir doctor y horario.</p>
        </div>
        <span class="badge text-bg-success">JSON + Groq</span>
    </div>

    <div class="ai-triage-grid">
        <div>
            <div class="soft-panel p-3 mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-8">
                        <label class="form-label fw-semibold">Sintomas</label>
                        <textarea id="ai-sintomas" class="form-control" rows="4" placeholder="Ejemplo: tengo fiebre alta, dolor fuerte de garganta y cansancio"></textarea>
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label fw-semibold">Fecha deseada</label>
                        <input type="date" id="ai-fecha" class="form-control" min="{{ now()->toDateString() }}" value="{{ now()->addDay()->toDateString() }}">
                        <button id="ai-analizar" class="btn btn-primary w-100 mt-3"><i class="fas fa-wand-magic-sparkles"></i> Analizar y sugerir</button>
                    </div>
                </div>
            </div>

            <div id="ai-resultado" class="ai-result-card"></div>
        </div>

        <div class="row g-3">
            <div class="col-12"><div class="ai-feature-card"><i class="fas fa-comment-medical text-success fs-4 mb-2"></i><h6 class="fw-bold">Triaje conversacional</h6><p class="text-muted mb-0">Describe sintomas y recibe una orientacion ordenada.</p></div></div>
            <div class="col-12"><div class="ai-feature-card"><i class="fas fa-triangle-exclamation text-danger fs-4 mb-2"></i><h6 class="fw-bold">Alertas de urgencia</h6><p class="text-muted mb-0">La IA resalta senales para acudir a urgencias.</p></div></div>
            <div class="col-12"><div class="ai-feature-card"><i class="fas fa-calendar-check text-primary fs-4 mb-2"></i><h6 class="fw-bold">Agenda asistida</h6><p class="text-muted mb-0">Horarios disponibles sin doble reserva.</p></div></div>
        </div>
    </div>
</section>

<section id="vision-ia" class="module-card p-4">
    <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
        <div>
            <div class="page-kicker">Vision IA</div>
            <h3 class="fw-bold mb-1">Escaner medico con IA</h3>
            <p class="text-muted mb-0">Interfaz independiente para analizar imagenes medicas y preparar una cita sugerida.</p>
        </div>
        <span class="badge text-bg-info">Imagen + Groq Vision</span>
    </div>

    <div class="vision-workspace">
        <div class="vision-panel">
            <span class="badge text-bg-warning mb-3">Escaner visual</span>
            <h4 class="fw-bold mb-3">Sube una imagen clara</h4>
            <p class="text-white-50">Puedes usar una foto de una lesion visible, examen, placa o documento medico. MEDIBOT AI resume hallazgos, prioridad y especialidad sugerida.</p>
            <div class="d-grid gap-2 mt-4">
                <div><i class="fas fa-image me-2"></i> Vista previa antes de analizar</div>
                <div><i class="fas fa-notes-medical me-2"></i> Orientacion y recomendaciones</div>
                <div><i class="fas fa-calendar-plus me-2"></i> Horarios disponibles para agendar</div>
            </div>
        </div>

        <div>
            <div class="vision-upload-card mb-3">
                <label class="form-label fw-semibold">Imagen medica</label>
                <input type="file" id="scanner-imagen" class="form-control mb-3" accept="image/png,image/jpeg,image/webp">
                <img id="scanner-preview" class="scanner-preview d-none mb-3" alt="Vista previa del escaner">

                <div class="row g-3">
                    <div class="col-lg-8">
                        <label class="form-label fw-semibold">Descripcion opcional</label>
                        <textarea id="scanner-descripcion" class="form-control" rows="3" placeholder="Ejemplo: tengo dolor, inflamacion o este examen me preocupa"></textarea>
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label fw-semibold">Fecha deseada</label>
                        <input type="date" id="scanner-fecha" class="form-control" min="{{ now()->toDateString() }}" value="{{ now()->addDay()->toDateString() }}">
                        <button id="scanner-analizar" class="btn btn-primary w-100 mt-3"><i class="fas fa-magnifying-glass-chart"></i> Escanear con IA</button>
                    </div>
                </div>
            </div>

            <div class="vision-result-shell">
                <div class="alert alert-light border mb-3 small text-muted">La IA orienta y organiza la cita. El diagnostico final lo confirma el doctor.</div>
                <div id="scanner-resultado"></div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
$(function () {
    let diagnosticoId = null;
    let sintomasActuales = '';

    function formatMedibotText(text) {
        const escaped = $('<div>').text(text || '').html();
        return escaped
            .replace(/(Lo importante|Prioridad|Especialidad sugerida|Antes de la cita|Como agendar en MEDIBOT AI|Senales de alarma):/g, '<strong>$1:</strong>')
            .replace(/\n/g, '<br>');
    }

    function renderSugerencias(res, target) {
        let html = `<div class="alert ${res.prioridad === 'GRAVE' ? 'alert-danger' : (res.prioridad === 'MEDIO' ? 'alert-warning' : 'alert-success')}">
            ${res.ia ? `<span class="badge text-bg-info mb-2">IA: ${res.ia}</span><br>` : ''}
            <strong>${res.especialidad.nombre}</strong> - Prioridad: <strong>${res.prioridad}</strong><br>${formatMedibotText(res.mensaje || '')}
        </div>`;

        if (res.needs_more_info) {
            $(target).html(html + '<div class="alert alert-info">Completa esos datos para que MEDIBOT AI sugiera doctor, horario y agenda.</div>');
            return;
        }

        if (!res.sugerencias.length) {
            html += '<div class="alert alert-secondary">No hay doctores registrados para esta especialidad.</div>';
        }

        res.sugerencias.forEach(function (doctor) {
            html += `<div class="soft-panel p-3 mb-3">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <div><strong>${doctor.nombre}</strong><br><span class="text-muted">${doctor.especialidad ?? 'General'} - ${doctor.fecha_sugerida}</span></div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">`;

            if (doctor.horarios_disponibles.length) {
                doctor.horarios_disponibles.forEach(function (hora) {
                    html += `<button class="btn btn-sm btn-outline-success ai-agendar" data-doctor="${doctor.idDoctor}" data-fecha="${doctor.fecha_sugerida}" data-hora="${hora}">${hora}</button>`;
                });
            } else {
                html += '<span class="text-muted">Sin horarios disponibles para esa fecha.</span>';
            }

            html += '</div></div>';
        });

        $(target).html(html);
    }

    $('#ai-analizar').on('click', function () {
        if ($('#ai-analizar').prop('disabled')) return;
        sintomasActuales = $('#ai-sintomas').val().trim();
        const fecha = $('#ai-fecha').val();

        if (!sintomasActuales) {
            alert('Describe tus sintomas primero.');
            return;
        }

        $('#ai-analizar, #ai-sintomas, #ai-fecha').prop('disabled', true);
        $('#ai-resultado').html('<div class="alert alert-info"><i class="fas fa-spinner fa-spin"></i> Analizando sintomas y buscando horarios...</div>');

        $.ajax({
            url: "{{ route('api.ia.citas.asistente') }}",
            method: 'POST',
            data: { mensaje: sintomasActuales, fecha, _token: "{{ csrf_token() }}" },
            headers: { Accept: 'application/json' }
        }).done(function (res) {
            diagnosticoId = res.diagnostico_id;
            renderSugerencias(res, '#ai-resultado');
        }).fail(function (xhr) {
            $('#ai-resultado').html(`<div class="alert alert-danger">${xhr.responseJSON?.message || 'No se pudo analizar la solicitud.'}</div>`);
        }).always(function () {
            $('#ai-analizar, #ai-sintomas, #ai-fecha').prop('disabled', false);
            $('#ai-sintomas').focus();
        });
    });

    $('#scanner-imagen').on('change', function () {
        const file = this.files[0];
        if (!file) return;

        $('#scanner-preview').attr('src', URL.createObjectURL(file)).removeClass('d-none');
    });

    $('#scanner-analizar').on('click', function () {
        const file = $('#scanner-imagen')[0].files[0];
        const descripcion = $('#scanner-descripcion').val().trim();
        const fecha = $('#scanner-fecha').val();

        if (!file) {
            alert('Sube una imagen primero.');
            return;
        }

        const button = $(this);
        const formData = new FormData();
        formData.append('imagen', file);
        formData.append('descripcion', descripcion);
        formData.append('fecha', fecha);
        formData.append('_token', "{{ csrf_token() }}");

        button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Escaneando');
        $('#scanner-resultado').html('<div class="alert alert-info">MEDIBOT AI esta revisando la imagen...</div>');

        $.ajax({
            url: "{{ route('api.ia.escaner') }}",
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: { Accept: 'application/json' }
        }).done(function (res) {
            diagnosticoId = res.diagnostico_id;
            sintomasActuales = descripcion || 'Escaner IA con imagen medica.';
            const analisis = res.analisis;
            res.ia = 'Groq Vision';
            res.mensaje = `Lo importante: ${analisis.resumen}\n\nPrioridad: ${analisis.prioridad}\n\nEspecialidad sugerida: ${analisis.especialidad?.nombre || res.especialidad?.nombre || 'Medicina General'}\n\nAntes de la cita: ${analisis.antes_de_la_cita}\n\nComo agendar en MEDIBOT AI: ${analisis.proceso_agendamiento}\n\nSenales de alarma: ${analisis.senales_alarma}`;
            renderSugerencias(res, '#scanner-resultado');
        }).fail(function (xhr) {
            $('#scanner-resultado').html(`<div class="alert alert-danger">${xhr.responseJSON?.message || 'No se pudo analizar la imagen.'}</div>`);
        }).always(function () {
            button.prop('disabled', false).html('<i class="fas fa-magnifying-glass-chart"></i> Escanear con IA');
        });
    });

    $(document).on('click', '.ai-agendar', function () {
        const button = $(this);
        button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        $.ajax({
            url: "{{ route('api.ia.citas.agendar') }}",
            method: 'POST',
            data: {
                doctor_id: button.data('doctor'),
                fecha: button.data('fecha'),
                hora: button.data('hora'),
                diagnostico_id: diagnosticoId,
                sintomas: sintomasActuales,
                _token: "{{ csrf_token() }}"
            },
            headers: { Accept: 'application/json' }
        }).done(function (res) {
            button.removeClass('btn-outline-success').addClass('btn-success').text('Agendada');
            $('#ai-resultado, #scanner-resultado').filter(':has(.ai-agendar)').prepend(`<div class="alert alert-success">${res.mensaje}</div>`);
        }).fail(function (xhr) {
            alert(xhr.responseJSON?.mensaje || xhr.responseJSON?.message || 'No se pudo agendar.');
            button.prop('disabled', false).text(button.data('hora'));
        });
    });
});
</script>
@endpush
