<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $table = 'citas';
    protected $primaryKey = 'idCita';
    protected $fillable = ['fecha', 'hora', 'estado', 'idPaciente', 'idDoctor', 'idAdmin', 'recordatorio_enviado_at'];
    protected $casts = [
        'fecha' => 'date',
        'recordatorio_enviado_at' => 'datetime',
    ];

    public function paciente() { return $this->belongsTo(User::class, 'idPaciente'); }
    public function doctor() { return $this->belongsTo(Doctor::class, 'idDoctor'); }
    public function diagnostico() { return $this->hasOne(Diagnostico::class, 'idCita'); }
}
