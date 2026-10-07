<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Holiday;
use Illuminate\Database\Seeder;

class HolidaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $holidays = [
            [
                'name' => 'Año Nuevo',
                'date' => '2026-01-01',
            ],
            [
                'name' => 'Día de los Héroes',
                'date' => '2026-03-01',
            ],
            [
                'name' => 'Jueves Santo',
                'date' => '2026-04-02',
            ],
            [
                'name' => 'Viernes Santo',
                'date' => '2026-04-03',
            ],
            [
                'name' => 'Día del Trabajador',
                'date' => '2026-05-01',
            ],
            [
                'name' => 'Independencia Nacional',
                'date' => '2026-05-14',
            ],
            [
                'name' => 'Día de la Independencia / Día de la Madre',
                'date' => '2026-05-15',
            ],
            [
                'name' => 'Día de la Paz del Chaco',
                'date' => '2026-06-12',
            ],
            [
                'name' => 'Jura de la Constitución Nacional',
                'date' => '2026-06-20',
            ],
            [
                'name' => 'Fundación de Asunción',
                'date' => '2026-08-15',
            ],
            [
                'name' => 'Victoria de Boquerón',
                'date' => '2026-09-29',
            ],
            [
                'name' => 'Virgen de Caacupé',
                'date' => '2026-12-08',
            ],
            [
                'name' => 'Navidad',
                'date' => '2026-12-25',
            ],
        ];

        foreach ($holidays as $holiday) {
            Holiday::firstOrCreate([
                'date' => $holiday['date'],
            ], $holiday);
        }
    }
}

