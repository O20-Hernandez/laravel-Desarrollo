<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
protected $fillable = ['nombre_Docente', 'facultad', 'area_experiencia','nivel_academico','correo'];
}
