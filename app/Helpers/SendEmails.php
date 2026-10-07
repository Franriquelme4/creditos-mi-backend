<?php

namespace App\Helpers;


use App\Strategies\SendEmail\VoucherAppointmentComercialStrategy;
use App\Strategies\SendEmail\VoucherAppointmentClientStrategy;

class SendEmails
{
    const STRATEGY = [
        'voucher_appointment_comercial'=> VoucherAppointmentComercialStrategy::class,
        'voucher_appointment_client'=> VoucherAppointmentClientStrategy::class,
    ];

    public function send($state, $data, $destinatario, $archivo)
    {
        $strategyClass = SELF::STRATEGY[$state];

        return (new $strategyClass)->getFollowingStates($data, $destinatario, $archivo);
    }
}
