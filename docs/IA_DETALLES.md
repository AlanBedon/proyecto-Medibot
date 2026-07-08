# MEDIBOT AI - Detalles de uso de IA

Este documento explica donde entra la IA en el sistema, que informacion recibe, que devuelve y como se controla el consumo para no gastar tokens de mas.

## Servicio central

Toda la conexion de IA esta centralizada en:

- `app/Services/MedibotAiService.php`

Limites configurados en el servicio:

- Paciente por sintomas: `300` tokens maximos de salida.
- Doctor informe clinico: `430` tokens maximos de salida.
- Administrador analisis operativo: `420` tokens maximos de salida.
- Escaner IA con imagen: `520` tokens maximos de salida.

Estos limites son de salida. El proveedor tambien consume por entrada, por eso se limitaron textos largos antes de enviarlos.

## Paciente

### 1. Sintomas por texto

Pantalla:

- `resources/views/ia/workspace.blade.php`

Ruta:

- `POST /api/ia/citas/asistente`

Controlador:

- `app/Http/Controllers/Api/AiAppointmentController.php`

Metodo IA:

- `generarRespuestaIa()` y `generarRespuestaAgendamientoIa()`

Informacion que recibe la IA:

- Sintomas escritos por el paciente.
- Especialidad sugerida por reglas internas.
- Prioridad calculada por reglas internas: `NORMAL`, `MEDIO`, `GRAVE`.

Informacion que devuelve:

- Orientacion general.
- Especialidad sugerida.
- Prioridad.
- Que hacer antes de la cita.
- Senales para ir a urgencias.
- Como continuar agendando doctor, fecha y horario.

Consumo controlado:

- Salida maxima: `300` tokens.
- Sintomas enviados a la IA: maximo aproximado de `800` caracteres.
- Antes de llamar a Groq, el sistema ya usa reglas locales para especialidad y urgencia, asi se reduce trabajo del modelo.

### 2. Escaner IA con imagen

Pantalla:

- `resources/views/ia/workspace.blade.php`

Ruta:

- `POST /api/ia/escaner`

Metodo IA:

- `analizarImagenMedica()`

Informacion que recibe la IA:

- Imagen subida por el paciente.
- Descripcion opcional del paciente.
- Instrucciones para devolver JSON breve.

Informacion que devuelve:

- Resumen observable de la imagen.
- Orientacion posible, no diagnostico definitivo.
- Especialidad sugerida.
- Prioridad.
- Recomendaciones.
- Que hacer antes de la cita.
- Proceso de agendamiento.
- Senales de alarma.

Consumo controlado:

- Salida maxima: `520` tokens.
- Descripcion adicional limitada a `700` caracteres.
- La imagen consume mas que texto; se recomienda usar este flujo solo cuando el paciente realmente tenga foto, examen o documento util.

Datos guardados:

- Diagnostico asociado a la cita.
- Imagen en `storage/app/public/escaner-ia`.
- Ruta de imagen en `diagnosticos.imagen_path`.

## Doctor

### Apoyo IA al atender paciente

Pantalla:

- `resources/views/doctor/cita-atender.blade.php`

Ruta:

- `POST /doctor/citas/{id}/borrador-ia`

Metodo IA:

- `generarBorradorAtencionMedica()`

Informacion que recibe la IA:

- Doctor.
- Especialidad.
- Paciente.
- Correo del paciente.
- Fecha y hora de la cita.
- Sintomas actuales.
- Diagnostico previo si existe.
- Resultado previo de IA o escaner si existe.
- Nivel previo.
- Link de imagen enviada por paciente si existe.

Informacion que devuelve:

- `diagnostico`: texto corto para el campo Diagnostico del paciente.
- `informe`: informe clinico editable para tratamiento, indicaciones y observaciones.
- `nivelUrgencia`: `NORMAL`, `MEDIO` o `GRAVE`.
- `borrador`: vista previa combinada.

Consumo controlado:

- Salida maxima: `430` tokens.
- La respuesta se pide en JSON, breve y estructurada.
- El doctor siempre puede editar antes de guardar.

## Administrador

### Analisis administrativo

Pantalla:

- `resources/views/admin/ia.blade.php`

Ruta:

- `POST /admin/ia/analisis-administrativo`

Metodo IA:

- `generarAnalisisAdministrativo()`

Informacion que recibe la IA:

- Citas por estado.
- Diagnosticos por nivel.
- Especialidades mas demandadas.
- Citas proximas.
- Citas vencidas sin atender.
- Citas atendidas del mes.
- Doctores con mas carga.
- Total de pacientes.

Informacion que devuelve:

- Resumen ejecutivo breve.
- Acciones priorizadas.
- Alerta critica si existe.

Consumo controlado:

- Salida maxima: `420` tokens.
- Los datos administrativos se envian como JSON resumido, no como listado completo de pacientes.

## Reglas para ahorrar tokens

- No enviar historiales completos si solo hace falta un resumen.
- Preferir reglas locales para especialidad/urgencia antes de llamar a Groq.
- Enviar textos limitados.
- Pedir JSON breve cuando se necesita estructura.
- Usar la IA solo en acciones concretas: analizar sintomas, escanear imagen, generar informe doctor, analisis admin.
- No llamar a la IA al cargar dashboards; solo cuando el usuario presiona un boton.

## Importante

La IA no reemplaza al doctor. En paciente se muestra orientacion y agenda sugerida. En doctor se genera un informe editable. En administrador se generan recomendaciones operativas.
