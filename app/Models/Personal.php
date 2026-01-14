<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Personal extends Model
{
    protected $table = 'personal';

    protected $fillable = [
        'codigo',
        'cedula',
        'nombres',
        'apellidos',
        'genero',
        'rh',
        'fecha_nacimiento',
        'edad',
        'numero_personal',
        'numero_emergencia',
        'correo',
        'ciudad',
        'direccion',
        'barrio',
        'numero_hijos',
        'orientacion_sexual',
        'eps',
        'arl',
        'pension',
        'camisa',
        'pantalon',
        'botas',
        'departamento',
        'area',
        'subarea',
        'cargo',
        'banco',
        'numero_cuenta',
        'salario',
        'tipo_contrato',
        'fecha_contrato_inicial',
        'duracion_contrato_meses',
        'fecha_renovacion',
        'fecha_no_renovacion',
        'estado',
        'estado_observacion',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'fecha_contrato_inicial' => 'date',
        'fecha_renovacion' => 'date',
        'fecha_no_renovacion' => 'date',
    ];

    public function setFechaNacimientoAttribute($value): void
    {
        $this->attributes['fecha_nacimiento'] = $value;

        if ($value) {
            $this->attributes['edad'] = Carbon::parse($value)->age;
        }
    }
}
