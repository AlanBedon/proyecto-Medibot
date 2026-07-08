@extends('layouts.app')

@section('title', 'Mi perfil')

@php
    $user = Auth::user();
    $roleData = [
        'paciente' => [
            'titulo' => 'Perfil del paciente',
            'imagen' => 'https://images.unsplash.com/photo-1550831107-1553da8c8464?auto=format&fit=crop&w=1200&q=80',
            'badge' => 'Paciente',
            'texto' => 'Mantén tus datos actualizados para recibir confirmaciones, certificados y seguimiento medico.',
        ],
        'doctor' => [
            'titulo' => 'Perfil medico',
            'imagen' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=1200&q=80',
            'badge' => 'Doctor',
            'texto' => 'Actualiza tu informacion profesional y protege el acceso a tus citas y pacientes.',
        ],
        'admin' => [
            'titulo' => 'Perfil administrador',
            'imagen' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1200&q=80',
            'badge' => 'Administrador',
            'texto' => 'Gestiona tu identidad de acceso para administrar agenda, usuarios, reportes e IA.',
        ],
    ][$user->rol] ?? [];
    $foto = $user->foto_perfil ? asset('storage/' . $user->foto_perfil) : null;
@endphp

@push('styles')
<style>
    .profile-hero {
        min-height: 230px;
        border-radius: 8px;
        overflow: hidden;
        color: white;
        background:
            linear-gradient(90deg, rgba(7, 59, 76, .94), rgba(15, 118, 110, .6)),
            url('{{ $roleData['imagen'] }}') center/cover;
        display: flex;
        align-items: end;
    }
    .profile-photo {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 16px 32px rgba(15, 23, 42, .22);
        background: #D8F3DC;
    }
    .profile-fallback {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        border: 4px solid #fff;
        background: linear-gradient(145deg, #2D6A4F, #40916C);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.1rem;
        font-weight: 800;
    }
</style>
@endpush

@section('content')
<div class="profile-hero mb-4">
    <div class="p-4 p-lg-5 w-100">
        <span class="badge text-bg-warning mb-3">{{ $roleData['badge'] }}</span>
        <h2 class="fw-bold mb-2">{{ $roleData['titulo'] }}</h2>
        <p class="text-white-50 mb-0">{{ $roleData['texto'] }}</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="row g-3">
    <div class="col-lg-4">
        <div class="module-card p-4 h-100">
            <div class="text-center">
                @if($foto)
                    <img src="{{ $foto }}" alt="Foto de perfil" class="profile-photo mb-3">
                @else
                    <div class="profile-fallback mx-auto mb-3">{{ substr($user->nombre, 0, 1) }}{{ substr($user->apellido, 0, 1) }}</div>
                @endif
                <h5 class="fw-bold mb-1">{{ $user->nombre }} {{ $user->apellido }}</h5>
                <p class="text-muted mb-3">{{ ucfirst($user->rol) }} · {{ $user->correo }}</p>
            </div>

            <form method="POST" action="{{ route('perfil.foto') }}" enctype="multipart/form-data">
                @csrf
                <label class="form-label fw-semibold">Foto de perfil</label>
                <input type="file" name="foto_perfil" class="form-control" accept="image/png,image/jpeg,image/webp" required>
                <button class="btn btn-outline-primary w-100 mt-3"><i class="fas fa-camera"></i> Actualizar foto</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="module-card p-4 mb-3">
            <h5 class="fw-bold mb-3">Datos personales</h5>
            <form method="POST" action="{{ route('perfil.update') }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre</label>
                        <input name="nombre" class="form-control" value="{{ old('nombre', $user->nombre) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Apellido</label>
                        <input name="apellido" class="form-control" value="{{ old('apellido', $user->apellido) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Edad</label>
                        <input type="number" name="edad" class="form-control" value="{{ old('edad', $user->edad) }}" min="0" max="120">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Correo</label>
                        <input type="email" name="correo" class="form-control" value="{{ old('correo', $user->correo) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Telefono</label>
                        <input name="telefono" class="form-control" value="{{ old('telefono', $user->telefono) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Direccion</label>
                        <input name="direccion" class="form-control" value="{{ old('direccion', $user->direccion) }}">
                    </div>
                </div>
                <button class="btn btn-primary mt-3"><i class="fas fa-save"></i> Guardar cambios</button>
            </form>
        </div>

        <div class="module-card p-4">
            <h5 class="fw-bold mb-3">Cambiar contrasena</h5>
            <form method="POST" action="{{ route('perfil.clave') }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Contrasena actual</label>
                        <input type="password" name="contrasena_actual" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nueva contrasena</label>
                        <input type="password" name="contrasena" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Confirmar contrasena</label>
                        <input type="password" name="contrasena_confirmation" class="form-control" required>
                    </div>
                </div>
                <button class="btn btn-outline-primary mt-3"><i class="fas fa-key"></i> Cambiar clave</button>
            </form>
        </div>
    </div>
</div>
@endsection
