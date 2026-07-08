<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MEDIBOT AI - Citas medicas inteligentes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --ink: #102033;
            --muted: #607086;
            --primary: #0f766e;
            --primary-2: #0891b2;
            --accent: #f59e0b;
            --surface: #ffffff;
            --soft: #eef8f7;
        }
        * { box-sizing: border-box; letter-spacing: 0; }
        body { margin: 0; font-family: Inter, system-ui, sans-serif; color: var(--ink); background: #f6fafb; }
        .topbar { background: #073b4c; color: #dff7fb; font-size: .9rem; }
        .nav-shell { background: rgba(255,255,255,.95); backdrop-filter: blur(12px); border-bottom: 1px solid #e3edf0; }
        .brand { display: inline-flex; align-items: center; gap: .65rem; font-weight: 800; color: var(--primary); text-decoration: none; font-size: 1.35rem; }
        .brand img { width: 44px; height: 44px; border-radius: 13px; object-fit: cover; background: #fff; border: 1px solid #dcebe6; box-shadow: 0 10px 24px -18px rgba(15, 23, 42, .6); }
        .hero {
            min-height: calc(100vh - 112px);
            background:
                linear-gradient(90deg, rgba(7,59,76,.94) 0%, rgba(7,59,76,.78) 45%, rgba(7,59,76,.25) 100%),
                url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1800&q=85') center/cover;
            color: white;
            display: flex;
            align-items: center;
            position: relative;
        }
        .hero-inner { max-width: 1180px; margin: 0 auto; padding: 72px 20px; width: 100%; }
        .hero h1 { font-size: clamp(2.3rem, 5vw, 5rem); line-height: .98; font-weight: 800; max-width: 760px; }
        .hero p { max-width: 680px; color: #d9f3f7; font-size: 1.08rem; }
        .quick-actions { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; max-width: 840px; margin-top: 28px; }
        .action-tile {
            display: flex; align-items: center; gap: 14px; padding: 16px; border-radius: 8px;
            background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.24);
            color: white; text-decoration: none; min-height: 88px;
        }
        .action-tile i { font-size: 1.5rem; color: #8be4df; }
        .action-tile strong { display: block; }
        .section { padding: 64px 20px; }
        .section-inner { max-width: 1180px; margin: 0 auto; }
        .flow-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
        .flow-step { background: var(--surface); border: 1px solid #e4edf0; border-radius: 8px; padding: 22px; box-shadow: 0 12px 30px rgba(15, 32, 51, .07); }
        .flow-step i { color: var(--primary); font-size: 1.6rem; margin-bottom: 16px; }
        .access-band { background: #073b4c; color: white; }
        .access-card { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.16); border-radius: 8px; padding: 24px; height: 100%; }
        .btn-med { background: var(--accent); border: 0; color: #1f2937; font-weight: 800; border-radius: 999px; padding: 12px 22px; }
        .btn-outline-med { border: 1px solid rgba(255,255,255,.55); color: white; border-radius: 999px; padding: 12px 22px; font-weight: 700; }
        .btn-outline-med:hover { background: white; color: #073b4c; }
        .emergency { background: #fff7ed; border-top: 1px solid #fed7aa; border-bottom: 1px solid #fed7aa; color: #7c2d12; }
        @media (max-width: 900px) {
            .quick-actions, .flow-grid { grid-template-columns: 1fr; }
            .hero { min-height: auto; }
        }
    </style>
</head>
<body>
    <div class="topbar py-2">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span><i class="fa-solid fa-triangle-exclamation me-2"></i>En emergencia llama al 911 o acude al centro medico mas cercano.</span>
            <span><i class="fa-solid fa-phone me-2"></i>Canal de soporte: 140</span>
        </div>
    </div>

    <nav class="nav-shell">
        <div class="container py-3 d-flex justify-content-between align-items-center">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('images/medibot-mascot.png') }}" alt="MEDIBOT AI">
                <span>MEDIBOT AI</span>
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-pill">Ingresar</a>
                <a href="{{ route('register') }}" class="btn btn-success rounded-pill">Crear cuenta</a>
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="hero-inner">
            <span class="badge text-bg-light mb-3">Sistema inteligente de citas medicas</span>
            <h1>Organiza tu cita medica aqui</h1>
            <p class="mt-3">MEDIBOT AI combina un agente virtual, deteccion de urgencias y agenda visual para que pacientes y administradores trabajen con menos friccion.</p>
            <div class="d-flex flex-wrap gap-3 mt-4">
                <a href="{{ route('login') }}" class="btn btn-med"><i class="fa-solid fa-calendar-check me-2"></i>Agendar cita</a>
                <a href="{{ route('register') }}" class="btn btn-outline-med"><i class="fa-solid fa-user-plus me-2"></i>Registrarme como paciente</a>
            </div>
            <div class="quick-actions">
                <a class="action-tile" href="{{ route('chat.public') }}">
                    <i class="fa-brands fa-rocketchat"></i>
                    <span><strong>Chat medico</strong><small>Describe sintomas y recibe orientacion.</small></span>
                </a>
                <a class="action-tile" href="{{ route('login') }}">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span><strong>Agenda visual</strong><small>Selecciona doctor, fecha y hora.</small></span>
                </a>
                <a class="action-tile" href="{{ route('login') }}">
                    <i class="fa-solid fa-lock"></i>
                    <span><strong>Acceso seguro</strong><small>Credenciales protegidas con hash.</small></span>
                </a>
            </div>
        </div>
    </header>

    <section class="section">
        <div class="section-inner">
            <div class="mb-4">
                <h2 class="fw-bold">Como funciona</h2>
                <p class="text-muted mb-0">Un flujo simple para pacientes, con control operativo para administracion.</p>
            </div>
            <div class="flow-grid">
                <div class="flow-step"><i class="fa-solid fa-right-to-bracket"></i><h5>1. Ingresa</h5><p class="text-muted mb-0">Accede con tu correo y clave cifrada.</p></div>
                <div class="flow-step"><i class="fa-solid fa-comment-medical"></i><h5>2. Describe sintomas</h5><p class="text-muted mb-0">El bot sugiere especialidad y prioridad.</p></div>
                <div class="flow-step"><i class="fa-solid fa-user-doctor"></i><h5>3. Elige medico</h5><p class="text-muted mb-0">Consulta horarios reales sin doble reserva.</p></div>
                <div class="flow-step"><i class="fa-solid fa-envelope-circle-check"></i><h5>4. Recibe confirmacion</h5><p class="text-muted mb-0">La cita queda registrada y notificada.</p></div>
            </div>
        </div>
    </section>

    <section class="section access-band">
        <div class="section-inner">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="access-card">
                        <h3><i class="fa-solid fa-hospital-user me-2"></i>Pacientes</h3>
                        <p class="text-white-50">Agenda, consulta y cancela tus citas desde un panel responsivo.</p>
                        <a href="{{ route('login') }}" class="btn btn-med">Entrar como paciente</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="access-card">
                        <h3><i class="fa-solid fa-user-shield me-2"></i>Administracion</h3>
                        <p class="text-white-50">Gestiona pacientes, doctores, citas, reportes y disponibilidad.</p>
                        <a href="{{ route('login') }}" class="btn btn-outline-med">Entrar como admin</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="emergency py-3 text-center">
        <strong>Nota:</strong> MEDIBOT AI no reemplaza una atencion medica presencial. Si hay dolor de pecho, desmayo, dificultad respiratoria o sangrado intenso, busca urgencias.
    </section>
</body>
</html>
