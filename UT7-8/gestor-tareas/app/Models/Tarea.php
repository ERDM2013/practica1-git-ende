<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;

class Tarea extends Model
{
    //sentencias para crear la base de datos y llamarla
    protected $fillable = ['titulo', 'descripcion'];

}
