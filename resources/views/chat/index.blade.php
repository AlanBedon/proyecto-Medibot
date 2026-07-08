@extends('layouts.app')

@section('title', 'Asistente IA')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<style>
    .chat-shell { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(320px, .9fr); gap: 1rem; }
    .chat-box { height: 430px; overflow-y: auto; background: #f8fafc; }
    .chat-bubble { border-radius: 12px; padding: .85rem 1rem; margin-bottom: .75rem; box-shadow: 0 6px 16px rgba(15, 23, 42, .06); }
    .chat-user { background: #e9f5ef; margin-left: 3rem; }
    .chat-bot { background: #fff; margin-right: 3rem; }
    .chat-alert { background: #fff1f2; color: #991b1b; border: 1px solid #fecdd3; }
    .chat-brand { display: flex; align-items: center; gap: .65rem; }
    .chat-brand img { width: 38px; height: 38px; border-radius: 11px; object-fit: cover; background: #fff; border: 1px solid rgba(255,255,255,.45); }
    .doctor-option.active { border-color: #2d6a4f; background: #f0fdf4; }
    #calendar { min-height: 420px; }
    @media (max-width: 992px) { .chat-shell { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="chat-shell">
    <div class="card shadow-sm border-0">
        <div class="card-header text-white" style="background:#2D6A4F;">
            <h5 class="chat-brand mb-0">
                <img src="{{ asset('images/medibot-mascot.png') }}" alt="MEDIBOT AI">
                <span>MEDIBOT AI</span>
            </h5>
            <small>Describe tus sintomas para recomendar especialidad y agendar una cita.</small>
        </div>
        <div class="card-body p-0">
            <div id="chat-messages" class="chat-box p-3">
                <div class="chat-bubble chat-bot">
                    <strong>MEDIBOT:</strong> Hola. Cuentame tus sintomas, por ejemplo: "me duele la cabeza y tengo fiebre alta".
                </div>
            </div>
            <div class="p-3 border-top bg-white">
                <div class="input-group">
                    <input type="text" id="mensaje" class="form-control" placeholder="Escribe tus sintomas...">
                    <button id="enviar" class="btn btn-primary"><i class="fas fa-paper-plane"></i></button>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-calendar-check text-success"></i> Agenda visual</h5>
            <small class="text-muted">Elige doctor, fecha y hora disponible.</small>
        </div>
        <div class="card-body">
            <input type="hidden" id="diagnostico_id">
            <input type="hidden" id="doctor_id">
            <input type="hidden" id="fecha">

            <div id="doctores" class="mb-3"></div>
            <div id="calendar" class="mb-3"></div>
            <div id="horarios" class="d-flex flex-wrap gap-2"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
let calendar;

function formatMedibotText(text) {
    const escaped = $('<div>').text(text || '').html();
    return escaped
        .replace(/(Lo importante|Prioridad|Especialidad sugerida|Antes de la cita|Como agendar en MEDIBOT AI|Senales de alarma):/g, '<strong>$1:</strong>')
        .replace(/\n/g, '<br>');
}

function appendBubble(html, type = 'bot', alreadyFormatted = false) {
    const css = type === 'user' ? 'chat-user' : (type === 'alert' ? 'chat-alert' : 'chat-bot');
    const body = alreadyFormatted ? html : formatMedibotText(html);
    $('#chat-messages').append(`<div class="chat-bubble ${css}">${body}</div>`);
    $('#chat-messages').scrollTop($('#chat-messages')[0].scrollHeight);
}

function initCalendar() {
    calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'dayGridMonth',
        locale: 'es',
        height: 'auto',
        selectable: true,
        events: "{{ route('citas.calendar.events') }}",
        dateClick: function(info) {
            $('#fecha').val(info.dateStr);
            cargarHorarios();
        }
    });
    calendar.render();
}

function renderDoctores(doctores, diagnosticoId) {
    $('#diagnostico_id').val(diagnosticoId);
    if (!doctores.length) {
        $('#doctores').html('<div class="alert alert-warning">No hay doctores registrados para esta especialidad.</div>');
        return;
    }

    let html = '<div class="list-group">';
    doctores.forEach((doctor) => {
        html += `<button type="button" class="list-group-item list-group-item-action doctor-option" data-id="${doctor.idDoctor}">
            <strong>${doctor.nombre}</strong><br><small>${doctor.especialidad?.nombre ?? 'Especialidad'}</small>
        </button>`;
    });
    html += '</div>';
    $('#doctores').html(html);
}

function cargarHorarios() {
    const doctorId = $('#doctor_id').val();
    const fecha = $('#fecha').val();
    if (!doctorId || !fecha) return;

    $('#horarios').html('<span class="text-muted">Cargando horarios...</span>');
    $.get(`{{ url('/chat/horarios') }}/${doctorId}`, { fecha })
        .done(function(res) {
            if (!res.horarios.length) {
                $('#horarios').html('<div class="alert alert-warning w-100">No quedan horarios libres para esa fecha.</div>');
                return;
            }

            let html = '';
            res.horarios.forEach(hora => {
                html += `<button class="btn btn-outline-success horario" data-hora="${hora}">${hora}</button>`;
            });
            $('#horarios').html(html);
        });
}

$(function() {
    initCalendar();

    $('#enviar').on('click', function() {
        if ($('#enviar').prop('disabled')) return;
        let msg = $('#mensaje').val().trim();
        if (!msg) return;

        $('#enviar, #mensaje').prop('disabled', true);
        appendBubble(`<strong>Tu:</strong> ${$('<div>').text(msg).html()}`, 'user', true);
        $('#mensaje').val('');
        appendBubble('<i class="fas fa-spinner fa-spin"></i> MEDIBOT esta analizando...');

        $.ajax({
            url: "{{ route('chat.send') }}",
            method: "POST",
            data: { mensaje: msg, _token: "{{ csrf_token() }}" }
        }).done(function(res) {
            $('#chat-messages .chat-bubble:last').remove();
            const iaBadge = res.ia ? `<span class="badge text-bg-info mb-2">IA: ${res.ia}</span><br>` : '';
            appendBubble(`${iaBadge}<strong>MEDIBOT:</strong><br>${formatMedibotText(res.mensaje)}`, res.urgencia === 'GRAVE' ? 'alert' : 'bot', true);
            if (res.needs_more_info) {
                $('#doctores').html('<div class="alert alert-info">Responde las preguntas del chat para activar la agenda sugerida.</div>');
                $('#diagnostico_id, #doctor_id, #fecha').val('');
                $('#horarios').empty();
                return;
            }
            renderDoctores(res.doctores || [], res.diagnostico_id);
        }).fail(function(xhr) {
            $('#chat-messages .chat-bubble:last').remove();
            appendBubble(xhr.responseJSON?.message || 'No se pudo analizar el mensaje.', 'alert');
        }).always(function() {
            $('#enviar, #mensaje').prop('disabled', false);
            $('#mensaje').focus();
        });
    });

    $('#mensaje').on('keydown', function(e) {
        if (e.key === 'Enter') $('#enviar').click();
    });

    $(document).on('click', '.doctor-option', function() {
        $('.doctor-option').removeClass('active');
        $(this).addClass('active');
        $('#doctor_id').val($(this).data('id'));
        cargarHorarios();
    });

    $(document).on('click', '.horario', function() {
        const data = {
            doctor_id: $('#doctor_id').val(),
            fecha: $('#fecha').val(),
            hora: $(this).data('hora'),
            diagnostico_id: $('#diagnostico_id').val(),
            _token: "{{ csrf_token() }}"
        };

        $.ajax({ url: "{{ route('chat.agendar') }}", method: "POST", data })
            .done(function(res) {
                appendBubble(`<strong>MEDIBOT:</strong> ${res.mensaje}`);
                calendar.refetchEvents();
                cargarHorarios();
            }).fail(function(xhr) {
                appendBubble(xhr.responseJSON?.mensaje || xhr.responseJSON?.message || 'No se pudo agendar la cita.', 'alert');
            });
    });
});
</script>
@endpush
