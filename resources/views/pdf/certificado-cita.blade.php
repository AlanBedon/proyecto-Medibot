<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Certificado de Atencion</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #172033; margin: 0; background: #f3f7f6; }
        .page { padding: 34px; }
        .certificate { background: #fff; border: 2px solid #2D6A4F; padding: 34px; }
        .top { border-bottom: 4px solid #D8F3DC; padding-bottom: 18px; margin-bottom: 26px; }
        .brand { font-size: 26px; font-weight: 800; color: #2D6A4F; letter-spacing: .5px; }
        .subtitle { color: #607081; margin-top: 4px; }
        h1 { text-align: center; font-size: 25px; margin: 30px 0 8px; color: #073B4C; }
        .folio { text-align: center; color: #607081; margin-bottom: 28px; }
        .grid { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .grid td { padding: 12px; border: 1px solid #e2e8f0; vertical-align: top; }
        .label { font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; }
        .value { font-size: 14px; margin-top: 4px; font-weight: 700; }
        .section { margin-top: 22px; padding: 18px; border-left: 5px solid #40916C; background: #f8fafc; }
        .section h3 { margin: 0 0 8px; color: #1B4D3E; }
        .signature { margin-top: 46px; width: 45%; text-align: center; border-top: 1px solid #172033; padding-top: 8px; float: right; }
        .footer { clear: both; margin-top: 80px; color: #64748b; font-size: 11px; text-align: center; }
        .badge { display: inline-block; padding: 6px 10px; background: #D8F3DC; color: #1B4D3E; font-weight: 800; border-radius: 4px; }
        .clinical-image { margin-top: 12px; text-align: center; }
        .clinical-image img { max-width: 100%; max-height: 260px; border: 1px solid #dbe7ea; padding: 6px; background: #fff; }
        .clinical-image-caption { color: #64748b; font-size: 11px; margin-top: 6px; }
    </style>
</head>
<body>
@php
    $imagenCertificado = null;
    if ($cita->diagnostico?->imagen_path) {
        $rutaImagen = public_path('storage/' . $cita->diagnostico->imagen_path);
        if (file_exists($rutaImagen)) {
            $imagenCertificado = 'file:///' . str_replace('\\', '/', $rutaImagen);
        }
    }
@endphp
<div class="page">
    <div class="certificate">
        <div class="top">
            <div class="brand">MEDIBOT AI</div>
            <div class="subtitle">Sistema inteligente de citas y atencion medica</div>
        </div>

        <h1>Certificado de Atencion Medica</h1>
        <div class="folio">Folio #{{ str_pad($cita->idCita, 6, '0', STR_PAD_LEFT) }} · Emitido el {{ now()->format('Y-m-d H:i') }}</div>

        <table class="grid">
            <tr>
                <td><div class="label">Paciente</div><div class="value">{{ $cita->paciente?->nombre }} {{ $cita->paciente?->apellido }}</div></td>
                <td><div class="label">Correo</div><div class="value">{{ $cita->paciente?->correo }}</div></td>
            </tr>
            <tr>
                <td><div class="label">Doctor</div><div class="value">{{ $cita->doctor?->nombre }}</div></td>
                <td><div class="label">Especialidad</div><div class="value">{{ $cita->doctor?->especialidad?->nombre }}</div></td>
            </tr>
            <tr>
                <td><div class="label">Fecha y hora</div><div class="value">{{ optional($cita->fecha)->format('Y-m-d') }} · {{ substr($cita->hora, 0, 5) }}</div></td>
                <td><div class="label">Estado</div><div class="value"><span class="badge">{{ $cita->estado }}</span></div></td>
            </tr>
        </table>

        <div class="section">
            <h3>Sintomas registrados</h3>
            <div>{{ $cita->diagnostico?->sintomas ?? 'Sin sintomas registrados.' }}</div>
        </div>

        @if($imagenCertificado)
            <div class="section">
                <h3>Imagen enviada por el paciente</h3>
                <div class="clinical-image">
                    <img src="{{ $imagenCertificado }}" alt="Imagen medica enviada por el paciente">
                    <div class="clinical-image-caption">Imagen adjunta al diagnostico mediante Vision IA / escaner medico.</div>
                </div>
            </div>
        @elseif($cita->diagnostico?->imagen_path)
            <div class="section">
                <h3>Imagen enviada por el paciente</h3>
                <div>No se pudo incrustar la imagen en el PDF. Archivo registrado: {{ $cita->diagnostico->imagen_path }}</div>
            </div>
        @endif

        <div class="section">
            <h3>Diagnostico del paciente</h3>
            <div>{{ $cita->diagnostico?->diagnosticoClinico ?? 'Pendiente de diagnostico.' }}</div>
        </div>

        <div class="section">
            <h3>Tratamiento e indicaciones</h3>
            <div>{{ $cita->diagnostico?->resultado ?? 'Pendiente de diagnostico.' }}</div>
            <p><strong>Nivel de urgencia:</strong> {{ $cita->diagnostico?->nivelUrgencia ?? 'NORMAL' }}</p>
        </div>

        <div class="signature">
            Firma y sello autorizado
        </div>

        <div class="footer">
            Este documento fue generado automaticamente por MEDIBOT AI para fines administrativos y de constancia.
        </div>
    </div>
</div>
</body>
</html>
