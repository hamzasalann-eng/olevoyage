<?php

namespace App\Http\Controllers;
use App\Exports\ExportReservation;
use Illuminate\Http\Request;
use App\Reservation;
use Illuminate\Support\Facades\Auth;
use App\User;
use App\Sejour;
use App\Sejourdate;
use Illuminate\Support\Str;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Reservation_Excursion;
use App\Sejouroption;
use Illuminate\Support\Facades\DB;
use App\Chamber_reservation;
use App\Payment;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Log_user;


class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
  
    public function index()
    {
                try{
      $user=User::where('id',(Auth::user()->id))->first();

      if($user->role==='admin' || $user->role==='manager')
      {
              $sejours=Sejour::orderBy('id','desc')->get();
         $reservation=Reservation::orderBy('id','desc')->paginate(100);
        return view('Reservation.afficher',compact('reservation','sejours','user'));
      }
      else
        return view('404');
      }catch (\Exception $e) {
       return redirect()->route('logout');
     }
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
  // protected function guard()
  //   {
  //       return Auth::guard();
  //   }

    public function storepacke(Request $request)
    {

    }


    public function store(Request $request)
    {

try{

 $sejour=Sejour::whereId($request->idsejour)->first();

  if($sejour->categorie_id==100)
  {

   
  $datedebut = Carbon::createFromFormat('m/d/Y', $request->datedebut)->format('Y-m-d');
       $datefin = Carbon::createFromFormat('m/d/Y', $request->datefin)->format('Y-m-d');
  $reservation = new  Reservation();
        $reservation->user_id=1;
       $reservation->name=$request->name;
         $reservation->email=$request->email;
         $reservation->telephone=$request->telephone;
         $reservation->adresse=$request->adresse;
       $reservation->sejourdate_id=1;
       $reservation->sejour_id=$request->idsejour;
   
       $reservation->datedebut= $datedebut;
       $reservation->datefin=$datefin;
       $reservation->nb_adulte=$request->nb_adulte;
       $reservation->nb_enfant=$request->nb_enfant;
       $reservation->nb_chamber=$request->nb_chamber;
       $reservation->dateivertissement=Carbon::parse($request->datedebut)->subDay(3);
       $reservation->Totale=0;

     $reservation->save();

     
 //      \Mail::to($reservation->email)->send(new \App\Mail\Mailreservation($reservation));
   $var='Il y a une nouvelle réservation sur le site d Ole Voyages.';
\Mail::to('ole.event@gmail.com')->send(new \App\Mail\NewUserNotification($reservation->name,$reservation->telephone,$reservation->sejour->titre,$reservation->datedebut,$reservation->datefin));
     return redirect('/resevation/payment/'.$reservation->id)->with('lead_saved',true);


  }
  else
  {


     
    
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
       $reservation->user_id=1;
      $reservation->name=$request->name;
        $reservation->email=$request->email;
        $reservation->telephone=$request->telephone;
        $reservation->adresse=$request->adresse;
      $reservation->sejourdate_id=$date->id;
      $reservation->sejour_id=$request->idsejour;
   
      $reservation->datedebut=$date1;
      $reservation->datefin=$date2;
$reservation->utmsource =$request->utmsource;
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
        $somme=$somme+$date->singel+$date->deuble;
      }
      if($request->nbadulte[$i]==2)
      {
if($sejour->categorie_id==1 && $sejour->pays_id==1)
        $somme=$somme+$date->deuble;
else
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
     // \Mail::to($reservation->email)->send(new \App\Mail\Mailreservation($reservation));
   $var='Il y a une nouvelle réservation sur le site d Ole Voyages.';
\Mail::to('ole.event@gmail.com')->send(new \App\Mail\NewUserNotification($reservation->name,$reservation->telephone,$reservation->sejour->titre,$reservation->datedebut,$reservation->datefin));
    return redirect('/resevation/payment/'.$reservation->id)->with('lead_saved',true);
      }

  }catch (\Exception $e) {
       return redirect()->route('logout');
     }
  
 
 
    }

    public function payment($id)
    {
try{
      // $user=User::where('id',(Auth::user()->id))->first();
      $reservation=Reservation::where('id',$id)->orderBy('id','desc')->first();
  
      
      $payment=Payment::where('statut','public')->get();

      return view('paymentreservation',compact('reservation','payment'));
 }catch (\Exception $e) {
       return redirect()->route('logout');
     }


    }

    public function updatepayment(Request $request )
    {
 try{
      // $user=User::where('id',(Auth::user()->id))->first();
      $reservation=Reservation::where('id',$request->reservation_id)->orderBy('id','desc')->first();
      $reservation->Payments=$request->Payments ;
      // \Mail::to($reservation->email)->send(new \App\Mail\Mailreservation($reservation));
      $reservation->lieuxdepart=$request->lieuxdepart;

      $reservation->save();
     
      return view('facturesejour',compact('reservation'));
    }catch (\Exception $e) {
       return redirect()->route('logout');
     }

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
      $reservation=Reservation::whereId($id)->first();
     
      $reservation->datedebut=$request->datedebut;
      $reservation->datefin=$request->datefin;



        $reservation->Avance=$request->Avance;
        $reservation->Totale=$request->totale;
        $reservation->dateivertissement=Carbon::parse($request->datedebut)->subDay(3);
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

                  $reservation=Reservation::whereId($id)->first();
                  DB::table('reservation__excursions')->where('reservation_id', $id)->delete();
                  
                  $reservation->delete();
                  return redirect()->back()->with('danger','Bien supprimer');

    }

    public function Searchnumero(Request $request)
    {
      $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')
        {
      $reservation =Reservation::whereId($request->code)->orderBy('id','desc')->paginate(25);
        return view('Reservation.afficher',compact('reservation'));
      }
      else
        return view('404');


    }

    public function Searchnomclient(Request $request)
    {
      $user=User::where('id',(Auth::user()->id))->first();

      if($user->role==='admin' || $user->role==='manager')
      {
  $sejours=Sejour::orderBy('id','desc')->get();
      $clients=User::where('name','like',$request->nom.'%')->orderBy('id','desc')->paginate(25);
      return view('Reservation.recharcheparNomclient',compact('clients','sejours'));

    }
    else
      return view('404');


    }

    public function facture($id)
    {
      $reservation=Reservation::whereId($id)->first();
      $pdf =PDF::loadView('Reservation.voucher',['reservation'=>$reservation]);

       return $pdf->stream($reservation->user->name.'voucher.pdf');

    }
    public function reservationrefuser($id)
    {
      $user=User::where('id',(Auth::user()->id))->first();

      if($user->role==='admin' || $user->role==='manager')
      {
        $reservation=Reservation::whereId($id)->first();
        $reservation->statut='refuser';
        $reservation->save();
  $log = new Log_user();
       $log->add_log('refuser', 'reservation', strval($reservation->id));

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
      
        $reservation=Reservation::whereId($id)->first();
        $reservation->statut='Confirmé';
        $reservation->save();
     
        $log = new Log_user();
       $log->add_log('Confirmé', 'reservation', strval($reservation->id));


    
        \Mail::to($reservation->email)->send(new \App\Mail\Mailreservation($reservation));

        return back();
      }
      else
        return view('404');

    }

    public function ReservationExcel($id)
    {
      return Excel::download(new ExportReservation($id),'listreservation.xlsx' );
    }

     public function Reservationdate($id)
     {
           $sejours=Sejour::orderBy('id','desc')->get();
       $reservation =Reservation::where('Sejourdate_id',$id)->where('statut','Confirmé')->orwhere('statut','Payé')->orderBy('id','desc')->paginate(25);
         return view('Reservation.afficher',compact('reservation','sejours'));
     }

 public function Searchsejour(Request $request)
 {
   $sejour=Sejour::whereId($request->idsejour)->first();
    
    $sejours=Sejour::orderBy('id','desc')->get();
    
    return view('Reservation.rechercheparsejour',compact('sejour','sejours'));

 }

    


}
			