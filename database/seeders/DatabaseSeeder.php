<?php

namespace Database\Seeders;

use App\Models\ImageStudy;
use App\Models\User;
use App\Models\Municipality;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\StateSeeder;
use Database\Seeders\DurationSeeder;
use Database\Seeders\MunicipalitiesSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\AvailabilitiesDaySeeder;
use Database\Seeders\HolidaySeeder;
use Database\Seeders\GroupSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.xw
     */
    public function run(): void
    {

        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            InstallmentTypesSeeder::class,
            StatusSeeder::class,
            PaymentTypeSeeder::class,
            CashBoxSeeder::class,
            InstallmentPlansSeeder::class,
            HolidaySeeder::class,
        ]);
    }
}
