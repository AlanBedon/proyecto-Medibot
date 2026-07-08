<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cita;
use App\Models\Diagnostico;
use App\Models\Doctor;
use App\Models\Especialidad;
use App\Models\Ia;
use App\Services\AtencionMedicaMicroservice;
use App\Services\MedibotAiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPacientes = User::where('rol', 'paciente')->count();
        $totalDoctores = Doctor::count();
        $totalCitas = Cita::count();
        $citasPendientes = Cita::where('estado', 'Pendiente')->count();
        $citasConfirmadas = Cita::where('estado', 'Confirmada')->count();
        $citasCanceladas = Cita::where('estado', 'Cancelada')->count();
        $ultimasCitas = Cita::with(['paciente', 'doctor.especialidad'])->latest()->take(6)->get();
        $especialidadesActivas = Especialidad::withCount('doctores')->orderByDesc('doctores_count')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPacientes',
            'totalDoctores',
            'totalCitas',
            'citasPendientes',
            'citasConfirmadas',
            'citasCanceladas',
            'ultimasCitas',
            'especialidadesActivas'
        ));
    }

    public function iaWorkspace()
    {
        $datos = $this->datosAdministrativosIa();
        $recomendacionesLocales = $this->recomendacionesAdministrativasLocales($datos);

        return view('admin.ia', compact('datos', 'recomendacionesLocales'));
    }

    public function analisisAdministrativo(Request $request, MedibotAiService $aiService)
    {
        $datos = $this->datosAdministrativosIa();
        $analisis = $aiService->generarAnalisisAdministrativoEstructurado($datos);

        return $this->respond($request, 'admin.ia', 'Analisis administrativo generado correctamente.', [
            'success' => true,
            'analisis' => $analisis,
            'recomendaciones_locales' => $this->recomendacionesAdministrativasLocales($datos),
            'datos' => $datos,
        ]);
    }

    public function reportes()
    {
        $citasPorEstado = [
            'Pendiente' => Cita::where('estado', 'Pendiente')->count(),
            'Confirmada' => Cita::where('estado', 'Confirmada')->count(),
            'Cancelada' => Cita::where('estado', 'Cancelada')->count(),
            'Atendida' => Cita::where('estado', 'Atendida')->count(),
        ];
        $especialidades = Especialidad::withCount('doctores')->orderByDesc('doctores_count')->get();
        $ultimasCitas = Cita::with(['paciente', 'doctor.especialidad', 'diagnostico'])->latest()->take(10)->get();

        return view('admin.reportes', compact('citasPorEstado', 'especialidades', 'ultimasCitas'));
    }

    public function seguridad()
    {
        return view('admin.seguridad');
    }

    public function administradores()
    {
        $administradores = User::where('rol', 'admin')->latest()->paginate(15);
        return view('admin.administradores', compact('administradores'));
    }

    public function crearAdministrador()
    {
        return view('admin.administrador-form', ['administrador' => new User()]);
    }

    public function guardarAdministrador(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'edad' => 'nullable|integer|min:0|max:120',
            'correo' => 'required|email|max:150|unique:pacientes,correo',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'contrasena' => 'required|string|min:8|confirmed',
        ]);

        $data['rol'] = 'admin';
        $data['contrasena'] = Hash::make($data['contrasena']);
        User::create($data);

        return redirect()->route('admin.administradores')->with('success', 'Administrador creado correctamente.');
    }

    public function editarAdministrador($id)
    {
        $administrador = User::where('rol', 'admin')->findOrFail($id);
        return view('admin.administrador-form', compact('administrador'));
    }

    public function actualizarAdministrador(Request $request, $id)
    {
        $administrador = User::where('rol', 'admin')->findOrFail($id);
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'correo' => ['required', 'email', 'max:150', Rule::unique('pacientes', 'correo')->ignore($administrador->idPaciente, 'idPaciente')],
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'contrasena' => 'nullable|string|min:8|confirmed',
        ]);

        if (!empty($data['contrasena'])) {
            $data['contrasena'] = Hash::make($data['contrasena']);
        } else {
            unset($data['contrasena']);
        }

        $administrador->update($data);

        return redirect()->route('admin.administradores')->with('success', 'Administrador actualizado correctamente.');
    }

    public function eliminarAdministrador($id)
    {
        $administrador = User::where('rol', 'admin')->findOrFail($id);
        if (Auth::id() === $administrador->idPaciente) {
            return redirect()->route('admin.administradores')->with('success', 'No puedes eliminar tu propio usuario administrador.');
        }

        $administrador->delete();

        return redirect()->route('admin.administradores')->with('success', 'Administrador eliminado correctamente.');
    }

    public function pacientes()
    {
        $pacientes = User::where('rol', 'paciente')->latest()->paginate(15);
        return view('admin.pacientes', compact('pacientes'));
    }

    public function crearPaciente()
    {
        return view('admin.paciente-form', ['paciente' => new User()]);
    }

    public function guardarPaciente(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:pacientes,correo',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'contrasena' => 'required|string|min:8|confirmed',
        ]);

        $data['rol'] = 'paciente';
        $data['contrasena'] = Hash::make($data['contrasena']);

        User::create($data);

        return redirect()->route('admin.pacientes')->with('success', 'Paciente creado correctamente.');
    }

    public function editarPaciente($id)
    {
        $paciente = User::where('rol', 'paciente')->findOrFail($id);
        return view('admin.paciente-form', compact('paciente'));
    }

    public function actualizarPaciente(Request $request, $id)
    {
        $paciente = User::where('rol', 'paciente')->findOrFail($id);
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'edad' => 'nullable|integer|min:0|max:120',
            'correo' => ['required', 'email', 'max:150', Rule::unique('pacientes', 'correo')->ignore($paciente->idPaciente, 'idPaciente')],
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'contrasena' => 'nullable|string|min:8|confirmed',
        ]);

        if (!empty($data['contrasena'])) {
            $data['contrasena'] = Hash::make($data['contrasena']);
        } else {
            unset($data['contrasena']);
        }

        $paciente->update($data);

        return redirect()->route('admin.pacientes')->with('success', 'Paciente actualizado correctamente.');
    }

    public function eliminarPaciente($id)
    {
        $paciente = User::where('rol', 'paciente')->findOrFail($id);
        if ($paciente->citas()->exists()) {
            return redirect()->route('admin.pacientes')->with('success', 'No se elimino: el paciente tiene citas asociadas.');
        }

        $paciente->delete();

        return redirect()->route('admin.pacientes')->with('success', 'Paciente eliminado correctamente.');
    }

    public function doctores()
    {
        $doctores = Doctor::with('especialidad')->latest()->paginate(15);
        return view('admin.doctores', compact('doctores'));
    }

    public function crearDoctor()
    {
        $doctor = new Doctor();
        $especialidades = Especialidad::orderBy('nombre')->get();

        return view('admin.doctor-form', compact('doctor', 'especialidades'));
    }

    public function guardarDoctor(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'required|email|max:150|unique:doctores,correo',
            'horario' => 'nullable|string|max:255',
            'salario' => 'nullable|numeric|min:0|max:99999999.99',
            'horasTrabajo' => 'nullable|string|max:120',
            'cargo' => ['required', Rule::in(['Medico residente', 'Medico tratante', 'Especialista senior', 'Jefe de especialidad', 'Director medico'])],
            'idEspecialidad' => 'required|exists:especialidad,idEspecialidad',
            'contrasena' => 'required|string|min:8|confirmed',
        ]);

        $contrasena = $data['contrasena'];
        unset($data['contrasena']);
        $data['idAdmin'] = 1;
        Doctor::create($data);
        $this->guardarUsuarioDoctor($data, $contrasena);

        return redirect()->route('admin.doctores')->with('success', 'Doctor creado correctamente.');
    }

    public function editarDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        $especialidades = Especialidad::orderBy('nombre')->get();

        return view('admin.doctor-form', compact('doctor', 'especialidades'));
    }

    public function actualizarDoctor(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'correo' => ['required', 'email', 'max:150', Rule::unique('doctores', 'correo')->ignore($doctor->idDoctor, 'idDoctor')],
            'horario' => 'nullable|string|max:255',
            'salario' => 'nullable|numeric|min:0|max:99999999.99',
            'horasTrabajo' => 'nullable|string|max:120',
            'cargo' => ['required', Rule::in(['Medico residente', 'Medico tratante', 'Especialista senior', 'Jefe de especialidad', 'Director medico'])],
            'idEspecialidad' => 'required|exists:especialidad,idEspecialidad',
            'contrasena' => 'nullable|string|min:8|confirmed',
        ]);

        $contrasena = $data['contrasena'] ?? null;
        unset($data['contrasena']);
        $correoAnterior = $doctor->correo;
        $doctor->update($data);
        $this->guardarUsuarioDoctor($data, $contrasena, $correoAnterior);

        return redirect()->route('admin.doctores')->with('success', 'Doctor actualizado correctamente.');
    }

    public function eliminarDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        if ($doctor->citas()->exists()) {
            return redirect()->route('admin.doctores')->with('success', 'No se elimino: el doctor tiene citas asociadas.');
        }

        $doctor->delete();

        return redirect()->route('admin.doctores')->with('success', 'Doctor eliminado correctamente.');
    }

    public function citas(Request $request)
    {
        $doctorSeleccionado = $request->integer('doctor');
        $doctoresMenu = Doctor::with('especialidad')
            ->withCount('citas')
            ->orderBy('nombre')
            ->get();

        $diagnosticosPorNivel = Diagnostico::whereHas('cita', function ($query) use ($doctorSeleccionado) {
                $query->when($doctorSeleccionado, fn ($subQuery) => $subQuery->where('idDoctor', $doctorSeleccionado));
            })
            ->selectRaw('nivelUrgencia, count(*) as total')
            ->groupBy('nivelUrgencia')
            ->pluck('total', 'nivelUrgencia');

        $urgenciaStats = collect(['NORMAL', 'MEDIO', 'GRAVE'])
            ->mapWithKeys(fn ($nivel) => [$nivel => (int) ($diagnosticosPorNivel[$nivel] ?? 0)])
            ->all();

        $citas = Cita::with(['paciente', 'doctor.especialidad', 'diagnostico'])
            ->when($doctorSeleccionado, fn ($query) => $query->where('idDoctor', $doctorSeleccionado))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $doctorActual = $doctorSeleccionado
            ? $doctoresMenu->firstWhere('idDoctor', $doctorSeleccionado)
            : null;

        return view('admin.citas', compact('citas', 'doctoresMenu', 'doctorSeleccionado', 'doctorActual', 'urgenciaStats'));
    }

    public function crearCita()
    {
        return $this->formularioCita(new Cita());
    }

    public function guardarCita(Request $request)
    {
        $data = $this->validarCita($request);

        $cita = Cita::create([
            'idPaciente' => $data['idPaciente'],
            'idDoctor' => $data['idDoctor'],
            'fecha' => $data['fecha'],
            'hora' => $data['hora'],
            'estado' => $data['estado'],
            'idAdmin' => 1,
        ]);

        if (!empty($data['sintomas']) || !empty($data['diagnosticoClinico']) || !empty($data['resultado'])) {
            $ia = Ia::first();
            Diagnostico::create([
                'sintomas' => $data['sintomas'] ?? 'Sin sintomas registrados.',
                'diagnosticoClinico' => $data['diagnosticoClinico'] ?? null,
                'resultado' => $data['resultado'] ?? 'Pendiente de atencion medica.',
                'nivelUrgencia' => $data['nivelUrgencia'] ?? 'NORMAL',
                'fechaDiagnostico' => now(),
                'idCita' => $cita->idCita,
                'idPaciente' => $cita->idPaciente,
                'ocultoPaciente' => false,
                'idIA' => $ia?->idIA ?? 1,
            ]);
        }

        return $this->respond($request, 'admin.citas', 'Cita creada correctamente.', [
            'success' => true,
            'message' => 'Cita creada correctamente.',
            'cita_id' => $cita->idCita,
        ], 201);
    }

    public function editarCita($id)
    {
        return $this->formularioCita(Cita::with('diagnostico')->findOrFail($id));
    }

    public function actualizarCita(Request $request, $id)
    {
        $cita = Cita::findOrFail($id);
        $data = $this->validarCita($request, $cita->idCita);

        $cita->update([
            'idPaciente' => $data['idPaciente'],
            'idDoctor' => $data['idDoctor'],
            'fecha' => $data['fecha'],
            'hora' => $data['hora'],
            'estado' => $data['estado'],
        ]);

        if (!empty($data['sintomas']) || !empty($data['diagnosticoClinico']) || !empty($data['resultado'])) {
            $ia = Ia::first();
            Diagnostico::updateOrCreate(
                ['idCita' => $cita->idCita],
                [
                    'sintomas' => $data['sintomas'] ?? 'Sin sintomas registrados.',
                    'diagnosticoClinico' => $data['diagnosticoClinico'] ?? null,
                    'resultado' => $data['resultado'] ?? 'Pendiente de atencion medica.',
                    'nivelUrgencia' => $data['nivelUrgencia'] ?? 'NORMAL',
                    'fechaDiagnostico' => now(),
                    'idPaciente' => $cita->idPaciente,
                    'ocultoPaciente' => false,
                    'idIA' => $ia?->idIA ?? 1,
                ]
            );
        }

        return $this->respond($request, 'admin.citas', 'Cita actualizada correctamente.', [
            'success' => true,
            'message' => 'Cita actualizada correctamente.',
            'cita_id' => $cita->idCita,
        ]);
    }

    public function actualizarUrgencia(Request $request, $id)
    {
        $data = $request->validate([
            'nivelUrgencia' => ['required', Rule::in(['NORMAL', 'MEDIO', 'GRAVE'])],
        ]);

        $cita = Cita::with('diagnostico')->findOrFail($id);
        $ia = Ia::first();

        Diagnostico::updateOrCreate(
            ['idCita' => $cita->idCita],
            [
                'sintomas' => $cita->diagnostico?->sintomas ?? 'Sin sintomas registrados.',
                'diagnosticoClinico' => $cita->diagnostico?->diagnosticoClinico,
                'resultado' => $cita->diagnostico?->resultado ?? 'Urgencia actualizada desde administracion.',
                'nivelUrgencia' => $data['nivelUrgencia'],
                'fechaDiagnostico' => $cita->diagnostico?->fechaDiagnostico ?? now(),
                'idPaciente' => $cita->idPaciente,
                'ocultoPaciente' => false,
                'idIA' => $cita->diagnostico?->idIA ?? ($ia?->idIA ?? 1),
            ]
        );

        return back()->with('success', 'Nivel de urgencia actualizado a ' . $data['nivelUrgencia'] . '.');
    }

    public function cancelarCita(Request $request, $id)
    {
        $cita = Cita::whereIn('estado', ['Pendiente', 'Confirmada'])->findOrFail($id);
        $cita->estado = 'Cancelada';
        $cita->save();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Cita cancelada', 'estado' => $cita->estado]);
        }

        return back()->with('success', 'Cita cancelada');
    }

    public function eliminarCita($id)
    {
        $cita = Cita::findOrFail($id);
        Diagnostico::where('idCita', $cita->idCita)->update(['idCita' => null]);
        $cita->delete();

        return redirect()->route('admin.citas')->with('success', 'Cita eliminada correctamente.');
    }

    public function atenderCita($id)
    {
        $cita = Cita::with(['paciente', 'doctor.especialidad', 'diagnostico'])->findOrFail($id);
        return view('admin.cita-atender', compact('cita'));
    }

    public function guardarAtencion(Request $request, AtencionMedicaMicroservice $atencionService, $id)
    {
        $cita = Cita::findOrFail($id);
        $data = $request->validate($atencionService->reglasValidacion());
        $diagnostico = $atencionService->guardarAtencion($cita, $data);

        return $this->respond($request, 'admin.citas', 'Atencion registrada y cita marcada como atendida.', [
            ...$atencionService->respuestaJson($cita, $diagnostico),
            'microservicio' => 'AtencionMedicaMicroservice',
        ]);
    }

    public function certificadoCitaPdf($id)
    {
        $cita = Cita::with(['paciente', 'doctor.especialidad', 'diagnostico'])->findOrFail($id);
        return Pdf::loadView('pdf.certificado-cita', compact('cita'))
            ->setPaper('a4')
            ->download('certificado-cita-' . $cita->idCita . '.pdf');
    }

    public function reporteCitasPdf()
    {
        $citas = Cita::with(['paciente', 'doctor.especialidad', 'diagnostico'])->orderByDesc('fecha')->get();
        $citasPorEstado = Cita::selectRaw('estado, count(*) as total')->groupBy('estado')->pluck('total', 'estado');

        return Pdf::loadView('pdf.reporte-citas', [
            'citas' => $citas,
            'citasPorEstado' => $citasPorEstado,
            'fechaGeneracion' => Carbon::now(),
        ])->setPaper('a4', 'landscape')->download('reporte-citas-medibot.pdf');
    }

    private function formularioCita(Cita $cita)
    {
        $pacientes = User::where('rol', 'paciente')->orderBy('nombre')->get();
        $doctores = Doctor::with('especialidad')->orderBy('nombre')->get();
        return view('admin.cita-form', compact('cita', 'pacientes', 'doctores'));
    }

    private function validarCita(Request $request, ?int $ignorarCitaId = null): array
    {
        $data = $request->validate([
            'idPaciente' => 'required|exists:pacientes,idPaciente',
            'idDoctor' => 'required|exists:doctores,idDoctor',
            'fecha' => 'required|date',
            'hora' => 'required|date_format:H:i',
            'estado' => ['required', Rule::in(['Pendiente', 'Confirmada', 'Cancelada', 'Atendida'])],
            'sintomas' => 'nullable|string|max:2000',
            'diagnosticoClinico' => 'nullable|string|max:3000',
            'resultado' => 'nullable|string|max:4000',
            'nivelUrgencia' => ['nullable', Rule::in(['NORMAL', 'MEDIO', 'GRAVE'])],
        ]);

        $ocupada = Cita::where('idDoctor', $data['idDoctor'])
            ->when($ignorarCitaId, fn ($query) => $query->where('idCita', '!=', $ignorarCitaId))
            ->whereDate('fecha', $data['fecha'])
            ->whereTime('hora', $data['hora'])
            ->whereIn('estado', ['Pendiente', 'Confirmada'])
            ->exists();

        if ($ocupada && in_array($data['estado'], ['Pendiente', 'Confirmada'])) {
            throw ValidationException::withMessages(['hora' => 'Ese horario ya esta ocupado por otra cita.']);
        }

        return $data;
    }

    private function guardarUsuarioDoctor(array $doctorData, ?string $contrasena = null, ?string $correoAnterior = null): void
    {
        [$nombre, $apellido] = $this->separarNombre($doctorData['nombre']);
        $usuario = User::where('correo', $correoAnterior ?: $doctorData['correo'])
            ->where('rol', 'doctor')
            ->first();

        $payload = [
            'nombre' => $nombre,
            'apellido' => $apellido,
            'correo' => $doctorData['correo'],
            'telefono' => $doctorData['telefono'] ?? null,
            'direccion' => 'Consultorio MEDIBOT AI',
            'rol' => 'doctor',
        ];

        if ($contrasena) {
            $payload['contrasena'] = Hash::make($contrasena);
        }

        if ($usuario) {
            $usuario->update($payload);
            return;
        }

        $payload['contrasena'] = $payload['contrasena'] ?? Hash::make('Doctor12345');
        User::create($payload);
    }

    private function separarNombre(string $nombreCompleto): array
    {
        $partes = preg_split('/\s+/', trim($nombreCompleto), 2);
        return [$partes[0] ?? 'Doctor', $partes[1] ?? 'MEDIBOT'];
    }
// 1. DATOS DE BASE DE DATOS: aqui se resume informacion real para la IA.
// No se envia toda la base; solo metricas controladas en arreglo/JSON.
    private function datosAdministrativosIa(): array
    {
        $hoy = now()->toDateString();

        return [
            'citas_por_estado' => Cita::selectRaw('estado, count(*) as total')->groupBy('estado')->pluck('total', 'estado')->toArray(),
            'diagnosticos_por_nivel' => Diagnostico::selectRaw('nivelUrgencia, count(*) as total')->groupBy('nivelUrgencia')->pluck('total', 'nivelUrgencia')->toArray(),
            'especialidades_mas_demandadas' => Especialidad::withCount(['doctores', 'doctores as citas_count' => fn ($query) => $query->join('citas', 'doctores.idDoctor', '=', 'citas.idDoctor')])
                ->orderByDesc('citas_count')
                ->take(5)
                ->get()
                ->mapWithKeys(fn ($especialidad) => [$especialidad->nombre => [
                    'doctores' => $especialidad->doctores_count,
                    'citas' => $especialidad->citas_count,
                ]])
                ->toArray(),
            'citas_proximas' => Cita::whereDate('fecha', '>=', $hoy)->whereIn('estado', ['Pendiente', 'Confirmada'])->count(),
            'citas_vencidas_sin_atender' => Cita::whereDate('fecha', '<', $hoy)->whereIn('estado', ['Pendiente', 'Confirmada'])->count(),
            'citas_atendidas_mes' => Cita::where('estado', 'Atendida')->whereMonth('updated_at', now()->month)->count(),
            'doctores_con_mas_citas_pendientes' => Doctor::withCount(['citas as pendientes_count' => fn ($query) => $query->whereIn('estado', ['Pendiente', 'Confirmada'])])
                ->orderByDesc('pendientes_count')
                ->take(5)
                ->pluck('pendientes_count', 'nombre')
                ->toArray(),
            'pacientes_totales' => User::where('rol', 'paciente')->count(),
            'citas_con_imagen_ia' => Diagnostico::whereNotNull('imagen_path')->count(),
            'doctores_totales' => Doctor::count(),
            'especialidades_totales' => Especialidad::count(),
        ];
    }

    private function recomendacionesAdministrativasLocales(array $datos): array
    {
        $recomendaciones = [];

        if (($datos['citas_vencidas_sin_atender'] ?? 0) > 0) {
            $recomendaciones[] = [
                'tipo' => 'Riesgo',
                'titulo' => 'Cerrar citas vencidas',
                'detalle' => 'Hay citas pasadas que siguen pendientes o confirmadas. Revisa si fueron atendidas, reprogramadas o canceladas.',
                'prioridad' => 'Alta',
            ];
        }

        if (($datos['citas_proximas'] ?? 0) === 0) {
            $recomendaciones[] = [
                'tipo' => 'Agenda',
                'titulo' => 'Activar agenda proxima',
                'detalle' => 'No hay citas futuras activas. Conviene revisar disponibilidad y promover agendamiento con IA.',
                'prioridad' => 'Media',
            ];
        }

        $graves = $datos['diagnosticos_por_nivel']['GRAVE'] ?? 0;
        $medios = $datos['diagnosticos_por_nivel']['MEDIO'] ?? 0;
        if (($graves + $medios) > 0) {
            $recomendaciones[] = [
                'tipo' => 'Clinico',
                'titulo' => 'Priorizar urgencias',
                'detalle' => 'Existen diagnosticos MEDIO o GRAVE. Deben revisarse antes que controles normales.',
                'prioridad' => 'Alta',
            ];
        }

        if (($datos['citas_con_imagen_ia'] ?? 0) > 0) {
            $recomendaciones[] = [
                'tipo' => 'IA',
                'titulo' => 'Revisar imagenes enviadas',
                'detalle' => 'Algunas citas incluyen escaner IA. Doctor y administrador deben revisar la imagen antes de cerrar la atencion.',
                'prioridad' => 'Media',
            ];
        }

        if (empty($recomendaciones)) {
            $recomendaciones[] = [
                'tipo' => 'Operacion',
                'titulo' => 'Operacion estable',
                'detalle' => 'No hay alertas criticas inmediatas. Mantener seguimiento semanal de agenda, demanda y atenciones.',
                'prioridad' => 'Normal',
            ];
        }

        return $recomendaciones;
    }

    private function respond(Request $request, string $route, string $message, array $payload = [], int $status = 200)
    {
        if ($request->expectsJson()) {
            return response()->json($payload ?: ['success' => true, 'message' => $message], $status);
        }

        return redirect()->route($route)->with('success', $message);
    }
}
