<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\User;
use App\Sejour;
use App\Hotel;
use App\Categorie;
use App\Payment;
use App\Sejourdate;
use PDF;
use App\Pays;
use App\Ville;
use App\Reservation;
use App\Reservation_hotel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Route;


use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */


    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
     try{ 
           

      
        $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')

  
     
        {



               $sejour=Sejour::where('statut','public')->get();
                 $client=User::where('role','client')->get();
                 $hotel=Hotel::where('statut','public')->get();
                 $reservationHotel=Reservation_hotel::where('statut','Confirmé')->orwhere('statut','Payé')->get();
                 $reservation=Reservation::where('statut','Confirmé')->orwhere('statut','Payé')->get();
               
                 $newsejour=Sejour::where('statut','public')->orderBy('id','desc')->take(6)->get();
 $now = Carbon::now();
                 $datesystem=$now->format('Y-m-d');
               
                  $reservationinv=Reservation::where('dateivertissement','<=',$datesystem)
                  ->where('datedebut','>=',$datesystem)
                  ->where('statut','<>','En traitement')
                  
                  ->get();	
            return view('admin.Dashboard',compact('user','sejour','hotel','reservationHotel','client','reservation','newsejour','reservationinv'));

        }
        else
        {
            $villes=Ville::all();
         $voyageorganisers=Sejour::where('Categorie_id',1)->orderBy('id','desc')->where('statut','public')->where('top',1)->where('is_delete',0)->get();

          $hotel=Hotel::orderBy('id','desc')->where('statut','public')->get();
            $voyagealacarts=Sejour::where('Categorie_id',2)->orderBy('id','desc')->where('statut','public')->where('top',1)->get();
          $packs=Sejour::where('Categorie_id',9)->orderBy('updated_at','desc')->where('pays_id',1)->where('statut','public')->where('top',1)->where('is_delete',0)->get();
       $packsetranger=Sejour::where('Categorie_id',6)->where('pays_id','<>',1)->orderBy('id','desc')->where('statut','public')->where('top',1)->where('is_delete',0)->get();

$offres=Sejour::where('Categorie_id',3)->where('pays_id','<>',1)->orderBy('id','desc')->where('statut','public')->where('top',1)->where('is_delete',0)->get();

        return view('home',compact('voyageorganisers','hotel','voyagealacarts','user','villes','packs','packsetranger','offres'));
      }
    } catch (\Exception $e) {

         return redirect()->route('logout');
    }

    }

    public function welcome()
    {

          $voyageorganisers=Sejour::where('Categorie_id',1)->orderBy('updated_at','desc')->where('statut','public')->where('top',1)->where('is_delete',0)->get();

            $hotel=Hotel::orderBy('updated_at','desc')->where('statut','public')->get();
              $voyagealacarts=Sejour::where('Categorie_id',2)->orderBy('updated_at','desc')->where('statut','public')->where('top',1)->where('is_delete',0)->get();
              $villes=Ville::all();
              $packs=Sejour::where('Categorie_id',9)->orderBy('updated_at','desc')->where('pays_id',1)->where('statut','public')->where('top',1)->where('is_delete',0)->get();

              $packsetranger=Sejour::where('Categorie_id',6)->where('pays_id','<>',1)->orderBy('updated_at','desc')->where('statut','public')->where('top',1)->where('is_delete',0)->get();

              $aidelfitre=Sejour::where('Categorie_id',10)->orderBy('updated_at','desc')->where('statut','public')->where('top',1)->where('is_delete',0)->get();
              $catosm = Categorie::where('id', 10)->pluck('nom')->first();



$offres=Sejour::where('Categorie_id',3)->where('pays_id','<>',1)->orderBy('updated_at','desc')->where('statut','public')->where('top',1)->where('is_delete',0)->get();


        return view('welcome',compact('voyageorganisers','hotel','voyagealacarts','villes','packs','packsetranger','aidelfitre','offres','catosm'));


    }
    public function detail($nom)
    {

      try{
       $voyageorganiser=Sejour::where('id',$nom)->orWhere('titre_url',$nom)->where('is_delete',0)->first();
      if($voyageorganiser->categorie_id==100)
       {
          $voyageorganisers=Sejour::where('Categorie_id',$voyageorganiser->categorie->id)->where('statut','public')->orderBy('id','desc')->get();
        
         $now = Carbon::now();
        $datesystem=$now->format('Y-m-d');
         return view(' sejour.detailparck',compact('voyageorganiser','voyageorganisers','datesystem'));

       }
       else
       {
            $voyageorganisers=Sejour::where('Categorie_id',$voyageorganiser->categorie->id)->where('is_delete',0)->where('statut','public')->orderBy('id','desc')->get();
        
         $now = Carbon::now();
        $datesystem=$now->format('Y-m-d');
         return view(' sejour.detail',compact('voyageorganiser','voyageorganisers','datesystem'));
      }

      
   
    }catch (\Exception $e){
          return redirect('/');
        }
    }

public function listsejour($nom)
    {
          try{

        
      $pays=Pays::where('nom',$nom)->first();
      $sejours=Sejour::where('pays_id',$pays->id)->where('categorie_id',1)->where('statut','public')->where('is_delete',0)->orderBy('id','desc')->get();
      
      $categoriess=Categorie::all();
          }catch (\Exception $e){
            return redirect('/');
          }
    return view('listtour',compact('pays','categoriess','sejours'));
    }

public function listsejourvoyagesalacarte($nom)
    {
          try{

        
      $pays=Pays::where('nom',$nom)->first();
      $sejours=Sejour::where('pays_id',$pays->id)->where('categorie_id',6)->where('statut','public')->where('is_delete',0)->orderBy('id','desc')->get();
      
      $categoriess=Categorie::all();
          }catch (\Exception $e){
            return redirect('/');
          }
    return view('listtour',compact('pays','categoriess','sejours'));
    }

public function Voyagespromo($nom)
    {
          try{

        
      $pays=Pays::where('nom',$nom)->first();
      $sejours=Sejour::where('pays_id',$pays->id)->where('categorie_id',5)->where('statut','public')->where('is_delete',0)->orderBy('id','desc')->get();
      
      $categoriess=Categorie::all();
          }catch (\Exception $e){
            return redirect('/');
          }
    return view('listtour',compact('pays','categoriess','sejours'));
    }





 public function listsejourparcategorie($nom)
    {
      try{
         if($nom=='Sansvisa')
{
  $categories=Categorie::where('nom',$nom)->first();
    $sejours=Sejour::where('sans_visa',1)->where('statut','public')->where('statut','public')->orderBy('id','desc')->where('is_delete',0)->get();
}
else
{
  $categories=Categorie::where('nom',$nom)->first();
    $sejours=Sejour::where('Croisiere',1)->where('statut','public')->where('statut','public')->orderBy('id','desc')->where('is_delete',0)->get();
}
       
$categoriess=Categorie::all();
  }catch (\Exception $e){
    return redirect('/');
  }
return view('listtourparcategorie',compact('categoriess','sejours'));

    }



 public function listsejourparhotel($nom)
    {
      try{
         if($nom=='maroc')
{
  $categories=Categorie::where('nom',$nom)->first();
    $sejours=Sejour::where('categorie_id',9)->where('statut','public')->where('statut','public')->orderBy('id','desc')->where('is_delete',0)->where('pays_id','=',1)->get();
}
else
{
  $categories=Categorie::where('nom',$nom)->first();
   $sejours=Sejour::where('hotel',1)->where('statut','public')->where('statut','public')->orderBy('id','desc')->where('is_delete',0)->where('pays_id','<>',1)->get();
}
       
$categoriess=Categorie::all();
  }catch (\Exception $e){
    return redirect('/');
  }
return view('listtourparcategorie',compact('categoriess','sejours'));

    }


    public function profil()
    {
      $user=User::where('id',(Auth::user()->id))->first();


        return  view('profiluser',compact('user'));
    }

  
  public function reservation($nom,$datedebut,$datefin){

      if (Auth::guest())
      {
      
        $sejour=Sejour::where('titre',$nom)->where('is_delete',0)->first();
 
        $date=Sejourdate::where('sejour_id',$sejour->id)
        ->where('dateDebut',$datedebut)
        ->where('dateFin',$datefin)
          ->where('statut',1)
       
        ->first();
        $payment=Payment::all();
        $prixtriple=json_encode($date->Triple);
        
  
        return view('reservation2',compact('prixtriple','payment','sejour','datedebut','datefin','date'));

      }
      

       else{
     
      $user=User::where('id',(Auth::user()->id))->first();
      $sejour=Sejour::where('titre',$nom)->where('is_delete',0)->first();
      $date=Sejourdate::where('sejour_id',$sejour->id)
      ->where('dateDebut',$datedebut)
      ->where('dateFin',$datefin)
    ->where('statut',1)
      ->first();
      $payment=Payment::all();
      $prixtriple=json_encode($date->Triple);
      

      return view('reservation',compact('prixtriple','user','payment','sejour','datedebut','datefin','date'));
       }
    }


  public function reservationpack($nom){
      if (Auth::guest())
      {
      
        $sejour=Sejour::where('titre',$nom)->where('is_delete',0)->first();
       
       
        
        $payment=Payment::all();
       
        
  
        return view('reservationpack2',compact('payment','sejour'));

      }
      

       else{
     
      $user=User::where('id',(Auth::user()->id))->first();
      $sejour=Sejour::where('titre',$nom)->where('is_delete',0)->first();
      
      $payment=Payment::all();
     

      return view('reservationpack',compact('user','payment','sejour'));
       }
    }
    public function detailhotel($nom)
    {
      $hotel=Hotel::whereNom($nom)->first();

       $payment=Payment::where('statut','public')->get();

       return view('hotel.detail',compact('hotel','payment'));

    }

    public function listHotel()
    {
      $hotels=Hotel::where('statut','public')->orderBy('id','desc')->get();

       return view('listHotel',compact('hotels'));

    }
     public function sejourpdf($id)
     {
         $sejour=Sejour::where('id',$id)->first();
         $pdf =PDF::loadView('sejour.sejourpdf',['sejour'=>$sejour]);

          return $pdf->download('Programme '.$sejour->titre.'.pdf');

     }

   public function rehcerchetour(Request $request)
{
    $villes = Ville::all();
  

    try {
        if ($request->pays) {
          
            if ($request->checkfilter == 1) {
                $sejours = Sejour::where('ville_id', $request->pays)
                    ->where('is_delete', 0)
                    ->where('statut', 'public')
                    ->get();
            }

            if ($request->checkfilter == 2) {
                $sejours = Sejour::where('ville_id', $request->pays)
                    ->where('hotel', 1)
                    ->where('is_delete', 0)
                    ->where('statut', 'public')
                    ->get();
            }

            if ($request->checkfilter == 3) {
                $sejours = Sejour::where('ville_id', $request->pays)
                    ->where('Croisiere', 1)
                    ->where('is_delete', 0)
                    ->where('statut', 'public')
                    ->get();
            }
        } else {
          
            if ($request->checkfilter == 1) {
                return redirect('/');
            }

            if ($request->checkfilter == 2) {
                $sejours = Sejour::where('hotel', 1)
                    ->where('is_delete', 0)
                    ->where('statut', 'public')
                    ->get();
            }

            if ($request->checkfilter == 3) {
                $sejours = Sejour::where('Croisiere', 1)
                    ->where('is_delete', 0)
                    ->where('statut', 'public')
                    ->get();
            }
        }
    } catch (\Exception $e) {
        return redirect('/');
    }

    return view('rehcerchetour', compact('villes', 'sejours'));
}

     public function multerecherch(Request $request)
     {
      
    
       $cat=$request->cate;
       if($cat)
       {

      $categories=Categorie::where('id',$cat)->first();
       }
      else{
        $cat=1;
        $categories=Categorie::where('id',$cat)->first();
      }
      $sejours=Sejour::where('categorie_id',$cat)
      ->whereBetween(DB::raw('prix'), array($request->val1,$request->val2))->get();
      $categoriess=Categorie::all();
      
      return view('multerecherchsejour',compact('categories','categoriess','sejours'));
      

     }

      public function SurMesure(Request $request)
     {
      
    $villes = Ville::all();
 
      return view('SurMesure',compact('villes'));
      

     }


}
	