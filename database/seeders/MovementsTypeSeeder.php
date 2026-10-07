<?php

namespace Database\Seeders;

use App\Models\MovementType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MovementsTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $movementTypes = [
            ['name' => 'INCOME', 'slug' => 'INCOMES'],
            ['name' => 'DISPACHES', 'slug' => 'DISPACHES'],
        ];
        foreach ($movementTypes as $movementType) {
            MovementType::create($movementType);
        }
    }
}
