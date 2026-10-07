<?php

namespace App\Helpers;

use NumberFormatter;

class NumberHelper
{
    public static function toWords($number, $locale = 'es')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::SPELLOUT);
        return mb_strtoupper($formatter->format($number), 'UTF-8');
    }
}
