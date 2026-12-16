<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Reservation_hotel;
use Illuminate\Support\Facades\Auth;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
class ReservationhoteleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    
    public function index()
    {
        $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')
        {
        
         $reservationhotel=Reservation_hotel::orderBy('id','desc')->paginate(25);
           return view('ReservationHotele.afficher',compact('reservationhotel'));
    }
    else
      return view('404');
  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
 protected function guard()
    {
        return Auth::guard();
    }

    public function store(Request $request)
    {
  dd('hamza');
      if(Auth::guest())
      {
        $this->validate($request, [
          'name' => ['required', 'string', 'max:255'],
          'telephone' => ['required', 'string', 'min:10', 'max:10'],
          'adresse' => ['required', 'string'],
          'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
          'password' => ['required', 'string', 'min:5'],

        ]);
        $use=New User();
        $use->name=$request->name;
        $use->email=$request->email;
        $use->telephone=$request->telephone;
        $use->adresse=$request->adresse;
        $use->password=Hash::make($request->password);
        $use->save();
        $this->guard()->login($use);

        
     
    
      if($request->datedebut)
      {
      $datedebut = Carbon::createFromFormat('m/d/Y', $request->datedebut)->format('Y-m-d');
      $datefin = Carbon::createFromFormat('m/d/Y', $request->datefin)->format('Y-m-d');
      }
       
      $payment=Payment::all();
      $somme=0;
      $sejour=Sejour::whereId($request->idsejour)->first();
      $date=Sejourdate::whereId($request->iddate)->first();
      $date1=Carbon::parse($date->dateDebut);
      $date2=Carbon::parse($date->dateFin);
      $reservation = new  Reservation();
      $reservation->user_id=$use->id;
      $reservation->sejourdate_id=$date->id;
      $reservation->sejour_id=$request->idsejour;
   
      $reservation->datedebut=$date1;
      $reservation->datefin=$date2;
      $reservation->dateivertissement=Carbon::parse($date1)->subDay(3);
     
      $reservation->save();

           

      for($i=0;$i<$request->nbchamber;$i++)
      {
         $chamber=new Chamber_reservation();
         $chamber->reservation_id=$reservation->id;
         $chamber->nbadulte=$request->nbadulte[$i];
         $chamber->nbenfant=$request->nberenfant[$i];
         $chamber->nbenfanteme=$request->nbemeenfant[$i];
         $chamber->nbbebe=$request->nbbebe[$i];

         foreach($sejour->tarifs as $v)
         {
           if($request->vu[$i]===$v->prix)
           {
               $chamber->vu=$v->nom;
               $somme=$somme+$v->prix*$sejour->nuit;
        
                break;
           }
        }

           foreach($sejour->includeds as $v)
           {
             
             if($request->option[$i]==$v->prix)
             {
              
                 $chamber->options=$v->nom;
                 $somme=$somme+$v->prix;
          
                  break;
             }
 
           }
      if($request->nbadulte[$i]==1)
      {
        $somme=$somme+$date->singel;
      }
      if($request->nbadulte[$i]==2)
      {
        $somme=$somme+$date->deuble*2;
      }
      if($request->nbadulte[$i]==3)
      {
        $somme=$somme+$date->Triple*3;
      }
     $somme=$somme+$request->nberenfant[$i]*$date->preenfant;
     $somme=$somme+$request->nbemeenfant[$i]*$date->emeenfant;
     $somme=$somme+$request->nbbebe[$i]*$date->bébé;

         $chamber->save();

     }
       
               
        

    $reservation->Totale=$somme;
    $reservation->save();
    return redirect('/resevation/payment');
      }
      else{

     
    
      if($request->datedebut)
      {
      $datedebut = Carbon::createFromFormat('m/d/Y', $request->datedebut)->format('Y-m-d');
      $datefin = Carbon::createFromFormat('m/d/Y', $request->datefin)->format('Y-m-d');
      }
       
      $payment=Payment::all();
      $somme=0;
      $sejour=Sejour::whereId($request->idsejour)->first();
      $date=Sejourdate::whereId($request->iddate)->first();
      $date1=Carbon::parse($date->dateDebut);
      $date2=Carbon::parse($date->dateFin);
      $reservation = new  Reservation();
      $reservation->user_id=Auth::user()->id;
      $reservation->sejourdate_id=$date->id;
      $reservation->sejour_id=$request->idsejour;
   
      $reservation->datedebut=$date1;
      $reservation->datefin=$date2;
      $reservation->dateivertissement=Carbon::parse($date1)->subDay(3);
      $reservation->save();

           

      for($i=0;$i<$request->nbchamber;$i++)
      {
         $chamber=new Chamber_reservation();
         $chamber->reservation_id=$reservation->id;
         $chamber->nbadulte=$request->nbadulte[$i];
         $chamber->nbenfant=$request->nberenfant[$i];
         $chamber->nbenfanteme=$request->nbemeenfant[$i];
         $chamber->nbbebe=$request->nbbebe[$i];

         foreach($sejour->tarifs as $v)
         {
           if($request->vu[$i]===$v->prix)
           {
               $chamber->vu=$v->nom;
               $somme=$somme+$v->prix*$sejour->nuit;
        
                break;
           }
        }

           foreach($sejour->includeds as $v)
           {
             
             if($request->option[$i]==$v->prix)
             {
              
                 $chamber->options=$v->nom;
                 $somme=$somme+$v->prix;
          
                  break;
             }
 
           }
      if($request->nbadulte[$i]==1)
      {
        $somme=$somme+$date->singel;
      }
      if($request->nbadulte[$i]==2)
      {
        $somme=$somme+$date->deuble*2;
      }
      if($request->nbadulte[$i]==3)
      {
        $somme=$somme+$date->Triple*3;
      }
     $somme=$somme+$request->nberenfant[$i]*$date->preenfant;
     $somme=$somme+$request->nbemeenfant[$i]*$date->emeenfant;
     $somme=$somme+$request->nbbebe[$i]*$date->bébé;

         $chamber->save();

     }
       
               
        

    $reservation->Totale=$somme;
    $reservation->save();
    return redirect('/resevation/payment');
  }


    }

    public function payment()
    {
      $user=User::where('id',(Auth::user()->id))->first();
      $reservation=Reservation::where('user_id',$user->id)->orderBy('id','desc')->first();
  
      
      $payment=Payment::all();

      return view('paymentreservation',compact('reservation','payment'));


    }

    public function updatepayment(Request $request )
    {
      $user=User::where('id',(Auth::user()->id))->first();
      $reservation=Reservation::where('user_id',$user->id)->orderBy('id','desc')->first();
      $reservation->Payments=$request->Payments ;
      \Mail::to($user->email)->send(new \App\Mail\Mailreservation($reservation));
      $reservation->lieuxdepart=$request->lieuxdepart;

      $reservation->save();
     
      return view('facturesejour',compact('reservation'));

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')
        {
        $reservation=Reservation_hotel::whereId($id)->first();

      $reservation->Avance=$request->Avance;
        $reservation->Totale=$request->totale;
      if($reservation->Totale==$reservation->Avance)
      {
          $reservation->statut='Payé';
      }
      else
      {
          $reservation->statut='Confirmé';
      }
      $reservation->save();
      return back();
    }
    else
      return view('404');
  
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
          $reservation=Reservation_hotel::whereId($id)->first();
                  $reservation->delete();
                  return redirect()->back()->with('danger','Bien supprimer');
    }

     public function reservationrefuser($id)
    {
        $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')
        {

        $reservation=Reservation_hotel::whereId($id)->first();
        $reservation->statut='refuser';
        $reservation->save();
        return back();
        }
    else
      return view('404');

    }

    public function reservationaccepter($id)
    {
        $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')
        {
        $reservation=Reservation_hotel::whereId($id)->first();
        $reservation->statut='Confirmé';
        $reservation->save();
        \Mail::to($reservation->user->email)->send(new \App\Mail\Mailreservation($reservation));

        return back();
    }
    else
      return view('404');
  

    }
}
