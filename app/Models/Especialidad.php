<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    protected $table = 'especialidad';
    protected $primaryKey = 'idEspecialidad';
    protected $fillable = ['nombre'];

    public function doctores() { return $this->hasMany(Doctor::class, 'idEspecialidad'); }
}