<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MEDIBOT AI - @yield('title', 'Sistema de Citas Médicas')</title>
    <!-- Google Fonts + Bootstrap 5 + Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #2D6A4F;
            --primary-dark: #1B4D3E;
            --secondary: #40916C;
            --info: #0E7490;
            --warning: #F59E0B;
            --accent: #D8F3DC;
            --gray-bg: #EEF3F7;
            --surface: #FFFFFF;
            --line: #DDE7EE;
            --muted: #64748B;
            --ink: #102033;
            --card-shadow: 0 18px 44px -28px rgba(15, 23, 42, 0.45);
            --transition: all 0.2s ease;
        }
        * { font-family: 'Inter', sans-serif; }
        body {
            background:
                linear-gradient(180deg, #F8FBFC 0, var(--gray-bg) 360px),
                var(--gray-bg);
            color: var(--ink);
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: white !important;
            border-bottom: 1px solid var(--line);
            box-shadow: 0 10px 28px -28px rgba(15,23,42,.45);
            padding: 0.78rem 1rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary);
            text-decoration: none;
        }
        .navbar-brand .brand-logo {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            object-fit: cover;
            background: #fff;
            border: 1px solid #dcebe6;
            box-shadow: 0 10px 24px -18px rgba(15, 23, 42, .6);
        }
        .navbar-brand .brand-text {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .sidebar {
            background: rgba(255, 255, 255, .96);
            border-right: 1px solid var(--line);
            min-height: calc(100vh - 66px);
            transition: var(--transition);
            position: sticky;
            top: 66px;
            align-self: flex-start;
            box-shadow: 12px 0 36px -34px rgba(15, 23, 42, .45);
        }
        .sidebar .nav-link {
            color: #334155;
            font-weight: 700;
            padding: 0.78rem 0.9rem;
            margin: 0.16rem 0;
            border-radius: 8px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            min-height: 46px;
        }
        .sidebar .nav-link i {
            width: 24px;
            margin-right: 12px;
            color: #94a3b8;
            transition: var(--transition);
        }
        .sidebar .nav-link:hover {
            background: #EEF6F4;
            color: var(--primary);
        }
        .sidebar .nav-link:hover i {
            color: var(--primary);
        }
        .sidebar .nav-link.active {
            background: #DDF5E6;
            color: var(--primary-dark);
            box-shadow: inset 3px 0 0 var(--primary);
        }
        .sidebar .nav-link.active i {
            color: var(--primary);
        }
        .user-card {
            text-align: center;
            padding: 1.5rem 1rem;
            border-bottom: 1px solid #eef2f6;
            margin-bottom: 1rem;
        }
        .avatar-circle {
            width: 70px;
            height: 70px;
            background: linear-gradient(145deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            color: white;
            font-size: 1.8rem;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(45,106,79,0.2);
        }
        .avatar-circle img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }
        .user-name {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0;
        }
        .user-role {
            font-size: 0.8rem;
            color: #6c757d;
            text-transform: capitalize;
        }
        .stat-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            height: 100%;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 24px 44px -30px rgba(15,23,42,.5);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            background: var(--accent);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.5rem;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: #1e293b;
            line-height: 1.2;
        }
        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: 999px;
            padding: 11px 24px;
            font-weight: 800;
            transition: var(--transition);
        }
        .btn {
            border-radius: 999px;
            font-weight: 750;
        }
        .btn-sm {
            padding: .38rem .62rem;
        }
        .btn-icon {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-radius: 8px;
        }
        .module-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: var(--card-shadow);
        }
        .soft-panel {
            border-radius: 8px;
            border: 1px solid #e6edf1;
            background: #fff;
        }
        .hero-panel {
            border-radius: 8px;
            background: linear-gradient(135deg, #073B4C 0%, #0F766E 62%, #0E7490 100%);
            color: white;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }
        .page-header {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: var(--card-shadow);
            padding: 1.45rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .page-kicker {
            color: var(--primary);
            font-size: .72rem;
            font-weight: 900;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: .3rem;
        }
        .page-title {
            font-size: clamp(1.45rem, 2vw, 2rem);
            font-weight: 850;
            margin: 0;
            letter-spacing: 0;
        }
        .page-subtitle {
            color: var(--muted);
            margin: .35rem 0 0;
            max-width: 740px;
        }
        .data-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }
        .data-card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--line);
            background: #FBFDFE;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .data-card-title {
            font-size: 1rem;
            font-weight: 850;
            margin: 0;
        }
        .table {
            --bs-table-color: #263445;
            margin-bottom: 0;
        }
        .table thead th {
            background: #F4F8FA !important;
            color: #0F2737;
            font-size: .76rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            font-weight: 850;
            border-bottom: 1px solid var(--line);
            padding: .92rem 1rem;
            white-space: nowrap;
        }
        .table tbody td {
            padding: .92rem 1rem;
            border-color: #E7EEF3;
            vertical-align: middle;
        }
        .table tbody tr:hover {
            background: #F8FBFC;
        }
        .entity-cell {
            display: flex;
            align-items: center;
            gap: .75rem;
        }
        .entity-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #E6F4EC;
            color: var(--primary-dark);
            font-weight: 850;
            flex: 0 0 auto;
        }
        .entity-title {
            font-weight: 850;
            color: #182536;
        }
        .entity-subtitle {
            color: var(--muted);
            font-size: .86rem;
        }
        .empty-state {
            padding: 2rem;
            text-align: center;
            color: var(--muted);
        }
        .content-shell {
            max-width: 1220px;
            margin: 0 auto;
        }
        .nav-section-label {
            font-size: 0.68rem;
            font-weight: 800;
            color: #8EA0B4;
            text-transform: uppercase;
            margin: 1rem 0 .35rem;
            padding: 0 .9rem;
        }
        .nav-link.featured {
            background: #E0F2FE;
            color: #075985;
        }
        .nav-link.featured i { color: #0E7490; }
        .nav-mini-badge {
            margin-left: auto;
            font-size: .65rem;
            border-radius: 999px;
            padding: .16rem .45rem;
            background: #fef3c7;
            color: #92400e;
        }
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(45,106,79,0.3);
        }
        footer {
            background: rgba(255,255,255,.92);
            border-top: 1px solid var(--line);
            padding: 1.2rem 0;
            text-align: center;
            color: #6c757d;
            font-size: 0.85rem;
        }
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -280px;
                top: 70px;
                z-index: 1040;
                transition: 0.3s;
            }
            .sidebar.show {
                left: 0;
            }
            .page-header {
                align-items: stretch;
                flex-direction: column;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <img class="brand-logo" src="{{ asset('images/medibot-mascot.png') }}" alt="MEDIBOT AI">
            <span class="brand-text">MEDIBOT AI</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="avatar-circle" style="width: 38px; height: 38px; font-size: 1rem; margin-right: 8px;">
                                @if(Auth::user()->foto_perfil)
                                    <img src="{{ asset('storage/' . Auth::user()->foto_perfil) }}" alt="Perfil">
                                @else
                                    {{ substr(Auth::user()->nombre, 0, 1) }}{{ substr(Auth::user()->apellido, 0, 1) }}
                                @endif
                            </div>
                            <span>{{ Auth::user()->nombre }} <small class="text-muted">({{ Auth::user()->rol }})</small></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li><a class="dropdown-item" href="{{ route('perfil') }}"><i class="fas fa-user-circle"></i> Mi perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="{{ route('logout') }}"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a></li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        @auth
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar px-0" id="sidebar">
                <div class="user-card">
                    <div class="avatar-circle">
                        @if(Auth::user()->foto_perfil)
                            <img src="{{ asset('storage/' . Auth::user()->foto_perfil) }}" alt="Perfil">
                        @else
                            {{ substr(Auth::user()->nombre, 0, 1) }}{{ substr(Auth::user()->apellido, 0, 1) }}
                        @endif
                    </div>
                    <div class="user-name">{{ Auth::user()->nombre }} {{ Auth::user()->apellido }}</div>
                    <div class="user-role">{{ ucfirst(Auth::user()->rol) }}</div>
                </div>
                <nav class="nav flex-column px-3">
                    @if(Auth::user()->isPaciente())
                        <div class="nav-section-label">Paciente</div>
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-chart-line"></i> Resumen
                        </a>
                        <a class="nav-link featured {{ request()->routeIs('ia.workspace') || request()->routeIs('chat') ? 'active' : '' }}" href="{{ route('ia.workspace') }}">
                            <i class="fas fa-wand-magic-sparkles"></i> Trabajar con IA <span class="nav-mini-badge">Nuevo</span>
                        </a>
                        <a class="nav-link {{ request()->routeIs('chat') ? 'active' : '' }}" href="{{ route('chat') }}">
                            <i class="fas fa-comment-medical"></i> Chat medico
                        </a>
                        <a class="nav-link {{ request()->routeIs('mis-citas') ? 'active' : '' }}" href="{{ route('mis-citas') }}">
                            <i class="fas fa-calendar-alt"></i> Mis citas
                        </a>
                        <a class="nav-link {{ request()->routeIs('historial') ? 'active' : '' }}" href="{{ route('historial') }}">
                            <i class="fas fa-file-medical"></i> Historial
                        </a>
                        <div class="nav-section-label">Cuenta</div>
                        <a class="nav-link {{ request()->routeIs('perfil') ? 'active' : '' }}" href="{{ route('perfil') }}">
                            <i class="fas fa-user-gear"></i> Mi perfil
                        </a>
                        <a class="nav-link {{ request()->routeIs('soporte') ? 'active' : '' }}" href="{{ route('soporte') }}">
                            <i class="fas fa-headset"></i> Soporte
                        </a>
                    @endif
                    @if(Auth::user()->isDoctor())
                        <div class="nav-section-label">Doctor</div>
                        <a class="nav-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}" href="{{ route('doctor.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i> Panel Doctor
                        </a>
                        <a class="nav-link {{ request()->routeIs('doctor.citas') ? 'active' : '' }}" href="{{ route('doctor.citas') }}">
                            <i class="fas fa-calendar-check"></i> Mis Citas
                        </a>
                        <a class="nav-link {{ request()->routeIs('doctor.pacientes') ? 'active' : '' }}" href="{{ route('doctor.pacientes') }}">
                            <i class="fas fa-users"></i> Mis Pacientes
                        </a>
                        <div class="nav-section-label">Cuenta</div>
                        <a class="nav-link {{ request()->routeIs('perfil') ? 'active' : '' }}" href="{{ route('perfil') }}">
                            <i class="fas fa-user-gear"></i> Mi perfil
                        </a>
                    @endif
                    @if(Auth::user()->isAdmin())
                        <div class="nav-section-label">Administracion</div>
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-chart-pie"></i> Centro de control
                        </a>
                        <a class="nav-link featured {{ request()->routeIs('admin.ia') ? 'active' : '' }}" href="{{ route('admin.ia') }}">
                            <i class="fas fa-brain"></i> Trabajar con IA <span class="nav-mini-badge">Lab</span>
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.pacientes') ? 'active' : '' }}" href="{{ route('admin.pacientes') }}">
                            <i class="fas fa-users"></i> Pacientes
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.administradores') ? 'active' : '' }}" href="{{ route('admin.administradores') }}">
                            <i class="fas fa-user-shield"></i> Administradores
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.doctores') ? 'active' : '' }}" href="{{ route('admin.doctores') }}">
                            <i class="fas fa-user-md"></i> Doctores
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.citas') ? 'active' : '' }}" href="{{ route('admin.citas') }}">
                            <i class="fas fa-calendar-alt"></i> Citas
                        </a>
                        <div class="nav-section-label">Gestion</div>
                        <a class="nav-link {{ request()->routeIs('admin.reportes') ? 'active' : '' }}" href="{{ route('admin.reportes') }}">
                            <i class="fas fa-chart-column"></i> Reportes
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.seguridad') ? 'active' : '' }}" href="{{ route('admin.seguridad') }}">
                            <i class="fas fa-shield-halved"></i> Seguridad
                        </a>
                        <div class="nav-section-label">Cuenta</div>
                        <a class="nav-link {{ request()->routeIs('perfil') ? 'active' : '' }}" href="{{ route('perfil') }}">
                            <i class="fas fa-user-gear"></i> Mi perfil
                        </a>
                    @endif
                </nav>
            </div>
            <div class="col-md-9 col-lg-10 ms-auto px-4 py-4">
                <main class="content-shell">
                    @yield('content')
                </main>
            </div>
        @else
            <div class="col-12">
                @yield('content')
            </div>
        @endauth
    </div>
</div>

<footer>
    <div class="container">
        <span>&copy; {{ date('Y') }} MEDIBOT AI – Tecnología médica inteligente. Todos los derechos reservados.</span>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle sidebar en móvil (opcional)
    document.querySelector('.navbar-toggler')?.addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('show');
    });
</script>
@stack('scripts')
</body>
</html>
