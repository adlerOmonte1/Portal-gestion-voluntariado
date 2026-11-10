<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coordinador extends Model
{
    protected $table = 'coordinadores';
    protected $fillable = ['user_id', 'organizacion_id', 'telefono', 'cargo'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function organizacion()
    {
        return $this->belongsTo(Organizacion::class);
    }
}