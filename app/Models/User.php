<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'pacientes';
    protected $primaryKey = 'idPaciente';
    protected $fillable = ['nombre', 'apellido', 'edad', 'correo', 'contrasena', 'telefono', 'direccion', 'foto_perfil', 'rol'];
    protected $hidden = ['contrasena'];

    public function getAuthPassword() { return $this->contrasena; }
    public function isPaciente() { return $this->rol === 'paciente'; }
    public function isDoctor() { return $this->rol === 'doctor'; }
    public function isAdmin() { return $this->rol === 'admin'; }
    public function citas() { return $this->hasMany(Cita::class, 'idPaciente'); }
}
