<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MailController extends Controller
{
  public function sendMail(Request $request){

 
     $var = $request->mss;
     $email = $request->email;

     $tel = $request->telephone;
     $nomcomplet = $request->nomcomplet;

  \Mail::to('hamzasalan76@gmail.com')->send(new \App\Mail\NewUserNotification($var,$email,$nomcomplet,$tel));
  return redirect()->back()->with('success','Votre message est envoyé, nous vous contacterons le plutôt possible');

  }
}
