<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\SalaryType;
use Illuminate\Database\Seeder;

class SalaryTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $salaryTypes = [
            ['name' => 'Sueldo fijo', 'description' => 'fijo', 'periodicity' => 'mensual'],
            ['name' => 'Comisionista', 'description' => 'comision', 'periodicity' => 'semanal'],
        ];
        foreach ($salaryTypes as $salaryType) {
            SalaryType::updateOrCreate(
                ['name' => $salaryType['name']],
                $salaryType
            );
        }
    }
}
