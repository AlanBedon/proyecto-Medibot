<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrador extends Model
{
    protected $table = 'administradores';
    protected $primaryKey = 'idAdmin';
    protected $fillable = ['nombre', 'correo', 'contrasena'];
}