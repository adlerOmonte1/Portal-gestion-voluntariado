<?php

namespace Database\Seeders;
use App\Models\User;
use App\Models\Voluntario;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@voluntariado.test',
            'rol' => 'administrador',
        ]);
        User::factory()->create([
            'name' => 'Coordinador',
            'email' => 'coordinador@voluntariado.test',
            'rol' => 'coordinador',
        ]);
        User::factory()->create([
            'name' => 'Coordinador Manos Unidas',
            'email' => 'coordinador2@voluntariado.test',
            'rol' => 'coordinador',
        ]);
        $usuarioVoluntario = User::factory()->create([
            'name' => 'Voluntario',
            'email' => 'voluntario@voluntariado.test',
            'rol' => 'voluntario',
        ]);
        // cada usuario voluntario necesita su fila en la tabla voluntarios
        Voluntario::create([
            'user_id' => $usuarioVoluntario->id,
        ]);
    }
}