<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autorizacion extends Model
{
    protected $table = 'autorizaciones';
    protected $fillable = ['nombreAfiliado', 'documentoAfiliado', 'servicioAutorizado', 'estadoAutorizacion'];

    // Relación: Una autorización pertenece a un Servicio
    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'servicioAutorizado');
    }
}
