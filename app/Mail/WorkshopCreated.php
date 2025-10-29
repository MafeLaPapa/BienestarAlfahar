<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Program;
use App\Models\Workshop;

class WorkshopCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $workshop;
    public $program;

    public function __construct(Workshop $workshop, Program $program)
    {
        $this->workshop = $workshop;
        $this->program = $program;
    }

    public function build()
    {
        return $this->subject('Confirmación de yoga')
                    ->view('emails.workshop-created')
                    ->with([
                        'workshop' => $this->workshop,
                        'program' => $this->program,
                    ]);
    }
}
