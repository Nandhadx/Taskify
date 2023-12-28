<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProjectInvitation extends Mailable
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
        return $this->view('emails.project_invitation');
    }
}
