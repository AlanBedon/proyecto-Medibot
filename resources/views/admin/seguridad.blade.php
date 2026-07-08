@extends('layouts.app')

@section('title', 'Seguridad')

@section('content')
<div class="module-card p-4">
    <h3 class="fw-bold mb-1">Seguridad y acceso</h3>
    <p class="text-muted">Resumen de politicas actuales del sistema.</p>
    <div class="row g-3 mt-2">
        <div class="col-md-4"><div class="soft-panel p-3 h-100"><i class="fas fa-lock text-success fs-4 mb-2"></i><h6 class="fw-bold">Claves cifradas</h6><p class="text-muted mb-0">Usuarios creados desde CRUD guardan contrasena con Hash::make.</p></div></div>
        <div class="col-md-4"><div class="soft-panel p-3 h-100"><i class="fas fa-user-shield text-primary fs-4 mb-2"></i><h6 class="fw-bold">Roles</h6><p class="text-muted mb-0">Paciente, doctor y admin tienen menus separados.</p></div></div>
        <div class="col-md-4"><div class="soft-panel p-3 h-100"><i class="fas fa-clipboard-list text-warning fs-4 mb-2"></i><h6 class="fw-bold">Auditoria</h6><p class="text-muted mb-0">Siguiente mejora recomendada: log de acciones administrativas.</p></div></div>
    </div>
</div>
@endsection
