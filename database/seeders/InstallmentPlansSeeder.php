<?php

namespace Database\Seeders;

use App\Models\InstallmentPlan;
use App\Models\InstallmentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InstallmentPlansSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get installment types
        $dailyType = InstallmentType::where('slug', 'diario')->first();
        $weeklyType = InstallmentType::where('slug', 'semanal')->first();

        if (!$dailyType || !$weeklyType) {
            $this->command->error('InstallmentTypes not found. Please run InstallmentTypesSeeder first.');
            return;
        }

        // Installment plans data
        // Format: [principal_amount, daily_installment, weekly_installment, weekly_adjustment]
        $plansData = [
            [500000, 16000, 96000, 32000],
            [700000, 22000, 132000, 44000],
            [800000, 25000, 150000, 50000],
            [1000000, 31000, 186000, 62000],
            [1200000, 38000, 228000, 76000],
            [1500000, 46000, 276000, 92000],
            [1800000, 56000, 336000, 112000],
            [2000000, 61000, 366000, 122000],
            [2500000, 76000, 456000, 152000],
            [3000000, 91000, 546000, 182000],
        ];

        foreach ($plansData as [$principalAmount, $dailyInstallment, $weeklyInstallment, $weeklyAdjustment]) {
            // Create daily plan (44 installments)
            $dailyTotalAmount = $dailyInstallment * 44;
            $dailyInterestAmount = (($dailyTotalAmount - $principalAmount) / $principalAmount) * 100;

            InstallmentPlan::firstOrCreate([
                'principal_amount' => $principalAmount,
                'installment_type_id' => $dailyType->id,
            ], [
                'installment_amount' => $dailyInstallment,
                'installment_count' => 44,
                'total_amount' => $dailyTotalAmount,
                'interest_amount' => $dailyInterestAmount,
                'adjustment' => 0,
                'active' => true,
            ]);

            // Create weekly plan (7 installments + adjustment)
            $weeklyTotalAmount = ($weeklyInstallment * 7);
            $weeklyInterestAmount = (($weeklyTotalAmount - $principalAmount) / $principalAmount) * 100;

            InstallmentPlan::firstOrCreate([
                'principal_amount' => $principalAmount,
                'installment_type_id' => $weeklyType->id,
            ], [
                'installment_amount' => $weeklyInstallment,
                'installment_count' => 7,
                'total_amount' => $weeklyTotalAmount,
                'interest_amount' => $weeklyInterestAmount,
                'adjustment' => $weeklyAdjustment,
                'active' => true,
            ]);
        }

        $this->command->info('InstallmentPlans seeded successfully!');
    }
}
