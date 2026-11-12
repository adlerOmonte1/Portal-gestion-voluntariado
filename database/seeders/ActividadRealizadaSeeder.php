<?php

namespace Database\Seeders;

use App\Models\Convocatoria;
use App\Models\Coordinador;
use App\Models\Habilidad;
use App\Models\Organizacion;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActividadRealizadaSeeder extends Seeder
{
    public function run(): void
    {
        // actividad que ya paso, para poder registrar su asistencia
        $cruzRoja = Organizacion::where('ruc', '20100000001')->first();
        $coordinador = Coordinador::where('organizacion_id', $cruzRoja->id)->first();

        $comedor = Convocatoria::create([
            'organizacion_id' => $cruzRoja->id,
            'coordinador_id' => $coordinador->id,
            'actividad' => 'Apoyo en comedor popular',
            'descripcion' => 'Preparacion y reparto de almuerzos en el comedor del barrio.',
            'fecha_actividad' => '2026-11-08 12:00:00',
            'ubicacion' => 'Amarilis',
            'cupos' => 10,
            'plazo_postulacion' => '2026-11-05',
            'perfil_requerido' => null,
            'estado' => 'publicada',
        ]);

        $comedor->habilidades()->attach([Habilidad::where('nombre', 'Cocina')->first()->id]);

        // estos voluntarios ya fueron aprobados para esa actividad
        $correos = ['voluntario@voluntariado.test', 'ana@voluntariado.test', 'luis@voluntariado.test', 'rosa@voluntariado.test'];

        foreach ($correos as $correo) {
            $voluntario = User::where('email', $correo)->first()->voluntario;

            Postulacion::create([
                'voluntario_id' => $voluntario->id,
                'convocatoria_id' => $comedor->id,
                'estado' => 'aprobada',
                'fecha_postulacion' => '2026-11-03 10:00:00',
                'fecha_evaluacion' => '2026-11-04 09:00:00',
            ]);
        }
    }
}