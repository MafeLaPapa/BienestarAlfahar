<?php

namespace App\Mail;

use App\Models\Date;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentCancelled extends Mailable
{
    use Queueable, SerializesModels;

    public $date;

    public function __construct(Date $date)
    {
        $this->date = $date;
    }

    public function build()
    {
        return $this->subject('Cita Cancelada')
                    ->view('emails.appointment_cancelled');
    }
}
