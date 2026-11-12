<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Constancia extends Model
{
    protected $table = 'constancias';

    protected $fillable = ['asistencia_id', 'codigo', 'horas', 'fecha_emision'];

    protected $casts = [
        'fecha_emision' => 'date',
    ];

    public function asistencia()
    {
        return $this->belongsTo(Asistencia::class);
    }
}