<h2>Tu cita fue registrada</h2>
<p>Hola {{ $cita->paciente?->nombre }}.</p>
<p>Tu cita en MEDIBOT AI quedo registrada con estos datos:</p>
<ul>
    <li>Doctor: {{ $cita->doctor?->nombre }}</li>
    <li>Especialidad: {{ $cita->doctor?->especialidad?->nombre ?? 'General' }}</li>
    <li>Fecha: {{ optional($cita->fecha)->format('Y-m-d') }}</li>
    <li>Hora: {{ substr($cita->hora, 0, 5) }}</li>
    <li>Estado: {{ $cita->estado }}</li>
</ul>
<p>Si tus sintomas empeoran o son de emergencia, acude a urgencias inmediatamente.</p>
