<?php

namespace Database\Seeders;
use App\Models\Convocatoria;
use App\Models\Coordinador;
use App\Models\Habilidad;
use App\Models\Organizacion;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConvocatoriaSeeder extends Seeder
{
    public function run(): void
    {
        // organizaciones
        $cruzRoja = Organizacion::create([
            'nombre' => 'Cruz Roja Huanuco',
            'ruc' => '20100000001',
            'descripcion' => 'Apoyo en emergencias y campanas de salud.',
            'correo_contacto' => 'contacto@cruzroja.test',
        ]);

        $manosUnidas = Organizacion::create([
            'nombre' => 'ONG Manos Unidas',
            'ruc' => '20100000002',
            'descripcion' => 'Proyectos sociales y educativos en la region.',
            'correo_contacto' => 'contacto@manosunidas.test',
        ]);

        // un coordinador por organizacion
        $coordCruzRoja = Coordinador::create([
            'user_id' => User::where('email', 'coordinador@voluntariado.test')->first()->id,
            'organizacion_id' => $cruzRoja->id,
            'telefono' => '962000001',
            'cargo' => 'Jefe de voluntariado',
        ]);

        $coordManosUnidas = Coordinador::create([
            'user_id' => User::where('email', 'coordinador2@voluntariado.test')->first()->id,
            'organizacion_id' => $manosUnidas->id,
            'telefono' => '962000002',
            'cargo' => 'Coordinadora de proyectos',
        ]);
        // habilidades que se van a pedir en las convocatorias
        $primerosAuxilios = Habilidad::where('nombre', 'Primeros auxilios')->first();
        $docencia = Habilidad::where('nombre', 'Docencia')->first();
        $manejoGrupos = Habilidad::where('nombre', 'Manejo de grupos')->first();
        $cocina = Habilidad::where('nombre', 'Cocina')->first();

        $conv1 = Convocatoria::create([
            'organizacion_id' => $cruzRoja->id,
            'coordinador_id' => $coordCruzRoja->id,
            'actividad' => 'Colecta de sangre voluntaria',
            'descripcion' => 'Apoyo en el registro y orientacion de donantes.',
            'fecha_actividad' => '2026-11-21 08:00:00',
            'ubicacion' => 'Huanuco',
            'cupos' => 20,
            'plazo_postulacion' => '2026-11-19',
            'perfil_requerido' => 'Mayor de 18 anos.',
            'estado' => 'publicada',
        ]);
        $conv1->habilidades()->attach([$primerosAuxilios->id]);

        $conv2 = Convocatoria::create([
            'organizacion_id' => $cruzRoja->id,
            'coordinador_id' => $coordCruzRoja->id,
            'actividad' => 'Taller de primeros auxilios en colegios',
            'descripcion' => 'Ensenar tecnicas basicas de primeros auxilios a escolares.',
            'fecha_actividad' => '2026-11-28 09:00:00',
            'ubicacion' => 'Amarilis',
            'cupos' => 10,
            'plazo_postulacion' => '2026-11-25',
            'perfil_requerido' => 'Estudiantes de ciencias de la salud.',
            'estado' => 'publicada',
        ]);
        $conv2->habilidades()->attach([$primerosAuxilios->id, $docencia->id]);

        $conv3 = Convocatoria::create([
            'organizacion_id' => $manosUnidas->id,
            'coordinador_id' => $coordManosUnidas->id,
            'actividad' => 'Reforzamiento escolar para primaria',
            'descripcion' => 'Clases de apoyo en matematica y comunicacion.',
            'fecha_actividad' => '2026-12-05 15:00:00',
            'ubicacion' => 'Amarilis',
            'cupos' => 15,
            'plazo_postulacion' => '2026-12-01',
            'perfil_requerido' => null,
            'estado' => 'publicada',
        ]);
        $conv3->habilidades()->attach([$docencia->id, $manejoGrupos->id]);

        $conv4 = Convocatoria::create([
            'organizacion_id' => $manosUnidas->id,
            'coordinador_id' => $coordManosUnidas->id,
            'actividad' => 'Olla comun en Pillco Marca',
            'descripcion' => 'Preparacion y reparto de almuerzos a familias.',
            'fecha_actividad' => '2026-12-12 10:00:00',
            'ubicacion' => 'Pillco Marca',
            'cupos' => 25,
            'plazo_postulacion' => '2026-12-10',
            'perfil_requerido' => null,
            'estado' => 'publicada',
        ]);
        $conv4->habilidades()->attach([$cocina->id]);

        // esta queda en borrador, no debe aparecer al voluntario
        Convocatoria::create([
            'organizacion_id' => $manosUnidas->id,
            'coordinador_id' => $coordManosUnidas->id,
            'actividad' => 'Campana navidena de juguetes',
            'descripcion' => 'Recoleccion y entrega de juguetes.',
            'fecha_actividad' => '2026-12-20 09:00:00',
            'ubicacion' => 'Huanuco',
            'cupos' => 30,
            'plazo_postulacion' => '2026-12-15',
            'perfil_requerido' => null,
            'estado' => 'borrador',
        ]);
    }
}