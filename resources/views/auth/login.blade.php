<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MEDIBOT AI - Iniciar sesion</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { min-height: 100vh; margin: 0; font-family: Inter, system-ui, sans-serif; background: #eef6f8; color: #102033; }
        .auth-wrap { min-height: 100vh; display: grid; grid-template-columns: 1.05fr .95fr; }
        .auth-visual {
            background:
                linear-gradient(180deg, rgba(7,59,76,.88), rgba(7,59,76,.9)),
                url('https://images.unsplash.com/photo-1550831107-1553da8c8464?auto=format&fit=crop&w=1300&q=85') center/cover;
            color: white; padding: 56px; display: flex; flex-direction: column; justify-content: space-between;
        }
        .brand { display: inline-flex; align-items: center; gap: .65rem; font-size: 1.4rem; font-weight: 800; }
        .brand-logo { width: 48px; height: 48px; border-radius: 14px; object-fit: cover; background: #fff; border: 1px solid rgba(255,255,255,.55); box-shadow: 0 12px 26px rgba(0,0,0,.16); }
        .auth-visual h1 { font-size: clamp(2rem, 4vw, 4rem); line-height: 1; font-weight: 800; max-width: 640px; }
        .feature-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .feature { border: 1px solid rgba(255,255,255,.18); background: rgba(255,255,255,.09); border-radius: 8px; padding: 16px; }
        .auth-panel { display: flex; align-items: center; justify-content: center; padding: 32px; }
        .login-card { background: white; border: 1px solid #dfe9ec; border-radius: 8px; width: min(480px, 100%); padding: 34px; box-shadow: 0 24px 60px rgba(16,32,51,.13); }
        .form-control { border-radius: 8px; padding: 12px 14px; border-color: #d7e3e7; }
        .btn-login { background: #0f766e; border: 0; color: white; width: 100%; padding: 13px; border-radius: 999px; font-weight: 800; }
        .btn-login:hover { background: #115e59; color: white; }
        a { color: #0f766e; font-weight: 700; text-decoration: none; }
        @media (max-width: 980px) {
            .auth-wrap { grid-template-columns: 1fr; }
            .auth-visual { min-height: 360px; padding: 32px; }
            .feature-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="auth-wrap">
    <section class="auth-visual">
        <div class="brand">
            <img class="brand-logo" src="{{ asset('images/medibot-mascot.png') }}" alt="MEDIBOT AI">
            <span>MEDIBOT AI</span>
        </div>
        <div>
            <span class="badge text-bg-warning mb-3">Portal medico inteligente</span>
            <h1>Acceso seguro a MEDIBOT AI</h1>
            <p class="text-white-50 mt-3 mb-0">Ingresa con tu correo registrado. El sistema detecta automaticamente tu perfil y te lleva al panel correspondiente.</p>
        </div>
        <div class="feature-row">
            <div class="feature"><i class="fa-solid fa-lock mb-2"></i><strong class="d-block">Claves cifradas</strong><small class="text-white-50">Laravel Hash</small></div>
            <div class="feature"><i class="fa-solid fa-calendar-check mb-2"></i><strong class="d-block">Citas reales</strong><small class="text-white-50">Sin doble reserva</small></div>
            <div class="feature"><i class="fa-solid fa-triangle-exclamation mb-2"></i><strong class="d-block">Urgencias</strong><small class="text-white-50">Alertas inmediatas</small></div>
        </div>
    </section>

    <section class="auth-panel">
        <div class="login-card">
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-1">Iniciar sesion</h2>
                <p class="text-muted mb-0">Usa tu correo y contrasena registrados.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Correo electronico</label>
                    <input type="email" name="correo" class="form-control" value="{{ old('correo') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Contrasena</label>
                    <div class="input-group">
                        <input type="password" name="contrasena" id="password" class="form-control" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>
                <button type="submit" class="btn btn-login"><i class="fa-solid fa-right-to-bracket me-2"></i>Ingresar</button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <span class="text-muted">No tienes cuenta?</span> <a href="{{ route('register') }}">Crear cuenta de paciente</a>
                <div class="mt-2"><a href="{{ route('home') }}" class="text-muted fw-semibold"><i class="fa-solid fa-arrow-left"></i> Volver al inicio</a></div>
            </div>
        </div>
    </section>
</div>
<script>
document.querySelector('#togglePassword').addEventListener('click', function () {
    const input = document.querySelector('#password');
    input.type = input.type === 'password' ? 'text' : 'password';
    this.querySelector('i').classList.toggle('fa-eye-slash');
});
</script>
</body>
</html>
