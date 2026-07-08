<h2>Recordatorio de cita</h2>
<p>Hola {{ $cita->paciente?->nombre }}.</p>
<p>Te recordamos que tienes una cita proximamente:</p>
<ul>
    <li>Doctor: {{ $cita->doctor?->nombre }}</li>
    <li>Fecha: {{ optional($cita->fecha)->format('Y-m-d') }}</li>
    <li>Hora: {{ substr($cita->hora, 0, 5) }}</li>
</ul>
<p>Gracias por usar MEDIBOT AI.</p>
