<?php

namespace App\Enum;

enum PlansTypeEnum: string
{
    case SEMANAL = 'semanal';
    case DIARIO = 'diario';


    public static function getPlansTypes(): array
    {
        return [
            self::SEMANAL->value,
            self::DIARIO->value,
        ];
    }
}
