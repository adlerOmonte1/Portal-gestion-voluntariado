<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Convocatoria extends Model
{
    protected $table = 'convocatorias';
    protected $fillable = [
        'organizacion_id',
        'coordinador_id',
        'actividad',
        'descripcion',
        'fecha_actividad',
        'ubicacion',
        'cupos',
        'plazo_postulacion',
        'perfil_requerido',
        'estado',
    ];

    protected $casts = [ 'fecha_actividad' => 'datetime',
        'plazo_postulacion' => 'date',
    ];

    public function organizacion()
    {
        return $this->belongsTo(Organizacion::class);
    }
    public function coordinador()
    {
        return $this->belongsTo(Coordinador::class);
    }
    public function habilidades()
    {
        return $this->belongsToMany(Habilidad::class, 'convocatoria_habilidad');
    }
    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class);
    }
}