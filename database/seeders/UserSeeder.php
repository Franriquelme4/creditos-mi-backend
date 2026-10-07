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
        // agregar el person
        $person = Person::create([
            'name' => 'ADMIN',
            'last_name' => 'ADMIN',
            'document' => '123456789',
            'email' => 'admin@gmail.com',
            'phone' => '123456789',
            'address' => '123456789',
        ]);
        $users = [
            [
                'email' => 'admin@gmail.com',
                'username' => 'admin',
                'password' => bcrypt('123123'),
                'name' => 'ADMIN',
                'person_id' => $person->id
            ],
        ];

        foreach ($users as $user) {
            $usuario = User::where('email', $user['email'])->first();
            if (is_null($usuario)) {
                $usuario = User::create($user);
                $usuario->refresh();
                $usuario->assignRole('admin');
            }
        }
    }
}
