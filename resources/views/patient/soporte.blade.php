@extends('layouts.app')

@section('title', 'Soporte')

@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="module-card p-4 h-100">
            <h3 class="fw-bold">Soporte y canales de ayuda</h3>
            <p class="text-muted">Informacion para pacientes y uso seguro de la plataforma.</p>
            <div class="soft-panel p-3 mb-3"><strong>Emergencias:</strong> llama al 911 o acude al centro medico mas cercano.</div>
            <div class="soft-panel p-3 mb-3"><strong>Soporte sistema:</strong> soporte@medibot.test</div>
            <div class="soft-panel p-3"><strong>Horario:</strong> lunes a viernes, 08:00 a 17:00.</div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="module-card p-4 h-100">
            <h5 class="fw-bold">Recomendaciones</h5>
            <ul class="text-muted">
                <li>No ignores alertas de emergencia.</li>
                <li>Actualiza tus datos de contacto.</li>
                <li>Cancela citas si no puedes asistir.</li>
                <li>Describe sintomas con claridad al agente IA.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
