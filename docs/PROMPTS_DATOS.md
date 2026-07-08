# Datos de entrada y salida de prompts

Esta guia sirve para explicar como MEDIBOT AI usa datos de la base antes de llamar a la IA.

## Flujo general

```txt
Base de datos -> Controlador Laravel -> MedibotAiService -> Microservicio IA -> Groq/Groq Vision -> Respuesta
```

La IA no consulta la base directamente. Laravel consulta datos puntuales con Eloquent, arma un arreglo o texto controlado y lo manda como prompt.

## Admin: analisis operativo

Origen:

```txt
app/Http/Controllers/AdminController.php
metodo datosAdministrativosIa()
```

Entrada tomada de base de datos:

- `citas_por_estado`
- `diagnosticos_por_nivel`
- `especialidades_mas_demandadas`
- `citas_proximas`
- `citas_vencidas_sin_atender`
- `citas_atendidas_mes`
- `doctores_con_mas_citas_pendientes`
- `pacientes_totales`
- `citas_con_imagen_ia`
- `doctores_totales`
- `especialidades_totales`

Prompt:

```txt
app/Services/MedibotAiService.php
generarAnalisisAdministrativoEstructurado()
```

Salida esperada:

```json
{
  "resumen": "texto breve",
  "alerta": "alerta critica o estado normal",
  "acciones": ["accion 1", "accion 2", "accion 3", "accion 4"],
  "oportunidades": ["mejora 1", "mejora 2", "mejora 3"]
}
```

## Doctor: borrador de diagnostico

Origen:

```txt
app/Http/Controllers/DoctorController.php
metodo borradorAtencion()
```

Entrada tomada de base de datos:

- Nombre del doctor.
- Especialidad.
- Paciente.
- Edad.
- Fecha de cita.
- Sintomas registrados.
- Diagnostico previo si existe.
- Nivel de urgencia previo.

Prompt:

```txt
app/Services/MedibotAiService.php
generarBorradorAtencionMedica()
```

Salida esperada:

```json
{
  "diagnostico": "orientacion clinica editable",
  "informe": "resumen profesional para el doctor",
  "nivelUrgencia": "NORMAL | MEDIO | GRAVE"
}
```

## Paciente: chat y agendamiento

Origen:

```txt
app/Http/Controllers/ChatController.php
app/Http/Controllers/Api/AiAppointmentController.php
```

Entrada:

- Mensaje del paciente.
- Contexto de conversacion.
- Especialidad detectada por reglas.
- Nivel de urgencia detectado.
- Doctores disponibles por especialidad.
- Horarios disponibles.

Prompt:

```txt
app/Services/MedibotAiService.php
generarRespuestaAgendamientoIa()
```

El metodo primero intenta usar el microservicio con Groq. Si falla, usa respuesta local.

Salida:

- Mensaje explicativo.
- Prioridad.
- Especialidad sugerida.
- Lista de doctores.
- Horarios sugeridos.
- Diagnostico temporal.

## Imagenes

Origen:

```txt
app/Http/Controllers/Api/AiAppointmentController.php
metodo escaner()
```

Entrada:

- Imagen subida por el paciente.
- Descripcion opcional.
- Fecha deseada opcional.

Prompt:

```txt
app/Services/MedibotAiService.php
analizarImagenMedica()
```

Salida esperada:

```json
{
  "resumen": "que se observa",
  "posible_orientacion": "orientacion no definitiva",
  "especialidad": "especialidad sugerida",
  "prioridad": "NORMAL | MEDIO | GRAVE",
  "recomendaciones": "texto",
  "antes_de_la_cita": "texto",
  "proceso_agendamiento": "texto",
  "senales_alarma": "texto"
}
```

## Microservicio

Archivo:

```txt
microservices/ai-service/public/index.php
```

Entrada HTTP:

```json
{
  "prompt": "texto armado por Laravel",
  "maxOutputTokens": 300,
  "temperature": 0.35,
  "inlineData": {
    "mime_type": "image/png",
    "data": "base64..."
  }
}
```

Salida HTTP:

```json
{
  "ok": true,
  "provider": "groq",
  "status": 200,
  "text": "respuesta de IA"
}
```

Para imagenes, el provider esperado es `groq-vision`.
