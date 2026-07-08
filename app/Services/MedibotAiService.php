<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\Doctor;
use App\Models\Especialidad;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

class MedibotAiService
{
    private const TOKENS_PACIENTE_TEXTO = 300;
    private const TOKENS_DOCTOR_INFORME = 430;
    private const TOKENS_ADMIN_ANALISIS = 420;
    private const TOKENS_ESCANER_IMAGEN = 520;

    public function analizarSintomas(string $mensaje): array
    {
        $mensajeNormalizado = $this->normalizarTexto($mensaje);
        $especialidades = [
            'Cardiologia' => ['corazon', 'pecho', 'palpitaciones', 'dolor de pecho', 'presion alta', 'taquicardia', 'arritmia'],
            'Neurologia' => ['cabeza', 'dolor de cabeza', 'migrana', 'mareos', 'convulsion', 'hormigueo', 'debilidad', 'temblor'],
            'Odontologia' => ['muela', 'diente', 'dental', 'encias', 'caries', 'mandibula'],
            'Pediatria' => ['nino', 'nina', 'bebe', 'infantil', 'pediatrico'],
            'Dermatologia' => ['piel', 'ronchas', 'alergia', 'manchas', 'acne', 'sarpullido', 'lunar', 'quemadura', 'picazon'],
            'Oftalmologia' => ['ojo', 'ojos', 'vision', 'vista', 'lagana', 'lagrimeo', 'borroso'],
            'Ginecologia' => ['embarazo', 'menstruacion', 'vaginal', 'ovarios', 'uterino'],
            'Traumatologia' => ['fractura', 'golpe', 'rodilla', 'hueso', 'tobillo', 'espalda', 'lesion', 'pierna', 'brazo', 'hombro', 'cadera', 'muñeca', 'muneca', 'musculo', 'torcedura'],
            'Psicologia' => ['ansiedad', 'depresion', 'estres', 'panico', 'insomnio'],
            'Psiquiatria' => ['alucinacion', 'ideas suicidas', 'suicidio', 'crisis mental', 'mania'],
            'Endocrinologia' => ['diabetes', 'tiroides', 'glucosa', 'hormonal', 'peso inexplicable'],
            'Gastroenterologia' => ['estomago', 'gastritis', 'diarrea', 'vomito', 'higado', 'colon', 'acidez'],
            'Neumologia' => ['tos', 'pulmon', 'asma', 'respirar', 'bronquitis', 'flema'],
            'Urologia' => ['orina', 'rinon', 'prostata', 'ardor al orinar', 'urinario'],
            'Nefrologia' => ['insuficiencia renal', 'creatinina', 'dialisis', 'proteinuria'],
            'Otorrinolaringologia' => ['oido', 'garganta', 'nariz', 'sinusitis', 'amigdalas', 'ronquera'],
            'Reumatologia' => ['articulacion', 'artritis', 'lupus', 'dolor articular', 'rigidez'],
            'Oncologia' => ['cancer', 'tumor', 'quimioterapia', 'masa'],
            'Hematologia' => ['anemia', 'plaquetas', 'sangre', 'coagulacion'],
            'Infectologia' => ['infeccion', 'vih', 'tuberculosis', 'parasito', 'fiebre persistente'],
            'Nutricion' => ['dieta', 'obesidad', 'desnutricion', 'alimentacion'],
            'Fisioterapia' => ['rehabilitacion', 'contractura', 'movilidad', 'terapia fisica'],
            'Alergologia' => ['alergia', 'urticaria', 'rinitis', 'anafilaxia'],
            'Cirugia General' => ['apendice', 'hernia', 'vesicula', 'cirugia'],
            'Medicina Interna' => ['varios sintomas', 'control general', 'adulto mayor'],
            'Radiologia' => ['radiografia', 'ecografia', 'tomografia', 'resonancia', 'placa'],
        ];

        foreach ($especialidades as $nombre => $palabras) {
            foreach ($palabras as $palabra) {
                if (str_contains($mensajeNormalizado, $palabra)) {
                    $especialidad = $this->buscarEspecialidad($nombre);
                    if ($especialidad) {
                        return ['id' => $especialidad->idEspecialidad, 'nombre' => $especialidad->nombre];
                    }
                }
            }
        }

        $general = Especialidad::where('nombre', 'Medicina General')->firstOrFail();

        return ['id' => $general->idEspecialidad, 'nombre' => $general->nombre];
    }

    public function determinarUrgencia(string $mensaje): string
    {
        $mensaje = $this->normalizarTexto($mensaje);
        $emergencias = ['emergencia', 'dificultad para respirar', 'desmayo', 'sangrado intenso', 'dolor de pecho', 'convulsion', 'perdida de conciencia'];
        foreach ($emergencias as $palabra) {
            if (str_contains($mensaje, $palabra)) {
                return 'GRAVE';
            }
        }

        $urgentes = ['fiebre alta', 'vomito', 'dolor intenso', 'infeccion', 'hinchazon', 'dolor fuerte'];
        foreach ($urgentes as $palabra) {
            if (str_contains($mensaje, $palabra)) {
                return 'MEDIO';
            }
        }

        return 'NORMAL';
    }

    public function necesitaMasInformacion(string $mensaje): bool
    {
        return $this->datosFaltantesTriaje($mensaje) !== [];
    }

    public function generarPreguntasSeguimiento(string $mensaje, string $especialidad): string
    {
        $faltantes = $this->datosFaltantesTriaje($mensaje);
//prompt de chat de inicio
        $preguntas = [
            'motivo' => 'Cual es el motivo principal de la cita o que sintomas tienes?',
            'duracion' => 'Desde cuando te pasa: hoy, ayer, hace cuantos dias u horas?',
            'intensidad' => 'Que tan fuerte es de 1 a 10?',
            'alarmas' => 'Tienes fiebre, sangrado, falta de aire, mareo, adormecimiento, hinchazon o dolor muy intenso?',
            'contexto' => 'Paso despues de un golpe, caida, torcedura, esfuerzo o aparecio sin causa clara?',
            'funcion' => 'Te impide caminar, mover la zona, trabajar, dormir o hacer tus actividades normales?',
        ];

        $lineas = collect($faltantes)
            ->take(2)
            ->map(fn ($campo, $index) => ($index + 1) . '. ' . $preguntas[$campo])
            ->implode("\n");

        return "Voy bien, pero necesito un poco mas de informacion antes de recomendar doctor y horario.\n\n"
            . $lineas
            . "\n\nResponde esas preguntas y seguire guiandote. Cuando tenga lo necesario te indicare especialidad, prioridad y como agendar en MEDIBOT AI.";
    }

    public function datosFaltantesTriaje(string $mensaje): array
    {
        $texto = $this->normalizarTexto($mensaje);
        $faltantes = [];

        $tieneMotivo = preg_match('/dolor|fiebre|tos|vomit|diarrea|mareo|roncha|picazon|sangr|golpe|caida|hincha|inflama|respirar|pecho|cabeza|pierna|brazo|garganta|estomago|ojo|oido|muela|embarazo|ansiedad|cita por|consulta por/u', $texto);
        if (! $tieneMotivo) {
            $faltantes[] = 'motivo';
        }

        $tieneDuracion = preg_match('/desde|hace|ayer|hoy|anoche|manana|dias?|horas?|semanas?|meses?|empezo|comenzo/u', $texto);
        if (! $tieneDuracion) {
            $faltantes[] = 'duracion';
        }

        $tieneIntensidad = preg_match('/\b([1-9]|10)\b|leve|moderad|medio|fuerte|intenso|insoportable|mucho|poco/u', $texto);
        if (! $tieneIntensidad) {
            $faltantes[] = 'intensidad';
        }

        $tieneAlarmas = preg_match('/fiebre|sangr|aire|respirar|mareo|desmayo|adormec|hincha|inflama|vomit|convulsion|no tengo|no tiene|sin fiebre|sin sangrado|normal/u', $texto);
        if (! $tieneAlarmas) {
            $faltantes[] = 'alarmas';
        }

        $tieneContexto = preg_match('/golpe|caida|cai|esfuerzo|torcedura|accidente|deporte|corriendo|caminando|sin causa|sin golpe|no me golpe|aparecio|empezo solo/u', $texto);
        if (! $tieneContexto) {
            $faltantes[] = 'contexto';
        }

        $tieneFuncion = preg_match('/caminar|camino|mover|muevo|apoyar|apoyo|dormir|trabajar|actividad|actividades|no puedo|puedo|dificultad|cojeo|cojear|me impide/u', $texto);
        if (! $tieneFuncion) {
            $faltantes[] = 'funcion';
        }

        return $faltantes;
    }

    public function generarRespuesta(string $especialidad, string $urgencia): string
    {
        if ($urgencia === 'GRAVE') {
            return "**Caso grave**\nPor favor, acude a urgencias o solicita ayuda medica inmediata.\nEspecialidad sugerida: {$especialidad}\n\nAntes de la atencion: evita automedicarte, no conduzcas si estas debil o mareado y pide apoyo de un familiar.";
        }

        if ($urgencia === 'MEDIO') {
            return "**Prioridad media**\nRecomendamos consultar con {$especialidad} lo antes posible.\n\nAntes de la cita: registra tus sintomas, evita esfuerzos fuertes, hidrátate si no tienes restriccion medica y lleva examenes previos.";
        }

        return "**Analisis completado**\nRecomendamos consultar con {$especialidad}. Selecciona un doctor y un horario disponible para agendar.\n\nAntes de la cita: observa la evolucion, anota dudas para el doctor y no tomes medicamentos nuevos sin indicacion profesional.";
    }

    public function generarAnalisisAdministrativo(array $datos): string
    {
        $fallback = "Resumen inteligente:\n"
            . "- Prioriza las citas GRAVE y MEDIO antes de confirmar nuevos cupos.\n"
            . "- Revisa doctores con mayor carga para redistribuir agenda.\n"
            . "- Usa los certificados PDF para cerrar atenciones y dejar evidencia.\n"
            . "- Detecta especialidades con mas demanda para ampliar horarios.\n"
            . "- Convierte pacientes sin atencion reciente en una lista de seguimiento.";

        $prompt = "Eres asesor administrativo de MEDIBOT AI. "
            . "Con estos datos JSON genera un resumen ejecutivo breve, 4 acciones priorizadas y 1 alerta critica si existe. "
            . "Escribe en espanol claro, tono ejecutivo y practico. Datos: " . json_encode($datos, JSON_UNESCAPED_UNICODE);

        $microserviceText = $this->generarTextoConMicroservicio($prompt, self::TOKENS_ADMIN_ANALISIS, 0.5);
        if ($microserviceText) {
            return $microserviceText;
        }

        return $fallback;
    }

    public function generarAnalisisAdministrativoEstructurado(array $datos): array
    {
        $fallback = [
            'resumen' => 'La operacion requiere seguimiento de citas vencidas, carga por doctor y prioridades clinicas.',
            'alerta' => ($datos['citas_vencidas_sin_atender'] ?? 0) > 0
                ? 'Existen citas vencidas sin atencion registrada.'
                : 'No se detecta una alerta critica inmediata.',
            'acciones' => [
                'Cerrar o reprogramar citas vencidas sin atencion.',
                'Revisar doctores con mayor carga pendiente.',
                'Priorizar diagnosticos MEDIO y GRAVE.',
                'Promover especialidades con alta demanda en la agenda.',
            ],
            'oportunidades' => [
                'Usar el escaner IA para preparar la cita antes de la atencion.',
                'Medir semanalmente citas atendidas vs pendientes.',
                'Crear seguimiento para pacientes con diagnosticos frecuentes.',
            ],
        ];
// 5. PROMPT ADMINISTRADOR: analiza datos resumidos de la base y pide salida SOLO JSON.
        $prompt = "Eres asesor administrativo de MEDIBOT AI. Analiza este JSON resumido y devuelve SOLO JSON valido con claves: resumen, alerta, acciones, oportunidades. "
            . "resumen debe tener maximo 2 lineas. alerta debe ser concreta. acciones debe ser arreglo de 4 acciones priorizadas. oportunidades debe ser arreglo de 3 mejoras. "
            . "No repitas datos obvios, enfocate en decisiones operativas. Datos: " . json_encode($datos, JSON_UNESCAPED_UNICODE);

        $microserviceText = $this->generarTextoConMicroservicio($prompt, self::TOKENS_ADMIN_ANALISIS, 0.35);
        if ($microserviceText) {
            $json = $this->extraerJson($microserviceText);

            return [
                'resumen' => $json['resumen'] ?? $fallback['resumen'],
                'alerta' => $json['alerta'] ?? $fallback['alerta'],
                'acciones' => array_values(array_slice((array) ($json['acciones'] ?? $fallback['acciones']), 0, 4)),
                'oportunidades' => array_values(array_slice((array) ($json['oportunidades'] ?? $fallback['oportunidades']), 0, 3)),
            ];
        }

        return $fallback;
    }

    public function generarBorradorAtencionMedica(array $datos): array
    {
        $fallback = [
            'diagnostico' => 'Diagnostico orientativo pendiente de confirmacion medica.',
            'informe' => "Informe de apoyo:\n"
                . "Resumen del caso: paciente evaluado por los sintomas registrados.\n"
                . "Conducta sugerida: completar anamnesis, examen fisico y revisar antecedentes antes de cerrar el diagnostico.\n"
                . "Recomendaciones: explicar signos de alarma, evitar automedicacion y programar seguimiento si los sintomas persisten.",
            'nivelUrgencia' => 'NORMAL',
            'borrador' => "Diagnostico orientativo pendiente de confirmacion medica.\n\nInforme de apoyo generado con datos limitados.",
        ];
// 6. PROMPT DOCTOR: crea un borrador editable para diagnostico, informe y nivel de urgencia.
        $prompt = "Actua como asistente clinico administrativo para un doctor en MEDIBOT AI. "
            . "No reemplaces el criterio medico, no recetes medicamentos y no afirmes diagnosticos definitivos sin evaluacion. "
            . "Con los datos JSON, crea un informe editable para el doctor. Devuelve SOLO JSON valido con estas claves: "
            . "diagnostico, informe, nivelUrgencia. "
            . "El campo diagnostico debe ser una orientacion clinica corta para el textarea Diagnostico del paciente. "
            . "El campo informe debe ser breve y profesional con: resumen, hallazgos, preguntas/examen a completar, conducta, recomendaciones, seguimiento y alarma. "
            . "nivelUrgencia debe ser NORMAL, MEDIO o GRAVE. "
            . "Datos: " . json_encode($datos, JSON_UNESCAPED_UNICODE);

        $microserviceText = $this->generarTextoConMicroservicio($prompt, self::TOKENS_DOCTOR_INFORME, 0.35);
        if ($microserviceText) {
            $json = $this->extraerJson($microserviceText);
            $nivel = in_array($json['nivelUrgencia'] ?? '', ['NORMAL', 'MEDIO', 'GRAVE'], true)
                ? $json['nivelUrgencia']
                : 'NORMAL';
            $diagnostico = $this->textoDesdeIa($json['diagnostico'] ?? null, 'Diagnostico orientativo pendiente de confirmacion medica.');
            $informe = $this->textoDesdeIa($json['informe'] ?? null, $microserviceText);

            return [
                'diagnostico' => $diagnostico,
                'informe' => $informe,
                'nivelUrgencia' => $nivel,
                'borrador' => $diagnostico . "\n\n" . $informe,
            ];
        }

        return $fallback;
    }
// 7. PROMPT PACIENTE: orienta sintomas, especialidad y prioridad antes de agendar.
    public function generarRespuestaIa(string $mensaje, string $especialidad, string $urgencia): ?string
    {
        $prompt = "Actua como asistente medico administrativo de MEDIBOT AI. No diagnostiques enfermedades definitivas ni recetes medicamentos. "
            . "Explica en espanol claro: 1) posible orientacion, 2) especialidad sugerida, 3) prioridad, "
            . "4) que puede hacer el paciente antes de la cita de forma segura, 5) senales para ir a urgencias, "
            . "6) como continuar con el proceso de agendar cita eligiendo doctor, fecha y horario. "
            . "Sintomas del paciente: " . Str::limit($mensaje, 800, '') . ". Especialidad sugerida: {$especialidad}. Prioridad: {$urgencia}.";

        $microserviceText = $this->generarTextoConMicroservicio($prompt, self::TOKENS_PACIENTE_TEXTO, 0.4);
        if ($microserviceText) {
            return Str::limit(trim($microserviceText), 1800, '');
        }

        return null;
    }
// 8. PROMPT CHAT DE AGENDAMIENTO: guia paso a paso para crear la cita.
    public function generarRespuestaAgendamientoIa(string $mensaje, string $especialidad, string $urgencia): ?string
    {
        $prompt = "Eres MEDIBOT AI, chatbot medico-administrativo para orientar y guiar el agendamiento de citas. "
            . "Tu tarea es responder segun lo que escriba el usuario: si pide agendar sin sintomas, explica el proceso y pide sintomas basicos; "
            . "si describe sintomas, orienta prioridad, especialidad y pasos para reservar. "
            . "No des diagnosticos definitivos, no recetes medicamentos, no prometas curas y no reemplaces al doctor. "
            . "Responde en espanol claro y humano, maximo 180 palabras. "
            . "No uses asteriscos, markdown, tablas ni listas largas. "
            . "Usa exactamente estos titulos, cada uno en una linea nueva: "
            . "Lo importante:, Prioridad:, Especialidad sugerida:, Antes de la cita:, Como agendar en MEDIBOT AI:, Senales de alarma:. "
            . "En Como agendar en MEDIBOT AI explica: iniciar sesion o crear cuenta, elegir doctor, fecha y horario disponible, confirmar la cita; "
            . "indica que el doctor y administrador podran revisar sintomas, imagenes, diagnostico e historial. "
            . "Si prioridad es GRAVE, empieza indicando acudir a urgencias y usa MEDIBOT solo si no es emergencia inmediata. "
            . "Mensaje del usuario: " . Str::limit($mensaje, 800, '') . ". Especialidad sugerida por reglas del sistema: {$especialidad}. Prioridad calculada: {$urgencia}.";

        $microserviceText = $this->generarTextoConMicroservicio($prompt, self::TOKENS_PACIENTE_TEXTO, 0.35);
        if ($microserviceText) {
            return Str::limit(trim($microserviceText), 1800, '');
        }

        return null;
    }
// 9. RESPALDO LOCAL: si se acaban tokens o falla la IA, el sistema sigue respondiendo.
    public function generarRespuestaAgendamientoLocal(string $especialidad, string $urgencia): string
    {
        if ($urgencia === 'GRAVE') {
            return "Lo importante: acude a urgencias o solicita ayuda medica inmediata.\n\n"
                . "Prioridad: GRAVE.\n\n"
                . "Especialidad sugerida: {$especialidad}.\n\n"
                . "Antes de la cita: evita automedicarte, no conduzcas si estas debil o mareado y pide apoyo de un familiar.\n\n"
                . "Como agendar en MEDIBOT AI: si no es una emergencia inmediata, inicia sesion o crea tu cuenta, elige doctor, fecha y horario disponible, y confirma la cita.\n\n"
                . "Senales de alarma: dificultad para respirar, desmayo, dolor fuerte de pecho, sangrado intenso, convulsion o empeoramiento rapido.";
        }

        if ($urgencia === 'MEDIO') {
            return "Lo importante: agenda una consulta lo antes posible.\n\n"
                . "Prioridad: MEDIO.\n\n"
                . "Especialidad sugerida: {$especialidad}.\n\n"
                . "Antes de la cita: registra sintomas, evita esfuerzos fuertes, hidratate si no tienes restriccion medica y lleva examenes previos.\n\n"
                . "Como agendar en MEDIBOT AI: inicia sesion o crea tu cuenta, selecciona doctor, fecha y hora disponible, y confirma la cita.\n\n"
                . "Senales de alarma: dolor intenso, fiebre persistente, dificultad respiratoria, desmayo o empeoramiento rapido.";
        }

        return "Lo importante: puedes programar una valoracion medica. Si quieres, dime tus sintomas principales para sugerir mejor la especialidad.\n\n"
            . "Prioridad: NORMAL.\n\n"
            . "Especialidad sugerida: {$especialidad}.\n\n"
            . "Antes de la cita: observa la evolucion, anota tus dudas y evita medicamentos nuevos sin indicacion profesional.\n\n"
            . "Como agendar en MEDIBOT AI: inicia sesion, elige doctor, fecha y horario disponible, confirma la cita y despues revisa tu historial.\n\n"
            . "Senales de alarma: si aparecen sintomas intensos o empeoras rapido, acude a urgencias.";
    }
// prompt para analizar imágenes médicas.
// 10. PROMPT DE IMAGENES: analiza imagenes medicas con Groq Vision y devuelve JSON controlado.
    public function analizarImagenMedica(UploadedFile $imagen, ?string $descripcion = null): array
    {
        $fallbackText = "No se pudo analizar la imagen con IA avanzada. Describe tus sintomas por texto o agenda una cita para evaluacion medica.";

        $prompt = "Actua como asistente medico administrativo de MEDIBOT AI. Observa la imagen adjunta y orienta al paciente sin dar diagnosticos definitivos. "
            . "Si la imagen parece un examen, una lesion visible, una receta o documento medico, resume lo observable. "
            . "Devuelve SOLO JSON valido y breve con estas claves: resumen, posible_orientacion, especialidad, prioridad, recomendaciones, antes_de_la_cita, proceso_agendamiento, senales_alarma. "
            . "La prioridad debe ser NORMAL, MEDIO o GRAVE. Usa la especialidad medica mas adecuada segun la imagen y la descripcion. "
            . "Descripcion adicional del paciente: " . Str::limit($descripcion ?: 'Sin descripcion adicional', 700, '') . ".";

        $microserviceText = $this->generarTextoConMicroservicio(
            $prompt,
            self::TOKENS_ESCANER_IMAGEN,
            0.25,
            [
                'mime_type' => $imagen->getMimeType(),
                'data' => base64_encode(file_get_contents($imagen->getRealPath())),
            ]
        );
        if ($microserviceText) {
            $json = $this->extraerJson($microserviceText);
            $especialidad = $this->buscarEspecialidad($json['especialidad'] ?? 'Medicina General')
                ?: Especialidad::where('nombre', 'Medicina General')->first();
            $prioridad = in_array($json['prioridad'] ?? '', ['NORMAL', 'MEDIO', 'GRAVE'], true)
                ? $json['prioridad']
                : $this->determinarUrgencia(($descripcion ?: '') . ' ' . ($json['resumen'] ?? ''));

            return [
                'success' => true,
                'resumen' => $json['resumen'] ?? 'Imagen revisada por el microservicio de IA.',
                'posible_orientacion' => $json['posible_orientacion'] ?? 'Requiere valoracion profesional.',
                'especialidad' => [
                    'id' => $especialidad?->idEspecialidad,
                    'nombre' => $especialidad?->nombre ?? 'Medicina General',
                ],
                'prioridad' => $prioridad,
                'recomendaciones' => $json['recomendaciones'] ?? 'Agenda una cita para evaluacion medica.',
                'antes_de_la_cita' => $json['antes_de_la_cita'] ?? 'Mantente en reposo relativo, evita automedicarte y registra cambios de tus sintomas.',
                'proceso_agendamiento' => $json['proceso_agendamiento'] ?? 'Elige un doctor disponible, selecciona fecha y horario, y confirma la cita.',
                'senales_alarma' => $json['senales_alarma'] ?? 'Si hay dolor intenso, dificultad para respirar, sangrado o empeoramiento rapido, acude a urgencias.',
                'texto_original' => trim($microserviceText),
            ];
        }

        return $this->analisisImagenFallback($fallbackText, $descripcion);
    }

    public function horariosDisponibles(int $doctorId, string $fecha): array
    {
        $horariosBase = ['09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'];
        $ocupados = Cita::where('idDoctor', $doctorId)
            ->whereDate('fecha', $fecha)
            ->whereIn('estado', ['Pendiente', 'Confirmada'])
            ->pluck('hora')
            ->map(fn ($hora) => Carbon::parse($hora)->format('H:i'))
            ->all();

        return array_values(array_diff($horariosBase, $ocupados));
    }

    public function doctorDisponible(int $doctorId, string $fecha, string $hora, ?int $ignorarCitaId = null): bool
    {
        return ! Cita::where('idDoctor', $doctorId)
            ->when($ignorarCitaId, fn ($query) => $query->where('idCita', '!=', $ignorarCitaId))
            ->whereDate('fecha', $fecha)
            ->whereTime('hora', $hora)
            ->whereIn('estado', ['Pendiente', 'Confirmada'])
            ->exists();
    }

    public function sugerenciasAgenda(int $especialidadId, ?string $fecha = null): array
    {
        $fecha = $fecha ?: now()->addDay()->toDateString();

        return Doctor::where('idEspecialidad', $especialidadId)
            ->with('especialidad')
            ->get()
            ->map(fn ($doctor) => [
                'idDoctor' => $doctor->idDoctor,
                'nombre' => $doctor->nombre,
                'especialidad' => $doctor->especialidad?->nombre,
                'fecha_sugerida' => $fecha,
                'horarios_disponibles' => $this->horariosDisponibles($doctor->idDoctor, $fecha),
            ])
            ->values()
            ->all();
    }

    private function buscarEspecialidad(string $nombre)
    {
        $sinAcentos = $this->normalizarTexto($nombre);

        return Especialidad::all()->first(function ($especialidad) use ($sinAcentos) {
            return $this->normalizarTexto($especialidad->nombre) === $sinAcentos;
        });
    }

    private function generarTextoConMicroservicio(string $prompt, int $maxTokens, float $temperature, ?array $inlineData = null): ?string
    {
        if (! config('services.ai_microservice.enabled')) {
            return null;
        }

        $baseUrl = rtrim((string) config('services.ai_microservice.url'), '/');
        if ($baseUrl === '') {
            return null;
        }

        try {
// 11. JSON HACIA MICROSERVICIO: Laravel empaqueta prompt, tokens y temperatura.
            $payload = [
                'prompt' => $prompt,
                'maxOutputTokens' => $maxTokens,
                'temperature' => $temperature,
            ];

            if ($inlineData) {
                $payload['inlineData'] = $inlineData;
            }

// 12. MICROSERVICIO IA: se envia el JSON al endpoint /generate.
            $response = Http::timeout(max(2, (int) config('services.ai_microservice.timeout', 6)))
                ->withHeaders(['X-MEDIBOT-TOKEN' => (string) config('services.ai_microservice.token')])
                ->post($baseUrl . '/generate', $payload);

            if (! $response->successful() || ! $response->json('ok')) {
                Log::warning('Microservicio IA no respondio correctamente', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $text = $response->json('text');

            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (\Throwable $exception) {
            Log::warning('No se pudo conectar al microservicio IA', ['message' => $exception->getMessage()]);

            return null;
        }
    }

    private function extraerJson(string $text): array
    {
        // 13. JSON DE RESPUESTA: intenta convertir la salida de la IA en arreglo PHP.
        $clean = trim($text);
        $clean = preg_replace('/^```json|```$/m', '', $clean);
        $decoded = json_decode(trim($clean), true);

        if (is_array($decoded)) {
            return $decoded;
        }

        if (preg_match('/\{.*\}/s', $text, $matches)) {
            $decoded = json_decode($matches[0], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return ['resumen' => trim($text)];
    }

    private function textoDesdeIa(mixed $value, string $fallback): string
    {
        if (is_string($value) && trim($value) !== '') {
            return trim($value);
        }

        if (is_numeric($value) || is_bool($value)) {
            return trim((string) $value);
        }

        if (is_array($value)) {
            $text = $this->arrayATexto($value);
            if ($text !== '') {
                return $text;
            }
        }

        return trim($fallback);
    }

    private function arrayATexto(array $value): string
    {
        $lines = [];

        foreach ($value as $key => $item) {
            $label = is_string($key) ? Str::headline($key) . ': ' : '';

            if (is_array($item)) {
                $nested = $this->arrayATexto($item);
                if ($nested !== '') {
                    $lines[] = $label . $nested;
                }
                continue;
            }

            if (is_scalar($item) && trim((string) $item) !== '') {
                $lines[] = $label . trim((string) $item);
            }
        }

        return trim(implode("\n", $lines));
    }

    private function analisisImagenFallback(string $message, ?string $descripcion = null): array
    {
        $analisis = $this->analizarSintomas($descripcion ?: 'consulta medica general');
        $prioridad = $this->determinarUrgencia($descripcion ?: '');

        return [
            'success' => true,
            'resumen' => $message,
            'posible_orientacion' => 'Orientacion general pendiente de revision medica.',
            'especialidad' => $analisis,
            'prioridad' => $prioridad,
            'recomendaciones' => 'Agenda una cita y comparte la imagen con el doctor.',
            'antes_de_la_cita' => 'Conserva la imagen, anota sintomas, evita automedicarte y busca urgencias si empeoras.',
            'proceso_agendamiento' => 'Selecciona una especialidad, doctor, fecha y horario disponible en MEDIBOT AI.',
            'senales_alarma' => 'Si presentas sintomas intensos o empeoramiento rapido, acude a urgencias.',
            'texto_original' => $message,
        ];
    }

    private function normalizarTexto(string $texto): string
    {
        $texto = mb_strtolower($texto, 'UTF-8');
        $texto = str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ñ', 'Á', 'É', 'Í', 'Ó', 'Ú', 'Ñ'],
            ['a', 'e', 'i', 'o', 'u', 'n', 'a', 'e', 'i', 'o', 'u', 'n'],
            $texto
        );

        return strtr($texto, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ñ' => 'n',
            'Ã¡' => 'a', 'Ã©' => 'e', 'Ã­' => 'i', 'Ã³' => 'o', 'Ãº' => 'u', 'Ã±' => 'n',
            'Ã' => 'a', 'Ã‰' => 'e', 'Ã' => 'i', 'Ã“' => 'o', 'Ãš' => 'u', 'Ã‘' => 'n',
        ]);
    }
}
