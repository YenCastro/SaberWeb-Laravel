<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pregunta extends Model
{
    // Nombre de la tabla asociada al modelo
    protected $table = 'preguntas';

    // Campos que pueden recibir datos mediante asignación masiva
    protected $fillable = [
        'enunciado',
        'area',
        'dificultad',
        'estado'
    ];

    // Conversión automática de tipos de datos
    protected function casts(): array
    {
        return [
            'estado' => 'boolean',
        ];
    }
}