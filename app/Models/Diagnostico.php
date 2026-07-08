<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnostico extends Model
{
    protected $table = 'diagnosticos';
    protected $primaryKey = 'idDiagnostico';
    protected $fillable = ['sintomas', 'diagnosticoClinico', 'imagen_path', 'resultado', 'nivelUrgencia', 'fechaDiagnostico', 'idCita', 'idPaciente', 'ocultoPaciente', 'idIA'];
    protected $casts = ['fechaDiagnostico' => 'datetime', 'ocultoPaciente' => 'boolean'];

    public function cita() { return $this->belongsTo(Cita::class, 'idCita'); }
    public function paciente() { return $this->belongsTo(User::class, 'idPaciente'); }
}
