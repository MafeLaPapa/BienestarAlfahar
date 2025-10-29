<?php

namespace App\Mail;

use App\Models\Date;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $date;
    public $massages;

    /**
     * Create a new message instance.
     *
     * @param Date $date
     * @param array $massages
     */
    public function __construct(Date $date, $massages)
    {
        $this->date = $date;
        $this->massages = $massages;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Confirmación de cita de masajes')
                    ->view('emails.appointment-created')
                    ->with([
                        'date' => $this->date,
                        'massages' => $this->massages,
                    ]);
    }
}
