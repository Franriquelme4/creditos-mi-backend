<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AvailabilitiesDay;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AvailabilitiesDaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $days = [
            [
                'name' => 'Lunes',
                'num' => 1
            ],
            [
                'name' => 'Martes',
                'num' => 2
            ],
            [
                'name' => 'Miercoles',
                'num' => 3
            ],
            [
                'name' => 'Jueves',
                'num' => 4
            ],
            [
                'name' => 'Viernes',
                'num' => 5
            ],
            [
                'name' => 'Sabado',
                'num' => 6
            ],
            [
                'name' => 'Domingo',
                'num' => 0
            ],
            [
                'name' => 'Feriado',
                'num' => 7
            ],


        ];

        foreach ($days as $day) {
            $availabilityDay = AvailabilitiesDay::where('name', $day['name'])->first();
            if (is_null($availabilityDay)) {
                AvailabilitiesDay::create($day);
            }
        }




    }
}
