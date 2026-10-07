<?php

namespace App\Enum;

enum StatusEnum: string
{
    case PENDIENTE = 'pendiente';
    case SOLICITADO = 'solicitado';
    case APROBADO = 'aprobado';
    case ACTIVO = 'activo';
    case CANCELADO = 'cancelado';
    case COMPLETO = 'completo';
    case MOROSO = 'moroso';
    case PAGADO = 'pagado';
    case VENCIDO = 'vencido';
    case PARCIALMENTE_PAGADO = 'parcialmente-pagado';
    case ABIERTO = 'abierto';
    case CERRADO = 'cerrado';

    public static function getStatuses(): array
    {
        return [
            self::PENDIENTE->value,
            self::SOLICITADO->value,
            self::APROBADO->value,
            self::ACTIVO->value,
            self::CANCELADO->value,
            self::COMPLETO->value,
            self::MOROSO->value,
            self::PAGADO->value,
            self::VENCIDO->value,
            self::PARCIALMENTE_PAGADO->value,
            self::ABIERTO->value,
            self::CERRADO->value,
        ];
    }
}
