<?php

namespace App\Strategies\SendEmail;

use App\Mail\VoucherAppointmentClientMail;
use App\Strategies\SendEmailInterface;
use Illuminate\Support\Facades\Mail;


class VoucherAppointmentClientStrategy implements SendEmailInterface
{

    public function getFollowingStates($hora, $destinatario, $archivo = null)
    {
        try {
            Mail::to($destinatario)->send(new VoucherAppointmentClientMail($hora));
        } catch (\Throwable $th) {
            throw $th;
            return "Error: " . json_encode($th);
        }
    }
}
