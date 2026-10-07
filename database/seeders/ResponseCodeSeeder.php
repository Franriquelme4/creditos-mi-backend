<?php

namespace Database\Seeders;

use App\Models\ResponseCode;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ResponseCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $codes = [
            $this->getCodeArray(1000, 'OK', 'OK'),
            $this->getCodeArray(1001, 'Espera', 'ESP'),
            $this->getCodeArray(1002, 'Error documento', 'ERRD'),
            $this->getCodeArray(1003, 'Error interno', 'ERRI'),
            $this->getCodeArray(1004, 'Error proveedor', 'ERRP'),
            $this->getCodeArray(1005, 'Correo autorizado no corresponde al usuario logueado', 'CANU'),
            $this->getCodeArray(1006, 'Usuario no registrado', 'PNR'),
        ];

        foreach ($codes as $code) {
            ResponseCode::firstOrCreate([
                'id' => $code['id']
            ], $code);
        }
    }

    private function getCodeArray(int $id, string $name, string $abbreviation): array
    {
        return [
            'id' => $id,
            'name' => $name,
            'abbreviation' => $abbreviation,
        ];
    }
}
