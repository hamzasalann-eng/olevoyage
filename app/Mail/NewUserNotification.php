<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Exception;
class NewUserNotification extends Mailable
{
    use Queueable, SerializesModels;
    public $var;
    public $titre;
    public $nomcomplet;
    public $tel;
 public $dateStart;
 public $dateEnd;



    /**
     * Create a new message instance.
     *
     * @return void
     */
     public function __construct($name,$telephone,$titre,$datedebut,$datefin)
      {

              $this->titre=$titre;
               $this->tel=$telephone;
               $this->nomcomplet=$name;
                $this->dateStart=$datedebut;
                 $this->dateEnd=$datefin;

             

                 
        }

    /**
     * Build the message.
     *
     * @return $this
     */
     public function build()
     {
                try {
         return $this->subject('message')->text('mail')
                     ->with([
                        'nomcomplet' => $this->nomcomplet,
                        'tel' => $this->tel,
                        'titre' => $this->titre,
                        'dateStart' => $this->dateStart,
                        'dateEnd' => $this->dateEnd,
                    ]);
 } catch (\Exception $e) {
        // Affiche le message d'erreur dans le log
       dd($e->getMessage());
    }

     }

}
			