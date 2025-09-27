<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $fillable = [
        'carne_1', 'carne_2', 'carne_3',
        'nombre_completo', 'apellidos',
        'dpi', 'nit',
        'email', 'otro_email',
        'telefono_movil', 'otro_telefono_movil',
        'archivo_dpi',
        'facultad_id' // importante si estás usando relación
    ];

    public function facultad()
    {
        return $this->belongsTo(Facultad::class);
    }
}