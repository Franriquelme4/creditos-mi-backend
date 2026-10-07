<?php

namespace Database\Seeders;

use App\Models\Channel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChannelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            $this->getItemArray('Teléfono', 'telefono'),
            $this->getItemArray('Whatsapp', 'whatsapp'),
            $this->getItemArray('Correo', 'correo'),
            $this->getItemArray('Sms', 'sms'),
            $this->getItemArray('Chatbot', 'chatbot'),
            $this->getItemArray('Facebook', 'facebook'),
            $this->getItemArray('Instagram', 'instagram'),
        ];

        foreach ($items as $item) {
            Channel::firstOrCreate([
                'slug' => $item['slug']
            ], $item);
        }
    }

    private function getItemArray(string $name, string $slug, bool $active = true): array
    {
        return [
            'name' => $name,
            'slug' => $slug,
            'active' => $active,
        ];
    }
}
