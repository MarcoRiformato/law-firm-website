<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $details;

    public function __construct(array $details)
    {
        $this->details = $details;
    }

    public function build()
    {
        return $this->subject('Nuova richiesta di contatto dal sito')
            ->replyTo($this->details['email'], trim($this->details['name'].' '.$this->details['surname']))
            ->view('emails.sendEmail');
    }
}
