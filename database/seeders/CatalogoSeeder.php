<?php

namespace Database\Seeders;

use App\Models\Habilidad;
use App\Models\Interes;
use Illuminate\Database\Seeder;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $habilidades = ['Primeros auxilios', 'Docencia', 'Cocina', 'Manejo de grupos', 'Redes sociales'];
        foreach ($habilidades as $nombre) {
            Habilidad::create(['nombre' => $nombre]);
        }
        $intereses = ['Salud', 'Medio ambiente', 'Animales', 'Adultos mayores', 'Deporte'];
        foreach ($intereses as $nombre) {
            Interes::create(['nombre' => $nombre]);
        }
    }
}