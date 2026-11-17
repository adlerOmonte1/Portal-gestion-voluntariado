<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habilidad extends Model
{
    protected $table = 'habilidades';
    protected $fillable = ['nombre'];
    public function voluntarios()
    {
        return $this->belongsToMany(Voluntario::class, 'habilidad_voluntario');
    }

    public function convocatorias()
    {
        return $this->belongsToMany(Convocatoria::class, 'convocatoria_habilidad');
    }
}