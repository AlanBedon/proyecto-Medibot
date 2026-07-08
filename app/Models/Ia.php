<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ia extends Model
{
    protected $table = 'ia';
    protected $primaryKey = 'idIA';
    protected $fillable = ['algoritmo'];
}