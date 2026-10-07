<?php

namespace App\Strategies\SendEmail;

use App\Mail\VoucherAppointmentComercialMail;
use App\Strategies\SendEmailInterface;
use Illuminate\Support\Facades\Mail;


class VoucherAppointmentComercialStrategy implements SendEmailInterface
{

    public function getFollowingStates($hora, $destinatario, $archivo = null)
    {
        try {
            Mail::to($destinatario)->send(new VoucherAppointmentComercialMail($hora));
        } catch (\Throwable $th) {
            throw $th;
            return "Error: " . json_encode($th);
        }
    }
}
