<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Newslettre extends Mailable
{
    use Queueable, SerializesModels;
     private $Sejour;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($sejour)
    {
        $this->Sejour=$sejour;
       

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
         return $this->subject('Reservation')->markdown('mailnewslettre')->with('sejour',$this->Sejour);
    }

    
}
