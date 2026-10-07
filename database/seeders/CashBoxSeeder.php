<?php

namespace Database\Seeders;

use App\Models\CashBox;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CashBoxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // si ya existe la caja principal, no se crea
        if (CashBox::where('slug', 'caja-principal')->exists()) {
            return; // si ya existe la caja principal, no se crea
        }

        CashBox::updateOrCreate([
            'slug' => 'caja-principal',
        ], [
            'name' => 'Caja Principal',
            'description' => 'Caja principal de la empresa',
            'user_id' => 1,
            'initial_balance' => 0,
            'current_balance' => 0,
            'is_active' => true,
        ]);
    }
}
