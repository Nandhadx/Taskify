<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $workerName;
    public $workCode;

    public function __construct($workerName, $workCode)
    {
        $this->workerName = $workerName;
        $this->workCode = $workCode;
    }

    public function build()
    {
        return $this->view('emails.Registerinvitation');
    }
}
