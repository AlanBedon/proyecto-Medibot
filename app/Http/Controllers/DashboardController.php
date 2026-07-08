<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Diagnostico;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index()
    {
        $query = Cita::where('idPaciente', Auth::id());
        $citas = (clone $query)->with('doctor.especialidad')->latest()->take(6)->get();
        $totalCitas = (clone $query)->count();
        $citasPendientes = (clone $query)->where('estado', 'Pendiente')->count();
        $citasConfirmadas = (clone $query)->where('estado', 'Confirmada')->count();
        $citasCanceladas = (clone $query)->where('estado', 'Cancelada')->count();
        $proximaCita = (clone $query)
            ->with('doctor.especialidad')
            ->whereIn('estado', ['Pendiente', 'Confirmada'])
            ->whereDate('fecha', '>=', now()->toDateString())
            ->orderBy('fecha')
            ->orderBy('hora')
            ->first();

        return view('dashboard', compact(
            'citas',
            'totalCitas',
            'citasPendientes',
            'citasConfirmadas',
            'citasCanceladas',
            'proximaCita'
        ));
    }

    public function iaWorkspace()
    {
        return view('ia.workspace');
    }

    public function historial()
    {
        abort_unless(Auth::user()->isPaciente(), 403, 'El historial medico es exclusivo del paciente.');

        $diagnosticos = Diagnostico::where('ocultoPaciente', false)
            ->where(function ($query) {
                $query->where('idPaciente', Auth::id())
                    ->orWhereHas('cita', fn ($citaQuery) => $citaQuery->where('idPaciente', Auth::id()));
            })
            ->whereHas('cita', fn ($query) => $query->where('idPaciente', Auth::id()))
            ->with('cita.doctor.especialidad')
            ->latest('fechaDiagnostico')
            ->paginate(10);

        return view('patient.historial', compact('diagnosticos'));
    }

    public function limpiarHistorial()
    {
        abort_unless(Auth::user()->isPaciente(), 403, 'El historial medico es exclusivo del paciente.');

        $total = Diagnostico::where('ocultoPaciente', false)
            ->where(function ($query) {
                $query->where('idPaciente', Auth::id())
                    ->orWhereHas('cita', fn ($citaQuery) => $citaQuery->where('idPaciente', Auth::id()));
            })
            ->update(['ocultoPaciente' => true]);

        return back()->with('success', $total
            ? 'Historial limpiado correctamente. Los registros internos y certificados se conservan.'
            : 'No habia registros para limpiar.');
    }

    public function perfil()
    {
        return view('patient.perfil');
    }

    public function actualizarPerfil(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'edad' => 'nullable|integer|min:0|max:120',
            'correo' => ['required', 'email', 'max:150', Rule::unique('pacientes', 'correo')->ignore($user->idPaciente, 'idPaciente')],
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
        ]);

        $correoAnterior = $user->correo;
        $user->update($data);

        if ($user->isDoctor()) {
            Doctor::where('correo', $correoAnterior)->update([
                'nombre' => trim($data['nombre'] . ' ' . $data['apellido']),
                'correo' => $data['correo'],
                'telefono' => $data['telefono'] ?? null,
            ]);
        }

        return back()->with('success', 'Perfil actualizado correctamente.');
    }

    public function actualizarClave(Request $request)
    {
        $data = $request->validate([
            'contrasena_actual' => 'required|string',
            'contrasena' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        if (! Hash::check($data['contrasena_actual'], $user->contrasena)) {
            return back()->withErrors(['contrasena_actual' => 'La contrasena actual no es correcta.']);
        }

        $user->update(['contrasena' => Hash::make($data['contrasena'])]);

        return back()->with('success', 'Contrasena actualizada correctamente.');
    }

    public function actualizarFoto(Request $request)
    {
        $data = $request->validate([
            'foto_perfil' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = Auth::user();
        if ($user->foto_perfil) {
            Storage::disk('public')->delete($user->foto_perfil);
        }

        $path = $data['foto_perfil']->store('perfiles', 'public');
        $user->update(['foto_perfil' => $path]);

        return back()->with('success', 'Foto de perfil actualizada correctamente.');
    }

    public function soporte()
    {
        return view('patient.soporte');
    }
}
