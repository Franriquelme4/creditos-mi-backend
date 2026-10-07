<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['name' => 'Pendiente', 'slug' => 'pendiente'],
            ['name' => 'Solicitado', 'slug' => 'solicitado'],
            ['name' => 'Aprobado', 'slug' => 'aprobado'],
            ['name' => 'Activo', 'slug' => 'activo'],
            ['name' => 'Cancelado', 'slug' => 'cancelado'],
            ['name' => 'Completado', 'slug' => 'completado'],
            ['name' => 'Moroso', 'slug' => 'moroso'],
            ['name' => 'Pagado', 'slug' => 'pagado'],
            ['name' => 'Vencido', 'slug' => 'vencido'],
            ['name' => 'Parcialmente pagado', 'slug' => 'parcialmente-pagado'],
            ['name' => 'Abierto', 'slug' => 'abierto'],
            ['name' => 'Cerrado', 'slug' => 'cerrado'],
        ];

        foreach ($statuses as $status) {
            Status::firstOrCreate([
                'slug' => $status['slug']
            ], [
                'name' => $status['name']
            ]);
        }
    }
}
