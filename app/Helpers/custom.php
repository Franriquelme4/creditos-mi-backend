<?php


use Illuminate\Support\Carbon;
use App\Models\Holiday;

if (!function_exists('formateaFecha')) {
    /**
     * Formatea una fecha a algún formato en específico.
     * @param $fecha
     * @param $formato
     * @return null|string
     */
    function formateaFecha($fecha, $formato)
    {
        try {
            return !is_null($fecha) ? Carbon::parse($fecha)->format($formato) : null;
        } catch (Exception $exception) {
            return null;
        }
    }
}


if (!function_exists('generateDays')) {
    function generateDays($cantidad)
    {
        try {
            $init = Carbon::now();
            $response = [];
            for ($i=0; $i<$cantidad; $i++) {
                $response[] = Carbon::parse($init)->addDays($i)->format('Y-m-d 00:00:00');
            }
            return $response;
        } catch (Exception $exception) {
            return null;
        }
    }
}

if (!function_exists('isHoliday')) {
    function isHoliday(string $date): bool
    {
        return Holiday::isHoliday($date);
    }
}
