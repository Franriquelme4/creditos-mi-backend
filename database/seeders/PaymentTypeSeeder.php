<?php

namespace Database\Seeders;

use App\Models\PaymentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentTypes = [
            [
                'name' => 'Efectivo',
                'slug' => 'efectivo'
            ],
            [
                'name' => 'Transferencia',
                'slug' => 'transferencia'
            ],
            [
                'name' => 'Giros',
                'slug' => 'giro'
            ],
        ];

        foreach ($paymentTypes as $paymentType) {
            PaymentType::updateOrCreate(
                ['slug' => $paymentType['slug']],
                ['name' => $paymentType['name']]
            );
        }
    }
}
