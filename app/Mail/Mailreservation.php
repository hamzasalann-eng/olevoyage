<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Mailreservation extends Mailable
{
    use Queueable, SerializesModels;
     private $Reservation;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($reservation)
    {
        $this->Reservation=$reservation;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        
 return $this->subject('Reservation')->markdown('mailreservation')->with('reservation',$this->Reservation);
    }
}
