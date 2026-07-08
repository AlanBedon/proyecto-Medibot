<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MEDIBOT AI - Crear cuenta</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { margin: 0; min-height: 100vh; font-family: Inter, system-ui, sans-serif; background: linear-gradient(135deg, #e6f7f6, #f8fbfd); color: #102033; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .register-card { width: min(980px, 100%); background: white; border: 1px solid #dfe9ec; border-radius: 8px; box-shadow: 0 24px 60px rgba(16,32,51,.12); overflow: hidden; }
        .register-head { background: #073b4c; color: white; padding: 32px; display: flex; justify-content: space-between; gap: 24px; align-items: center; }
        .register-body { padding: 34px; }
        .form-control { border-radius: 8px; padding: 12px 14px; border-color: #d7e3e7; }
        .btn-register { background: #0f766e; color: white; border: 0; border-radius: 999px; padding: 13px 22px; font-weight: 800; }
        .btn-register:hover { background: #115e59; color: white; }
        .brand-mark { display: inline-flex; align-items: center; gap: .65rem; }
        .brand-mark img { width: 48px; height: 48px; border-radius: 14px; object-fit: cover; background: #fff; border: 1px solid rgba(255,255,255,.55); box-shadow: 0 12px 26px rgba(0,0,0,.16); }
        a { color: #0f766e; font-weight: 700; text-decoration: none; }
        @media (max-width: 720px) { .register-head { display: block; } }
    </style>
</head>
<body>
<div class="register-card">
    <div class="register-head">
        <div>
            <div class="brand-mark fw-bold fs-4">
                <img src="{{ asset('images/medibot-mascot.png') }}" alt="MEDIBOT AI">
                <span>MEDIBOT AI</span>
            </div>
            <h1 class="fw-bold mt-3 mb-1">Crear cuenta de paciente</h1>
            <p class="text-white-50 mb-0">Tus credenciales se almacenan protegidas con hash seguro.</p>
        </div>
        <a href="{{ route('login') }}" class="btn btn-light rounded-pill">Ya tengo cuenta</a>
    </div>
    <div class="register-body">
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Apellido</label>
                    <input type="text" name="apellido" class="form-control" value="{{ old('apellido') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Edad</label>
                    <input type="number" name="edad" class="form-control" value="{{ old('edad') }}" min="0" max="120">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Correo electronico</label>
                    <input type="email" name="correo" class="form-control" value="{{ old('correo') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Telefono</label>
                    <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Direccion</label>
                    <input type="text" name="direccion" class="form-control" value="{{ old('direccion') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Contrasena</label>
                    <input type="password" name="contrasena" class="form-control" required minlength="8">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Confirmar contrasena</label>
                    <input type="password" name="contrasena_confirmation" class="form-control" required minlength="8">
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
                <a href="{{ route('home') }}" class="text-muted"><i class="fa-solid fa-arrow-left"></i> Volver al inicio</a>
                <button class="btn btn-register"><i class="fa-solid fa-user-plus me-2"></i>Crear cuenta</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
