<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Voluntario extends Model
{
    protected $table = 'voluntarios';
    protected $fillable = ['user_id', 'telefono', 'fecha_nacimiento', 'biografia'];
    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function habilidades()
    {
        return $this->belongsToMany(Habilidad::class, 'habilidad_voluntario');
    }
    public function intereses()
    {
        return $this->belongsToMany(Interes::class, 'interes_voluntario');
    }
    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class);
    }
}