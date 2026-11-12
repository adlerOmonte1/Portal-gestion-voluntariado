<?php

namespace Database\Seeders;

use App\Models\Convocatoria;
use App\Models\Habilidad;
use App\Models\Postulacion;
use App\Models\User;
use App\Models\Voluntario;
use Illuminate\Database\Seeder;

class PostulacionSeeder extends Seeder
{
    public function run(): void
    {
        // voluntarios extra para que el coordinador tenga postulaciones que evaluar
        $personas = [
            ['name' => 'Ana Gomez', 'email' => 'ana@voluntariado.test', 'telefono' => '961111111'],
            ['name' => 'Luis Fernandez', 'email' => 'luis@voluntariado.test', 'telefono' => '962222222'],
            ['name' => 'Rosa Medina', 'email' => 'rosa@voluntariado.test', 'telefono' => '963333333'],
        ];
        $colecta = Convocatoria::where('actividad', 'Colecta de sangre voluntaria')->first();
        $reforzamiento = Convocatoria::where('actividad', 'Reforzamiento escolar para primaria')->first();
        $primerosAuxilios = Habilidad::where('nombre', 'Primeros auxilios')->first();
        foreach ($personas as $persona) {
            $usuario = User::factory()->create([
                'name' => $persona['name'],
                'email' => $persona['email'],
                'rol' => 'voluntario',
            ]);

            $voluntario = Voluntario::create([
                'user_id' => $usuario->id,
                'telefono' => $persona['telefono'],
            ]);

            $voluntario->habilidades()->attach([$primerosAuxilios->id]);

            // los tres postulan a la colecta de Cruz Roja
            Postulacion::create([
                'voluntario_id' => $voluntario->id,
                'convocatoria_id' => $colecta->id,
                'estado' => 'pendiente',
                'fecha_postulacion' => now(),
            ]);
        }
        // una postulacion a Manos Unidas, no la debe ver el coordinador de Cruz Roja
        $rosa = User::where('email', 'rosa@voluntariado.test')->first()->voluntario;

        Postulacion::create([
            'voluntario_id' => $rosa->id,
            'convocatoria_id' => $reforzamiento->id,
            'estado' => 'pendiente',
            'fecha_postulacion' => now(),
        ]);
    }
}