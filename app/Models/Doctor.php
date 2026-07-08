<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $table = 'doctores';
    protected $primaryKey = 'idDoctor';
    protected $fillable = ['nombre', 'telefono', 'correo', 'horario', 'salario', 'horasTrabajo', 'cargo', 'idEspecialidad', 'idAdmin'];

    public function especialidad() { return $this->belongsTo(Especialidad::class, 'idEspecialidad'); }
    public function citas() { return $this->hasMany(Cita::class, 'idDoctor'); }
}
