<?php

namespace Database\Seeders;

use App\Models\InstallmentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InstallmentTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $installmentTypes = [
            ['name' => 'Semanal', 'slug' => 'semanal', 'interval_days' => 7, 'total' => 7],
            ['name' => 'Diario', 'slug' => 'diario', 'interval_days' => 1, 'total' => 44],
            ['name' => 'Quincenal', 'slug' => 'quincenal', 'interval_days' => 15, 'total' => 22],
            ['name' => 'Mensual', 'slug' => 'mensual', 'interval_days' => 30, 'total' => 12],
        ];

        foreach ($installmentTypes as $installmentType) {
            InstallmentType::firstOrCreate([
                'slug' => $installmentType['slug']
            ], [
                'name' => $installmentType['name'],
                'interval_days' => $installmentType['interval_days'],
                'total' => $installmentType['total']
            ]);
        }
    }
}
