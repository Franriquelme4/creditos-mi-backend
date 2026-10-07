<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class VoucherAppointmentComercialMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $queue;
    protected $appointment;


    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
        $this->queue = 'email';
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $data['appointment'] = $this->appointment;
        $data['client_name'] = $this->appointment->client->name;
        $data['comercial_name'] = $this->appointment->user->name;
        $data['comercial_timezone'] = $this->appointment->user_timezone;
        $data['client_name'] = $this->appointment->client->name;
        $data['client_email'] = $this->appointment->client->email;
        $data['client_timezone'] = $this->appointment->client_timezone;
        $data['date'] = Carbon::parse($this->appointment->start_time)->setTimezone($this->appointment->user_timezone)->format("d/m/Y");
        $data['hour'] = Carbon::parse($this->appointment->start_time)->setTimezone($this->appointment->user_timezone)->format("h:i a");
        $data['client_date'] = Carbon::parse($this->appointment->start_time)->setTimezone($this->appointment->client_timezone)->format("d/m/Y");
        $data['client_hour'] = Carbon::parse($this->appointment->start_time)->setTimezone($this->appointment->client_timezone)->format("h:i a");
        $data['link'] = $this->appointment->link;

        return $this->markdown("emails.voucher_appointment_comercial", $data)->subject('Su cita ha sido reservada.');
    }
}
