<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\Diagnostico;
use App\Models\Ia;
use Illuminate\Validation\Rule;

class AtencionMedicaMicroservice
{
// 2. VALIDACION BACKEND CON LARAVEL: reglas obligatorias antes de guardar atencion.
// Si falta un campo o el nivel no es NORMAL, MEDIO o GRAVE, Laravel rechaza la solicitud.
    public function reglasValidacion(): array
    {
        return [
            'sintomas' => 'required|string|max:2000',
            'diagnosticoClinico' => 'required|string|max:3000',
            'resultado' => 'required|string|max:4000',
            'nivelUrgencia' => ['required', Rule::in(['NORMAL', 'MEDIO', 'GRAVE'])],
        ];
    }

// 3. GUARDADO DE ATENCION: si la validacion pasa, guarda el diagnostico y marca la cita como Atendida.
    public function guardarAtencion(Cita $cita, array $data): Diagnostico
    {
        $ia = Ia::first();

        $diagnostico = Diagnostico::updateOrCreate(
            ['idCita' => $cita->idCita],
            [
                'sintomas' => $data['sintomas'],
                'diagnosticoClinico' => $data['diagnosticoClinico'],
                'resultado' => $data['resultado'],
                'nivelUrgencia' => $data['nivelUrgencia'],
                'fechaDiagnostico' => now(),
                'idPaciente' => $cita->idPaciente,
                'ocultoPaciente' => false,
                'idIA' => $ia?->idIA ?? 1,
            ]
        );

        $cita->update(['estado' => 'Atendida']);

        return $diagnostico;
    }

 // 4. SALIDA JSON: respuesta estructurada para confirmar que la atencion fue registrada.
    public function respuestaJson(Cita $cita, Diagnostico $diagnostico): array
    {
        return [
            'success' => true,
            'message' => 'Atencion registrada y cita marcada como atendida.',
            'cita_id' => $cita->idCita,
            'estado' => 'Atendida',
            'diagnostico' => [
                'id' => $diagnostico->idDiagnostico,
                'sintomas' => $diagnostico->sintomas,
                'diagnosticoClinico' => $diagnostico->diagnosticoClinico,
                'resultado' => $diagnostico->resultado,
                'nivelUrgencia' => $diagnostico->nivelUrgencia,
            ],
        ];
    }
}
