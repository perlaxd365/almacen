<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $table = 'proyectos';

    protected $fillable = [
        'nombre',
        'estado',
    ];

    /* =========================
     | SCOPES ÚTILES
     ========================= */

    // Solo proyectos activos
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    // Solo proyectos finalizados
    public function scopeFinalizados($query)
    {
        return $query->where('estado', 'finalizado');
    }

    /* =========================
     | HELPERS
     ========================= */

    public function esActivo()
    {
        return $this->estado === 'activo';
    }

    public function estaFinalizado()
    {
        return $this->estado === 'finalizado';
    }
}