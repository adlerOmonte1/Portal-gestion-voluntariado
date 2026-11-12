<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Postulacion extends Model
{
    protected $table = 'postulaciones';
    protected $fillable = ['voluntario_id', 'convocatoria_id', 'estado', 'fecha_postulacion', 'fecha_evaluacion'];
    protected $casts = [ 'fecha_postulacion' => 'datetime',
        'fecha_evaluacion' => 'datetime',
    ];
    public function voluntario()
    {
        return $this->belongsTo(Voluntario::class);
    }
    public function convocatoria()
    {
        return $this->belongsTo(Convocatoria::class);
    }
    public function asistencia()
    {
        return $this->hasOne(Asistencia::class);
    }
}