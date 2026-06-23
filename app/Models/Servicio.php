<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $table = 'servicios'; // Nombre de la tabla
    protected $fillable = ['codigo', 'nombre', 'precio', 'estado', 'requiereAutorizacion'];
}