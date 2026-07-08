<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Citas</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #172033; margin: 0; }
        .header { background: #073B4C; color: white; padding: 24px 30px; }
        .brand { font-size: 24px; font-weight: 800; }
        .meta { color: #cbd5e1; margin-top: 4px; }
        .content { padding: 26px 30px; }
        .cards { width: 100%; border-collapse: separate; border-spacing: 10px; margin-bottom: 20px; }
        .card { background: #F4F6F9; border-left: 5px solid #2D6A4F; padding: 12px; }
        .card-title { color: #64748b; font-size: 11px; text-transform: uppercase; font-weight: 800; }
        .card-number { font-size: 24px; font-weight: 800; color: #073B4C; }
        table.report { width: 100%; border-collapse: collapse; font-size: 11px; }
        table.report th { background: #D8F3DC; color: #1B4D3E; padding: 9px; text-align: left; }
        table.report td { border-bottom: 1px solid #e2e8f0; padding: 8px; vertical-align: top; }
        .badge { padding: 4px 7px; background: #e2e8f0; border-radius: 4px; font-weight: 700; }
        .footer { padding: 12px 30px; color: #64748b; font-size: 10px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">MEDIBOT AI · Reporte de citas</div>
        <div class="meta">Generado el {{ $fechaGeneracion->format('Y-m-d H:i') }} · Total de registros: {{ $citas->count() }}</div>
    </div>

    <div class="content">
        <table class="cards">
            <tr>
                @foreach(['Pendiente', 'Confirmada', 'Cancelada', 'Atendida'] as $estado)
                    <td class="card">
                        <div class="card-title">{{ $estado }}</div>
                        <div class="card-number">{{ $citasPorEstado[$estado] ?? 0 }}</div>
                    </td>
                @endforeach
            </tr>
        </table>

        <table class="report">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Paciente</th>
                    <th>Doctor</th>
                    <th>Especialidad</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Imagen</th>
                    <th>Diagnostico</th>
                </tr>
            </thead>
            <tbody>
                @foreach($citas as $cita)
                    <tr>
                        <td>#{{ $cita->idCita }}</td>
                        <td>{{ $cita->paciente?->nombre }} {{ $cita->paciente?->apellido }}</td>
                        <td>{{ $cita->doctor?->nombre }}</td>
                        <td>{{ $cita->doctor?->especialidad?->nombre }}</td>
                        <td>{{ optional($cita->fecha)->format('Y-m-d') }} {{ substr($cita->hora, 0, 5) }}</td>
                        <td><span class="badge">{{ $cita->estado }}</span></td>
                        <td>{{ $cita->diagnostico?->imagen_path ? 'Si' : 'No' }}</td>
                        <td>{{ $cita->diagnostico?->diagnosticoClinico ? Str::limit($cita->diagnostico->diagnosticoClinico, 120) : ($cita->diagnostico?->resultado ? Str::limit($cita->diagnostico->resultado, 120) : 'Pendiente') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">MEDIBOT AI · Documento generado automaticamente</div>
</body>
</html>
