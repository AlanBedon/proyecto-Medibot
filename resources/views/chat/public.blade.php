<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MEDIBOT AI - Chatbot de citas</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --navy: #052E56;
            --navy-2: #073B4C;
            --cyan-soft: #E7F7FF;
            --primary: #0F766E;
            --accent: #FACC15;
            --ink: #102033;
            --line: #D7E7EF;
        }
        * { box-sizing: border-box; letter-spacing: 0; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, system-ui, sans-serif;
            background: var(--navy);
            color: var(--ink);
        }
        .public-nav {
            height: 78px;
            background: #fff;
            border-bottom: 1px solid #E2EAF0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 24px;
        }
        .nav-inner {
            width: min(980px, 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: .7rem;
            color: var(--primary);
            text-decoration: none;
            font-weight: 900;
            font-size: 1.25rem;
        }
        .brand img {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            object-fit: cover;
            border: 1px solid #DCEBE6;
            background: #fff;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 34px;
            font-size: .9rem;
            font-weight: 800;
        }
        .nav-links a {
            color: #1f2937;
            text-decoration: none;
        }
        .nav-links a:hover { color: var(--primary); }
        .chat-page {
            min-height: calc(100vh - 78px);
            background:
                radial-gradient(circle at 10% 15%, rgba(14,116,144,.35), transparent 34%),
                linear-gradient(135deg, #042850 0%, #073B4C 48%, #0F766E 100%);
            padding: 50px 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .chat-layout {
            width: min(1180px, 100%);
            display: grid;
            grid-template-columns: 300px minmax(0, 1fr);
            gap: 38px;
            align-items: center;
        }
        .welcome-panel {
            color: white;
            text-align: center;
        }
        .welcome-panel h1 {
            font-size: clamp(2.3rem, 4vw, 3.6rem);
            font-weight: 900;
            line-height: .96;
            margin-bottom: .85rem;
            color: #BDEBFF;
        }
        .welcome-panel h2 {
            font-weight: 800;
            font-size: 1.35rem;
            margin-bottom: .75rem;
        }
        .welcome-panel .aqui {
            color: var(--accent);
            font-size: 2rem;
            font-weight: 900;
            margin-bottom: 1.25rem;
        }
        .welcome-panel img {
            width: min(190px, 72%);
            border-radius: 28px;
            background: rgba(255,255,255,.94);
            box-shadow: 0 26px 55px rgba(0,0,0,.22);
        }
        .chat-window {
            min-height: 560px;
            background: #fff;
            border: 1px solid rgba(255,255,255,.65);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 28px 80px rgba(0,0,0,.28);
            display: grid;
            grid-template-rows: auto minmax(0, 1fr) auto;
        }
        .chat-header {
            background: #042F5F;
            color: #fff;
            padding: 20px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }
        .chat-header .brand-mini {
            display: inline-flex;
            align-items: center;
            gap: .8rem;
            font-weight: 900;
            font-size: 1.25rem;
        }
        .chat-header img {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 14px;
            background: #fff;
        }
        .chat-header .tagline {
            font-size: .78rem;
            color: #BDEBFF;
            text-align: right;
            font-weight: 800;
        }
        .chat-body {
            height: 430px;
            overflow-y: auto;
            padding: 22px;
            background:
                linear-gradient(180deg, rgba(248,252,255,.98), rgba(255,255,255,.98)),
                #fff;
        }
        .message-row {
            display: flex;
            align-items: flex-start;
            gap: .7rem;
            margin-bottom: 1rem;
        }
        .message-row.user {
            justify-content: flex-end;
        }
        .bot-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #CBE4ED;
            background: #fff;
            flex: 0 0 auto;
        }
        .bubble {
            max-width: min(620px, 82%);
            border-radius: 9px;
            padding: .8rem 1rem;
            font-size: .95rem;
            line-height: 1.45;
            box-shadow: 0 10px 26px rgba(15, 23, 42, .08);
        }
        .bubble.bot {
            background: var(--cyan-soft);
            color: #183A59;
        }
        .bubble.user {
            background: #FFF8D7;
            color: #243040;
        }
        .bubble.alert-message {
            background: #FFF1F2;
            color: #991B1B;
            border: 1px solid #FECDD3;
        }
        .message-time {
            font-size: .68rem;
            color: #8A9AA8;
            margin-top: .25rem;
        }
        .quick-actions {
            padding: 0 22px 12px;
            background: #fff;
            display: grid;
            gap: .5rem;
        }
        .quick-actions button,
        .quick-actions a {
            width: 100%;
            border: 1px solid #0EA5E9;
            background: #fff;
            color: #17466A;
            border-radius: 8px;
            padding: .55rem .85rem;
            text-align: center;
            font-weight: 750;
            text-decoration: none;
        }
        .quick-actions button:hover,
        .quick-actions a:hover {
            background: #E7F7FF;
        }
        .doctor-chip {
            border: 1px solid #CFE3EA;
            border-radius: 8px;
            padding: .7rem;
            margin-top: .5rem;
            background: rgba(255,255,255,.72);
        }
        .composer {
            border-top: 1px solid var(--line);
            background: #fff;
            display: grid;
            grid-template-columns: minmax(0, 1fr) 48px;
            gap: .5rem;
            padding: 10px 14px 14px;
        }
        .composer input {
            border: 0;
            outline: none;
            padding: .72rem .35rem;
            font-size: .95rem;
        }
        .composer button {
            border: 0;
            background: transparent;
            color: #042F5F;
            font-size: 1.2rem;
        }
        .login-strip {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            margin-top: .75rem;
        }
        @media (max-width: 980px) {
            .public-nav { height: auto; padding: 14px 20px; }
            .nav-inner { align-items: flex-start; }
            .nav-links { gap: 12px; flex-wrap: wrap; justify-content: flex-end; }
            .chat-page { padding: 28px 16px; align-items: flex-start; }
            .chat-layout { grid-template-columns: 1fr; gap: 22px; }
            .welcome-panel img { width: 128px; }
            .chat-window { min-height: 520px; }
        }
    </style>
</head>
<body>
<nav class="public-nav">
    <div class="nav-inner">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('images/medibot-mascot.png') }}" alt="MEDIBOT AI">
            <span>MEDIBOT AI</span>
        </a>
        <div class="nav-links">
            <a href="{{ route('chat.public') }}">Chatbot</a>
            <a href="{{ route('login') }}">Agendar cita</a>
            <a href="{{ route('register') }}">Crear cuenta</a>
            <a href="{{ route('home') }}">Inicio</a>
        </div>
    </div>
</nav>

<main class="chat-page">
    <div class="chat-layout">
        <aside class="welcome-panel">
            <h1>Bienvenido</h1>
            <h2>Organiza tu cita medica</h2>
            <div class="aqui">AQUI</div>
            <img src="{{ asset('images/medibot-mascot.png') }}" alt="MEDIBOT AI">
        </aside>

        <section class="chat-window" aria-label="Chatbot MEDIBOT AI">
            <header class="chat-header">
                <div class="brand-mini">
                    <img src="{{ asset('images/medibot-mascot.png') }}" alt="MEDIBOT AI">
                    <span>MEDIBOT AI</span>
                </div>
                <div class="tagline">Agenda tu cita medica facil<br>Chatbot con Groq</div>
            </header>

            <div id="chat-messages" class="chat-body">
                <div class="message-row">
                    <img class="bot-avatar" src="{{ asset('images/medibot-mascot.png') }}" alt="MEDIBOT">
                    <div>
                        <div class="bubble bot">
                            Hola, soy MEDIBOT AI, tu agente virtual. Puedo orientarte por sintomas y explicarte como agendar tu cita.
                        </div>
                        <div class="message-time">Hace un momento</div>
                    </div>
                </div>
                <div class="message-row">
                    <img class="bot-avatar" src="{{ asset('images/medibot-mascot.png') }}" alt="MEDIBOT">
                    <div>
                        <div class="bubble bot">
                            Elige una opcion o escribe tus sintomas. Para reservar una cita te pedire iniciar sesion o crear cuenta.
                        </div>
                        <div class="message-time">Hace un momento</div>
                    </div>
                </div>
            </div>

            <div class="quick-actions">
                <button type="button" class="quick-option" data-message="Quiero agendar una cita medica">Quiero agendar una cita medica</button>
                <button type="button" class="quick-option" data-message="Tengo sintomas y quiero saber que especialidad necesito">Tengo sintomas y necesito orientacion</button>
                <a href="{{ route('login') }}">Ya tengo cuenta, iniciar sesion</a>
            </div>

            <div class="composer">
                <input type="text" id="mensaje" placeholder="Escriba su mensaje">
                <button id="enviar" type="button" aria-label="Enviar mensaje"><i class="fa-solid fa-paper-plane"></i></button>
            </div>
        </section>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
function formatMedibotText(text) {
    const escaped = $('<div>').text(text || '').html();
    return escaped
        .replace(/(Lo importante|Prioridad|Especialidad sugerida|Antes de la cita|Como agendar en MEDIBOT AI|Senales de alarma):/g, '<strong>$1:</strong>')
        .replace(/\n/g, '<br>');
}

function addMessage(html, type = 'bot', alreadyFormatted = false) {
    const rowClass = type === 'user' ? 'message-row user' : 'message-row';
    const bubbleClass = type === 'alert' ? 'bubble alert-message' : `bubble ${type}`;
    const avatar = type === 'user' ? '' : `<img class="bot-avatar" src="{{ asset('images/medibot-mascot.png') }}" alt="MEDIBOT">`;
    const body = alreadyFormatted ? html : formatMedibotText(html);
    const content = `<div class="${rowClass}">${avatar}<div><div class="${bubbleClass}">${body}</div><div class="message-time">Hace un momento</div></div></div>`;
    $('#chat-messages').append(content);
    $('#chat-messages').scrollTop($('#chat-messages')[0].scrollHeight);
}

function renderDoctors(doctores, loginUrl) {
    if (!doctores.length) {
        return `<div class="login-strip"><a href="${loginUrl}" class="btn btn-sm btn-success rounded-pill fw-bold">Iniciar sesion para agendar</a></div>`;
    }

    let html = '<div class="mt-3"><strong>Doctores sugeridos:</strong>';
    doctores.forEach((doctor) => {
        html += `<div class="doctor-chip"><strong>${doctor.nombre}</strong><br><small>${doctor.especialidad?.nombre ?? 'Especialidad medica'}</small></div>`;
    });
    html += `<div class="login-strip"><a href="${loginUrl}" class="btn btn-sm btn-success rounded-pill fw-bold"><i class="fa-solid fa-calendar-check"></i> Iniciar sesion para agendar</a><a href="{{ route('register') }}" class="btn btn-sm btn-outline-success rounded-pill fw-bold">Crear cuenta</a></div></div>`;

    return html;
}

function sendMessage(message) {
    if ($('#enviar').prop('disabled')) return;
    const msg = (message || $('#mensaje').val()).trim();
    if (!msg) return;

    $('#enviar, .quick-option').prop('disabled', true);
    $('#mensaje').prop('disabled', true);
    addMessage(msg, 'user');
    $('#mensaje').val('');
    addMessage('<i class="fa-solid fa-spinner fa-spin"></i> MEDIBOT AI esta revisando tu mensaje...');

    $.ajax({
        url: "{{ route('chat.public.send') }}",
        method: 'POST',
        data: { mensaje: msg, _token: "{{ csrf_token() }}" },
        headers: { Accept: 'application/json' }
    }).done(function(res) {
        $('#chat-messages .message-row:last').remove();
        const type = res.urgencia === 'GRAVE' ? 'alert' : 'bot';
        const iaBadge = res.ia ? `<span class="badge text-bg-info mb-2">IA: ${res.ia}</span><br>` : '';
        const doctorsHtml = res.needs_more_info ? '' : renderDoctors(res.doctores || [], res.login_url);
        addMessage(`${iaBadge}<strong>MEDIBOT:</strong><br>${formatMedibotText(res.mensaje)}${doctorsHtml}`, type, true);
    }).fail(function(xhr) {
        $('#chat-messages .message-row:last').remove();
        addMessage(xhr.responseJSON?.message || 'No se pudo analizar el mensaje.', 'alert');
    }).always(function() {
        $('#enviar, .quick-option').prop('disabled', false);
        $('#mensaje').prop('disabled', false).focus();
    });
}

$(function() {
    $('#enviar').on('click', function() {
        sendMessage();
    });

    $('#mensaje').on('keydown', function(e) {
        if (e.key === 'Enter') sendMessage();
    });

    $('.quick-option').on('click', function() {
        sendMessage($(this).data('message'));
    });
});
</script>
</body>
</html>
