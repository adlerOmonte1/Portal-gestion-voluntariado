<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organizacion extends Model
{
    protected $table = 'organizaciones';
    protected $fillable = ['nombre', 'ruc', 'descripcion', 'correo_contacto', 'activo'];
    protected $casts = [
        'activo' => 'boolean',
    ];
    public function coordinadores()
    {
        return $this->hasMany(Coordinador::class);
    }

    public function convocatorias()
    {
        return $this->hasMany(Convocatoria::class);
    }
}