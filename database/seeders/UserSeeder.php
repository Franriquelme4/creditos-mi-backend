<?php

namespace Database\Seeders;

use App\Models\Person;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // La persona se crea solo si falta el usuario: este seeder corre en cada arranque
        // del contenedor y antes dejaba una persona ADMIN huérfana por ejecución.
        $usuario = User::where('email', 'admin@gmail.com')->first();
        if (! is_null($usuario)) {
            return;
        }

        $person = Person::create([
            'name' => 'ADMIN',
            'last_name' => 'ADMIN',
            'document' => '123456789',
            'email' => 'admin@gmail.com',
            'phone' => '123456789',
            'address' => '123456789',
        ]);

        $usuario = User::create([
            'email' => 'admin@gmail.com',
            'username' => 'admin',
            'password' => bcrypt('123123'),
            'name' => 'ADMIN',
            'person_id' => $person->id,
        ]);
        $usuario->refresh();
        $usuario->assignRole('admin');
    }
}
