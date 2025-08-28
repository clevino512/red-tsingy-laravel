<?php

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $tickets;

    public function __construct($tickets)
    {
        $this->tickets = $tickets;
    }

    public function build()
    {
        $email = $this->subject('Vos tickets')
                      ->view('emails.tickets');

        foreach ($this->tickets as $ticket) {
            if ($ticket->qr_path) {
                $email->attach(storage_path('app/public/' . $ticket->qr_path));
            }
        }

        return $email;
    }
}
