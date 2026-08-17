<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NovaPrijava extends Mailable
{
    use Queueable, SerializesModels;

    public $podaci;

    public function __construct($podaci)
    {
        $this->podaci = $podaci;
    }

    public function build()
    {
        return $this
            ->subject('Nova prijava za vikend malih plivača')
            ->view('emails.nova-prijava');
    }
}