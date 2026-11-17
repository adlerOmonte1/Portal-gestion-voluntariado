<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interes extends Model
{
    protected $table = 'intereses';
    protected $fillable = ['nombre'];
    public function voluntarios()
    {
        return $this->belongsToMany(Voluntario::class, 'interes_voluntario');
    }
}