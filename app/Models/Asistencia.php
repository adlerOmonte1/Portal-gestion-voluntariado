<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'asistencias';

    protected $fillable = ['postulacion_id', 'asistio', 'horas'];

    protected $casts = [
        'asistio' => 'boolean',
    ];

    public function postulacion()
    {
        return $this->belongsTo(Postulacion::class);
    }
    public function constancia()
    {
        return $this->hasOne(Constancia::class);
    }
}