<?php

namespace App\Http\Controllers;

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

class ChatController extends Controller
{
    public function __construct(private MedibotAiService $aiService)
    {
    }

    public function index()
    {
        return view('chat.index');
    }

    public function publicIndex()
    {
        return view('chat.public');
    }

    public function publicSendMessage(Request $request)
    {
        $request->validate(['mensaje' => 'required|string|min:2|max:1000']);

        $mensaje = $request->mensaje;
        $contexto = $this->actualizarContextoChat($request, 'public_chat_triage', $mensaje);
        $analisis = $this->aiService->analizarSintomas($contexto);
        $urgencia = $this->aiService->determinarUrgencia($contexto);

        if ($this->aiService->necesitaMasInformacion($contexto)) {
            return response()->json([
                'mensaje' => $this->aiService->generarPreguntasSeguimiento($contexto, $analisis['nombre']),
                'urgencia' => 'NORMAL',
                'especialidad' => $analisis['nombre'],
                'doctores' => [],
                'login_url' => route('login'),
                'ia' => 'Triaje',
                'needs_more_info' => true,
            ]);
        }

        $respuestaIa = $this->aiService->generarRespuestaAgendamientoIa($contexto, $analisis['nombre'], $urgencia);
        $respuesta = $respuestaIa
            ?: $this->aiService->generarRespuestaAgendamientoLocal($analisis['nombre'], $urgencia);

        $doctores = Doctor::where('idEspecialidad', $analisis['id'])
            ->with('especialidad')
            ->take(5)
            ->get();
        $request->session()->forget('public_chat_triage');

        return response()->json([
            'mensaje' => $respuesta,
            'urgencia' => $urgencia,
            'especialidad' => $analisis['nombre'],
            'doctores' => $doctores,
            'login_url' => route('login'),
            'ia' => $respuestaIa ? 'Groq' : 'Local',
        ]);
    }

    public function sendMessage(Request $request)
    {
        $request->validate(['mensaje' => 'required|string|min:2|max:1000']);

        $mensaje = $request->mensaje;
        $contexto = $this->actualizarContextoChat($request, 'auth_chat_triage_' . Auth::id(), $mensaje);
        $analisis = $this->aiService->analizarSintomas($contexto);
        $urgencia = $this->aiService->determinarUrgencia($contexto);
        $ia = Ia::first();

        if ($this->aiService->necesitaMasInformacion($contexto)) {
            return response()->json([
                'mensaje' => $this->aiService->generarPreguntasSeguimiento($contexto, $analisis['nombre']),
                'urgencia' => 'NORMAL',
                'especialidad' => $analisis['nombre'],
                'doctores' => [],
                'diagnostico_id' => null,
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

        $doctores = Doctor::where('idEspecialidad', $analisis['id'])
            ->with('especialidad')
            ->get();
        $request->session()->forget('auth_chat_triage_' . Auth::id());

        return response()->json([
            'mensaje' => $respuesta,
            'urgencia' => $urgencia,
            'especialidad' => $analisis['nombre'],
            'doctores' => $doctores,
            'diagnostico_id' => $diagnostico->idDiagnostico,
            'ia' => $respuestaIa ? 'Groq' : 'Local',
        ]);
    }

    private function actualizarContextoChat(Request $request, string $key, string $mensaje): string
    {
        $historial = (array) $request->session()->get($key, []);
        $historial[] = trim($mensaje);
        $historial = array_values(array_filter(array_slice($historial, -5)));
        $request->session()->put($key, $historial);

        return implode("\n", $historial);
    }

    public function horariosDisponibles(Doctor $doctor, Request $request)
    {
        $request->validate(['fecha' => 'required|date|after_or_equal:today']);

        return response()->json([
            'doctor' => $doctor->load('especialidad'),
            'horarios' => $this->aiService->horariosDisponibles($doctor->idDoctor, $request->fecha),
        ]);
    }

    public function agendarCita(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctores,idDoctor',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'diagnostico_id' => 'required|exists:diagnosticos,idDiagnostico',
        ]);

        if (! $this->aiService->doctorDisponible($request->doctor_id, $request->fecha, $request->hora)) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Ese horario ya fue reservado. Elige otro horario disponible.',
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

        $diagnostico = Diagnostico::where('idDiagnostico', $request->diagnostico_id)
            ->where(function ($query) {
                $query->where('idPaciente', Auth::id())->orWhereNull('idPaciente');
            })
            ->firstOrFail();
        $diagnostico->idCita = $cita->idCita;
        $diagnostico->idPaciente = Auth::id();
        $diagnostico->ocultoPaciente = false;
        $diagnostico->save();

        Mail::to(Auth::user()->correo)->send(new CitaConfirmada($cita->load('doctor.especialidad', 'paciente')));

        return response()->json(['success' => true, 'mensaje' => 'Cita agendada con exito']);
    }
}
