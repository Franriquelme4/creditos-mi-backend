<?php

namespace Database\Seeders;

use App\Models\InteractionState;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InteractionStateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            $this->getItemArray('Pendiente', 'PEND'),
            $this->getItemArray('Asignada', 'ASIGN'),
            $this->getItemArray('Contestada', 'CONT'),
            $this->getItemArray('Transferida', 'TRANSF'),
            $this->getItemArray('Abandonada', 'ABAND'),
            $this->getItemArray('Finalizada', 'FIN'),
            $this->getItemArray('En Espera', 'WAIT'),
            $this->getItemArray('Delay', 'DELAY'),
        ];

        foreach ($items as $item) {
            InteractionState::firstOrCreate([
                'slug' => $item['slug']
            ], $item);
        }
    }

    private function getItemArray(string $name, string $slug): array
    {
        return [
            'name' => $name,
            'slug' => $slug
        ];
    }
}
