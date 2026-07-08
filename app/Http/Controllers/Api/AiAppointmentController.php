<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\CitaConfirmada;
use App\Models\Cita;
use App\Models\Diagnostico;
use App\Models\Doctor;
use App\Models\Ia;
use App\Services\MedibotAiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AiAppointmentController extends Controller
{
    public function __construct(private MedibotAiService $aiService)
    {
    }

    public function asistente(Request $request)
    {
// 22. VALIDACION API PACIENTE: Laravel valida mensaje y fecha antes de usar la IA.
        $request->validate([
            'mensaje' => 'required|string|min:2|max:1000',
            'fecha' => 'nullable|date|after_or_equal:today',
        ]);

        $contexto = $this->actualizarContextoAsistente($request, $request->mensaje);
        $analisis = $this->aiService->analizarSintomas($contexto);
        $urgencia = $this->aiService->determinarUrgencia($contexto);
        $ia = Ia::first();

        if ($this->aiService->necesitaMasInformacion($contexto)) {
            return response()->json([
                'success' => true,
                'diagnostico_id' => null,
                'mensaje' => $this->aiService->generarPreguntasSeguimiento($contexto, $analisis['nombre']),
                'especialidad' => $analisis,
                'prioridad' => 'NORMAL',
                'sugerencias' => [],
                'ia' => 'Triaje',
                'needs_more_info' => true,
            ]);
        }

        $respuestaIa = $this->aiService->generarRespuestaAgendamientoIa($contexto, $analisis['nombre'], $urgencia);
        $respuesta = $respuestaIa
            ?: $this->aiService->generarRespuestaAgendamientoLocal($analisis['nombre'], $urgencia);

        $diagnostico = Diagnostico::create([
            'sintomas' => $contexto,
            'resultado' => $respuesta,
            'nivelUrgencia' => $urgencia,
            'fechaDiagnostico' => Carbon::now(),
            'idPaciente' => Auth::id(),
            'ocultoPaciente' => false,
            'idIA' => $ia ? $ia->idIA : 1,
        ]);
        $request->session()->forget('ia_workspace_triage_' . Auth::id());

// 23. SALIDA JSON DEL ASISTENTE: se devuelve mensaje, prioridad, especialidad y sugerencias.
        return response()->json([
            'success' => true,
            'diagnostico_id' => $diagnostico->idDiagnostico,
            'mensaje' => $respuesta,
            'especialidad' => $analisis,
            'prioridad' => $urgencia,
            'sugerencias' => $this->aiService->sugerenciasAgenda($analisis['id'], $request->fecha),
            'ia' => $respuestaIa ? 'Groq' : 'Local',
        ]);
    }

    private function actualizarContextoAsistente(Request $request, string $mensaje): string
    {
        $key = 'ia_workspace_triage_' . Auth::id();
        $historial = (array) $request->session()->get($key, []);
        $historial[] = trim($mensaje);
        $historial = array_values(array_filter(array_slice($historial, -5)));
        $request->session()->put($key, $historial);

        return implode("\n", $historial);
    }

    public function escaner(Request $request)
    {
// 24. VALIDACION DE IMAGEN: solo acepta jpg, jpeg, png o webp hasta 4 MB.
        $data = $request->validate([
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'descripcion' => 'nullable|string|max:1000',
            'fecha' => 'nullable|date|after_or_equal:today',
        ]);

        $analisis = $this->aiService->analizarImagenMedica($data['imagen'], $data['descripcion'] ?? null);
        $path = $data['imagen']->store('escaner-ia', 'public');
        $ia = Ia::first();

        $resultado = "Resumen IA: {$analisis['resumen']}\n\n"
            . "Orientacion: {$analisis['posible_orientacion']}\n\n"
            . "Recomendaciones: {$analisis['recomendaciones']}\n\n"
            . "Antes de la cita: {$analisis['antes_de_la_cita']}\n\n"
            . "Proceso de agendamiento: {$analisis['proceso_agendamiento']}\n\n"
            . "Senales de alarma: {$analisis['senales_alarma']}\n\n"
            . "Imagen: " . Storage::url($path);

        $diagnostico = Diagnostico::create([
            'sintomas' => $data['descripcion'] ?? 'Escaner IA con imagen medica.',
            'diagnosticoClinico' => $analisis['posible_orientacion'],
            'imagen_path' => $path,
            'resultado' => $resultado,
            'nivelUrgencia' => $analisis['prioridad'],
            'fechaDiagnostico' => Carbon::now(),
            'idPaciente' => Auth::id(),
            'ocultoPaciente' => false,
            'idIA' => $ia ? $ia->idIA : 1,
        ]);

// 25. SALIDA JSON DEL ESCANER: devuelve analisis de imagen, prioridad y horarios sugeridos.
        return response()->json([
            'success' => true,
            'diagnostico_id' => $diagnostico->idDiagnostico,
            'imagen_url' => asset('storage/' . $path),
            'analisis' => $analisis,
            'especialidad' => $analisis['especialidad'],
            'prioridad' => $analisis['prioridad'],
            'sugerencias' => $this->aiService->sugerenciasAgenda($analisis['especialidad']['id'], $data['fecha'] ?? null),
        ]);
    }

    public function agendar(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctores,idDoctor',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'diagnostico_id' => 'nullable|exists:diagnosticos,idDiagnostico',
            'sintomas' => 'nullable|string|max:1000',
        ]);

        if (! $this->aiService->doctorDisponible($request->doctor_id, $request->fecha, $request->hora)) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Ese horario ya esta ocupado.',
            ], 422);
        }

        $cita = Cita::create([
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'estado' => 'Pendiente',
            'idPaciente' => Auth::id(),
            'idDoctor' => $request->doctor_id,
            'idAdmin' => 1,
        ]);

        if ($request->diagnostico_id) {
            Diagnostico::where('idDiagnostico', $request->diagnostico_id)
                ->where(function ($query) {
                    $query->where('idPaciente', Auth::id())->orWhereNull('idPaciente');
                })
                ->update([
                    'idCita' => $cita->idCita,
                    'idPaciente' => Auth::id(),
                    'ocultoPaciente' => false,
                ]);
        } elseif ($request->filled('sintomas')) {
            $doctor = Doctor::with('especialidad')->findOrFail($request->doctor_id);
            $ia = Ia::first();
            Diagnostico::create([
                'sintomas' => $request->sintomas,
                'resultado' => 'Cita agendada con ' . ($doctor->especialidad?->nombre ?? 'Medicina General'),
                'nivelUrgencia' => $this->aiService->determinarUrgencia($request->sintomas),
                'fechaDiagnostico' => now(),
                'idCita' => $cita->idCita,
                'idPaciente' => Auth::id(),
                'ocultoPaciente' => false,
                'idIA' => $ia ? $ia->idIA : 1,
            ]);
        }

        Mail::to(Auth::user()->correo)->send(new CitaConfirmada($cita->load('doctor.especialidad', 'paciente')));

        return response()->json([
            'success' => true,
            'mensaje' => 'Cita agendada con exito.',
            'cita' => $cita->load('doctor.especialidad'),
        ], 201);
    }

    public function citas()
    {
        return response()->json([
            'success' => true,
            'citas' => Cita::where('idPaciente', Auth::id())
                ->with('doctor.especialidad')
                ->latest()
                ->get(),
        ]);
    }

    public function actualizar(Request $request, $id)
    {
        $cita = Cita::where('idPaciente', Auth::id())->findOrFail($id);

        $data = $request->validate([
            'doctor_id' => 'sometimes|required|exists:doctores,idDoctor',
            'fecha' => 'sometimes|required|date|after_or_equal:today',
            'hora' => 'sometimes|required|date_format:H:i',
        ]);

        $doctorId = $data['doctor_id'] ?? $cita->idDoctor;
        $fecha = $data['fecha'] ?? $cita->fecha->format('Y-m-d');
        $hora = $data['hora'] ?? substr($cita->hora, 0, 5);

        if (! $this->aiService->doctorDisponible($doctorId, $fecha, $hora, $cita->idCita)) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Ese horario ya esta ocupado.',
            ], 422);
        }

        $cita->update([
            'idDoctor' => $doctorId,
            'fecha' => $fecha,
            'hora' => $hora,
            'estado' => 'Pendiente',
        ]);

        return response()->json([
            'success' => true,
            'mensaje' => 'Cita actualizada correctamente.',
            'cita' => $cita->load('doctor.especialidad'),
        ]);
    }

    public function eliminar($id)
    {
        $cita = Cita::where('idPaciente', Auth::id())->findOrFail($id);

        if (in_array($cita->estado, ['Pendiente', 'Confirmada'])) {
            $cita->estado = 'Cancelada';
            $cita->save();

            return response()->json([
                'success' => true,
                'mensaje' => 'La cita fue cancelada. Se conserva en el historial.',
                'cita' => $cita,
            ]);
        }

        Diagnostico::where('idCita', $cita->idCita)->update(['idCita' => null]);
        $cita->delete();

        return response()->json([
            'success' => true,
            'mensaje' => 'Cita eliminada del historial.',
        ]);
    }
}
