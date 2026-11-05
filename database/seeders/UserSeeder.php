<?php

namespace Database\Seeders;

use App\Models\User;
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
            'name' => 'Voluntario',
            'email' => 'voluntario@voluntariado.test',
            'rol' => 'voluntario',
        ]);
    }
}
