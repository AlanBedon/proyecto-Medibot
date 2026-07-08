<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Diagnostico;
use App\Models\Doctor;
use App\Models\User;
use App\Services\AtencionMedicaMicroservice;
use App\Services\MedibotAiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DoctorController extends Controller
{
    public function dashboard()
    {
        $doctor = $this->doctorActual();
        $query = Cita::where('idDoctor', $doctor->idDoctor);

        $citasPendientes = (clone $query)->where('estado', 'Pendiente')->count();
        $citasConfirmadas = (clone $query)->where('estado', 'Confirmada')->count();
        $citasAtendidas = (clone $query)->where('estado', 'Atendida')->count();
        $proximasCitas = (clone $query)
            ->with(['paciente', 'diagnostico'])
            ->whereDate('fecha', '>=', now()->toDateString())
            ->orderBy('fecha')
            ->orderBy('hora')
            ->take(8)
            ->get();

        return view('doctor.dashboard', compact('doctor', 'citasPendientes', 'citasConfirmadas', 'citasAtendidas', 'proximasCitas'));
    }

    public function citas()
    {
        $doctor = $this->doctorActual();
        $diagnosticosPorNivel = Diagnostico::whereHas('cita', fn ($query) => $query->where('idDoctor', $doctor->idDoctor))
            ->selectRaw('nivelUrgencia, count(*) as total')
            ->groupBy('nivelUrgencia')
            ->pluck('total', 'nivelUrgencia');

        $urgenciaStats = collect(['NORMAL', 'MEDIO', 'GRAVE'])
            ->mapWithKeys(fn ($nivel) => [$nivel => (int) ($diagnosticosPorNivel[$nivel] ?? 0)])
            ->all();

        $citas = Cita::where('idDoctor', $doctor->idDoctor)
            ->with(['paciente', 'diagnostico'])
            ->latest()
            ->paginate(12);

        return view('doctor.citas', compact('doctor', 'citas', 'urgenciaStats'));
    }

    public function editarCita($id)
    {
        $doctor = $this->doctorActual();
        $cita = Cita::where('idDoctor', $doctor->idDoctor)->with('diagnostico')->findOrFail($id);

        return view('doctor.cita-form', compact('doctor', 'cita'));
    }

    public function actualizarCita(Request $request, $id)
    {
        $doctor = $this->doctorActual();
        $cita = Cita::where('idDoctor', $doctor->idDoctor)->findOrFail($id);
        $data = $request->validate([
            'fecha' => 'required|date',
            'hora' => 'required|date_format:H:i',
            'estado' => ['required', Rule::in(['Pendiente', 'Confirmada', 'Cancelada', 'Atendida'])],
        ]);

        $ocupada = Cita::where('idDoctor', $doctor->idDoctor)
            ->where('idCita', '!=', $cita->idCita)
            ->whereDate('fecha', $data['fecha'])
            ->whereTime('hora', $data['hora'])
            ->whereIn('estado', ['Pendiente', 'Confirmada'])
            ->exists();

        if ($ocupada && in_array($data['estado'], ['Pendiente', 'Confirmada'])) {
            throw ValidationException::withMessages(['hora' => 'Ese horario ya esta ocupado por otra cita.']);
        }

        $cita->update($data);

        return redirect()->route('doctor.citas')->with('success', 'Cita actualizada correctamente.');
    }

    public function actualizarUrgencia(Request $request, $id)
    {
        $doctor = $this->doctorActual();
        $data = $request->validate([
            'nivelUrgencia' => ['required', Rule::in(['NORMAL', 'MEDIO', 'GRAVE'])],
        ]);

        $cita = Cita::where('idDoctor', $doctor->idDoctor)
            ->with('diagnostico')
            ->findOrFail($id);

        Diagnostico::updateOrCreate(
            ['idCita' => $cita->idCita],
            [
                'sintomas' => $cita->diagnostico?->sintomas ?? 'Sin sintomas registrados.',
                'diagnosticoClinico' => $cita->diagnostico?->diagnosticoClinico,
                'resultado' => $cita->diagnostico?->resultado ?? 'Urgencia actualizada desde el panel medico.',
                'nivelUrgencia' => $data['nivelUrgencia'],
                'fechaDiagnostico' => $cita->diagnostico?->fechaDiagnostico ?? now(),
                'idPaciente' => $cita->idPaciente,
                'ocultoPaciente' => false,
                'idIA' => $cita->diagnostico?->idIA ?? 1,
            ]
        );

        return redirect()->route('doctor.citas')->with('success', 'Nivel de urgencia actualizado a ' . $data['nivelUrgencia'] . '.');
    }

    public function eliminarCita($id)
    {
        $doctor = $this->doctorActual();
        $cita = Cita::where('idDoctor', $doctor->idDoctor)->findOrFail($id);
        Diagnostico::where('idCita', $cita->idCita)->update(['idCita' => null]);
        $cita->delete();

        return redirect()->route('doctor.citas')->with('success', 'Cita eliminada correctamente.');
    }

    public function atenderCita($id)
    {
        $doctor = $this->doctorActual();
        $cita = Cita::where('idDoctor', $doctor->idDoctor)
            ->with(['paciente', 'doctor.especialidad', 'diagnostico'])
            ->findOrFail($id);

        return view('doctor.cita-atender', compact('doctor', 'cita'));
    }

    public function guardarAtencion(Request $request, AtencionMedicaMicroservice $atencionService, $id)
    {
        $doctor = $this->doctorActual();
        $cita = Cita::where('idDoctor', $doctor->idDoctor)->findOrFail($id);
        $data = $request->validate($atencionService->reglasValidacion());
        $diagnostico = $atencionService->guardarAtencion($cita, $data);

        return $this->respond($request, 'doctor.citas', 'Diagnostico guardado y cita marcada como atendida.', [
            ...$atencionService->respuestaJson($cita, $diagnostico),
            'microservicio' => 'AtencionMedicaMicroservice',
        ]);
    }

    public function borradorAtencion(Request $request, MedibotAiService $aiService, $id)
    {
        $doctor = $this->doctorActual();
        $cita = Cita::where('idDoctor', $doctor->idDoctor)
            ->with(['paciente', 'doctor.especialidad', 'diagnostico'])
            ->findOrFail($id);

        $data = $request->validate([
            'sintomas' => 'required|string|max:2000',
        ]);

        $borrador = $aiService->generarBorradorAtencionMedica([
            'doctor' => $doctor->nombre,
            'especialidad' => $doctor->especialidad?->nombre,
            'paciente' => trim(($cita->paciente?->nombre ?? '') . ' ' . ($cita->paciente?->apellido ?? '')),
            'correo_paciente' => $cita->paciente?->correo,
            'fecha_cita' => optional($cita->fecha)->format('Y-m-d'),
            'hora_cita' => substr((string) $cita->hora, 0, 5),
            'sintomas' => $data['sintomas'],
            'diagnostico_clinico_previo' => $cita->diagnostico?->diagnosticoClinico,
            'resultado_ia_o_indicaciones_previas' => $cita->diagnostico?->resultado,
            'nivel_previo' => $cita->diagnostico?->nivelUrgencia,
            'imagen_enviada_por_paciente' => $cita->diagnostico?->imagen_path ? asset('storage/' . $cita->diagnostico->imagen_path) : null,
        ]);

        return response()->json([
            'success' => true,
            ...$borrador,
        ]);
    }

    public function certificadoCitaPdf($id)
    {
        $doctor = $this->doctorActual();
        $cita = Cita::where('idDoctor', $doctor->idDoctor)
            ->with(['paciente', 'doctor.especialidad', 'diagnostico'])
            ->findOrFail($id);

        return Pdf::loadView('pdf.certificado-cita', compact('cita'))
            ->setPaper('a4')
            ->download('certificado-cita-' . $cita->idCita . '.pdf');
    }

    public function confirmar($id)
    {
        $doctor = $this->doctorActual();
        $cita = Cita::where('idDoctor', $doctor->idDoctor)->findOrFail($id);
        $cita->estado = 'Confirmada';
        $cita->save();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Cita confirmada', 'estado' => $cita->estado]);
        }

        return back()->with('success', 'Cita confirmada');
    }

    public function cancelar($id)
    {
        $doctor = $this->doctorActual();
        $cita = Cita::where('idDoctor', $doctor->idDoctor)->findOrFail($id);
        $cita->estado = 'Cancelada';
        $cita->save();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Cita cancelada', 'estado' => $cita->estado]);
        }

        return back()->with('success', 'Cita cancelada');
    }

    public function pacientes()
    {
        $doctor = $this->doctorActual();
        $pacientes = User::whereHas('citas', fn ($query) => $query->where('idDoctor', $doctor->idDoctor))
            ->with(['citas' => fn ($query) => $query->where('idDoctor', $doctor->idDoctor)->with('diagnostico')->latest()])
            ->paginate(10);

        return view('doctor.pacientes', compact('doctor', 'pacientes'));
    }

    private function doctorActual(): Doctor
    {
        $doctor = Doctor::where('correo', Auth::user()->correo)->with('especialidad')->first()
            ?: Doctor::where('idDoctor', Auth::id())->with('especialidad')->first();

        abort_unless($doctor, 403, 'Tu usuario no esta vinculado a un perfil de doctor.');

        return $doctor;
    }

    private function respond(Request $request, string $route, string $message, array $payload = [], int $status = 200)
    {
        if ($request->expectsJson()) {
            return response()->json($payload ?: ['success' => true, 'message' => $message], $status);
        }

        return redirect()->route($route)->with('success', $message);
    }
}
