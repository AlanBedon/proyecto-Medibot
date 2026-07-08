<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Diagnostico;
use App\Models\Doctor;
use App\Services\MedibotAiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CitaController extends Controller
{
    public function __construct(private MedibotAiService $aiService)
    {
    }

    public function index()
    {
        $citas = Cita::where('idPaciente', Auth::id())->with('doctor.especialidad')->latest()->paginate(10);
        return view('citas.index', compact('citas'));
    }

    public function edit($id)
    {
        $cita = Cita::where('idPaciente', Auth::id())
            ->whereIn('estado', ['Pendiente', 'Confirmada'])
            ->with('doctor.especialidad')
            ->findOrFail($id);
        $doctores = Doctor::with('especialidad')->orderBy('nombre')->get();

        return view('citas.edit', compact('cita', 'doctores'));
    }

    public function update(Request $request, $id)
    {
        $cita = Cita::where('idPaciente', Auth::id())
            ->whereIn('estado', ['Pendiente', 'Confirmada'])
            ->findOrFail($id);

        $data = $request->validate([
            'doctor_id' => 'required|exists:doctores,idDoctor',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
        ]);

        if (! $this->aiService->doctorDisponible($data['doctor_id'], $data['fecha'], $data['hora'], $cita->idCita)) {
            return back()->withErrors(['hora' => 'Ese horario ya esta ocupado.'])->withInput();
        }

        $cita->update([
            'idDoctor' => $data['doctor_id'],
            'fecha' => $data['fecha'],
            'hora' => $data['hora'],
            'estado' => 'Pendiente',
        ]);

        return redirect()->route('mis-citas')->with('success', 'Cita actualizada correctamente.');
    }

    public function cancelar(Request $request, $id)
    {
        $cita = Cita::where('idPaciente', Auth::id())
            ->whereIn('estado', ['Pendiente', 'Confirmada'])
            ->findOrFail($id);

        $cita->estado = 'Cancelada';
        $cita->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'mensaje' => 'Cita cancelada',
                'cita' => $cita,
            ]);
        }

        return redirect()->route('mis-citas')->with('success', 'Cita cancelada');
    }

    public function destroy(Request $request, $id)
    {
        $cita = Cita::where('idPaciente', Auth::id())->findOrFail($id);

        if (in_array($cita->estado, ['Pendiente', 'Confirmada'])) {
            $cita->estado = 'Cancelada';
            $cita->save();

            $mensaje = 'La cita fue cancelada y se conserva en el historial.';
        } else {
            Diagnostico::where('idCita', $cita->idCita)->update(['idCita' => null]);
            $cita->delete();
            $mensaje = 'Cita eliminada del historial.';
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'mensaje' => $mensaje]);
        }

        return redirect()->route('mis-citas')->with('success', $mensaje);
    }

    public function calendarEvents()
    {
        $citas = Cita::where('idPaciente', Auth::id())
            ->with('doctor.especialidad')
            ->get();

        return response()->json($citas->map(function ($cita) {
            $color = match ($cita->estado) {
                'Cancelada' => '#dc3545',
                'Confirmada' => '#198754',
                default => '#0d6efd',
            };

            return [
                'id' => $cita->idCita,
                'title' => $cita->doctor?->nombre . ' - ' . $cita->estado,
                'start' => $cita->fecha->format('Y-m-d') . 'T' . substr($cita->hora, 0, 5),
                'backgroundColor' => $color,
                'borderColor' => $color,
            ];
        }));
    }
}
