<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\User;
use App\Pays;
use App\Ville;
use App\Categorie;
use Illuminate\Http\Request;
use App\Sejour;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Sejourdate;
use App\Sejourimage;
use App\Sejourtarif;
use App\Sejouroption;
use App\Sejour_included;
use App\Commentaire_sejour;
use App\Sous_commentaire;
use App\Sejour_depart;
use Carbon\Carbon;
use App\Newsletter;
use App\Log_user;




class SejourController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {


      $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')
        { 
      $pays=Pays::all();
      $sejours=Sejour::orderBy('id','desc')->where('pays_id',1)->where('is_delete',0)->paginate(15);
      $categories=Categorie::all();
      $villes=Ville::all();
      return view('sejour.afficher',compact('pays','villes','categories','sejours'));
    }
    else
      return redirect()->route('logout');
    }
    
    public function sejourletranger()
    {
      $user=User::where('id',(Auth::user()->id))->first();


        if($user->role==='admin' || $user->role==='manager')
        {
      $pays=Pays::all();
      $sejours=Sejour::orderBy('id','desc')->where('pays_id','<>',1)->where('is_delete',0)->paginate(50);
      $categories=Categorie::all();
      $villes=Ville::all();
      return view('sejour.afficher',compact('pays','villes','categories','sejours'));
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
      $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')
        {
        $pays=Pays::all();
        $categories=Categorie::all();
        $villes=Ville::all();
        $pays=Pays::all();
        return view('sejour.addsejour',compact('pays','villes','categories'));
      }
      else
        return view('404');
    
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'datesd.*' => 'required|date',
            'datesf.*' => 'required|date|after_or_equal:datesd.*',
        ]);
         
       $sejour=new Sejour();
        $sejour->titre=$request->titre;
         $sejour->titre_url=str_replace(' ','-',$request->titre);
        $sejour->contenu=$request->contenu;
        $sejour->description=$request->description;
        $sejour->video=$request->video;
        $sejour->categorie_id=$request->idcat;
        $sejour->minperssone=$request->minp;
        $sejour->maxperssone=$request->maxp;
        if($request->car)
        $sejour->parcart=$request->car;
        if($request->avion)
        $sejour->paravion=$request->avion;
        if($request->bateau)
        $sejour->parbateau=$request->bateau;

        $sejour->pays_id=$request->idpays;
        $sejour->ville_id=$request->idville;

        $sejour->prix=$request->prix;
        if ($request->has('acompte')) {
            $request->validate(['acompte'=>'nullable|integer|min:0|max:9999999']);
            if (\Illuminate\Support\Facades\Schema::hasColumn('sejours','acompte')) {
                $sejour->acompte = $request->acompte;
            } elseif ($request->filled('acompte')) {
                abort(503,'Migration du catalogue requise pour les acomptes.');
            }
        }
        $sejour->promosion=$request->promo;

        $sejour->jour=$request->jour;
        $sejour->nuit=$request->nuit;
        $sejour->code_sejour=$request->code_sejour;
  
        if($request->hasFile('imagebanner'))
        {

            $image=$request->file('imagebanner');
            $name=time().rand().$image->getClientOriginalName();

            $sejour->bannerimage=$name;

            Storage::disk('public')->put($name,file_get_contents($image));

        }
        $sejour->save();
     
$log = new Log_user();
$log->add_log('Ajouter ', 'sejour ', strval($sejour->id));


//--------------add date
if($request->datesd)
{
  for($i=1;$i<=count($request->datesd);$i++)
      {
       
             $sd=new Sejourdate();
            $sd->sejour_id=$sejour->id;
            $sd->dateDebut=$request->datesd[$i];
            $sd->dateFin=$request->datesf[$i];
            $sd->formule=$request->form[$i];
            $sd->singel=$request->singel[$i];
            $sd->deuble=$request->double[$i];
            $sd->Triple=$request->TRIPLE[$i];
            $sd->quadruple=$request->QUADRUPLE[$i];
            $sd->quintette=$request->QUINTETTE[$i];
            $sd->preenfant=$request->preENFANT[$i];
            $sd->emeenfant=$request->emeENFANT[$i];
            $sd->bébé=$request->bebe[$i];
     if($request->hasFile('companie'))
           {
               $image=$request->companie[$i];

               $name=time().rand().$image->getClientOriginalName();

               $sd->companieimg=$name;

               Storage::disk('public')->put($name,file_get_contents($image));
               

           }
            $sd->save();
           

      }
}
        //--------------add image

        if($request->images)
        {
            foreach($request->images as $value)
        {
             $si=new Sejourimage();
             $si->sejour_id=$sejour->id;

             if($request->hasFile('images'))
           {
               $image=$value;

               $name=time().rand().$image->getClientOriginalName();

               $si->image=$name;

               Storage::disk('public')->put($name,file_get_contents($image));

           }

             $si->save();
        }
      }
    //----------------------------------add tarif

      if($request->nomt)
      {
        for($i=1;$i<=count($request->nomt);$i++)
            {
                  $st=new Sejourtarif();
                  $st->sejour_id=$sejour->id;
                  $st->nom=$request->nomt[$i];
                  $st->prix=$request->prixt[$i];
                  $st->save();
            }

      }

      //----------------------------------add excursionnom

        if($request->excursionnom)
        {
          for($i=1;$i<=count($request->excursionnom);$i++)
              {
                    $st=new Sejouroption();
                    $st->sejour_id=$sejour->id;
                    $st->nom=$request->excursionnom[$i];
                    $st->prix=$request->excursionprix[$i];
                    $st->save();
              }

        }

        ////////////////////////////ADD included
        if($request->includeds)
        {
            foreach($request->includeds as $value)
        {
             $si=new Sejour_included();
             $si->sejour_id=$sejour->id;
             $si->nom=$value;

             $si->save();
        }
      }
      ////////////////////////////ADD lieux
      if($request->lieuxs)
      {
        for($i=1;$i<=count($request->lieuxs);$i++)
      {
           $si=new Sejour_depart();
           $si->sejour_id=$sejour->id;
           $si->lieux=$request->lieuxs[$i];
           $si->heurs=$request->heur[$i];

           $si->save();
      }
    }



        return redirect()->back()->with('success','Bien ajouter');


    }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
                try{
      $user=User::where('id',(Auth::user()->id))->first();
 if($user->role==='admin' || $user->role==='manager')
      {

      $sejour= Sejour::where('id',$id)->first();

      $pays=Pays::all();
      $categories=Categorie::all();
      $villes=Ville::all();

      
      return view('sejour.edite',compact('pays','villes','categories','sejour'));
     }
      else
        return view('404');
      }catch (\Exception $e) {
       return redirect()->route('logout');
     }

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
        $request->validate([
            'datesd.*' => 'required|date',
            'datesf.*' => 'required|date|after_or_equal:datesd.*',
        ]);
            try{
      $user=User::where('id',(Auth::user()->id))->first();

      if($user->role==='admin' || $user->role==='manager')
      {

      $sejour=Sejour::whereId($id)->first();
      
        $sejour->titre=$request->titre;
       $sejour->titre_url=str_replace(' ','-',$request->titre);
        $sejour->contenu=$request->contenu;
          $sejour->description=$request->description;
        $sejour->video=$request->video;
        $sejour->categorie_id=$request->idcat;
        $sejour->minperssone=$request->minp;
        $sejour->maxperssone=$request->maxp;
        $sejour->statut=$request->statut;
        if($request->car)
        $sejour->parcart=$request->car;
        else {
                $sejour->parcart=0;
        }
        if($request->avion)
        $sejour->paravion=$request->avion;
        else{
                  $sejour->paravion=0;
        }
        if($request->bateau)
        $sejour->parbateau=$request->bateau;
        else {
                $sejour->parbateau=0;
        }

        $sejour->pays_id=$request->idpays;
        $sejour->ville_id=$request->idville;

        $sejour->prix=$request->prix;
        if ($request->has('acompte')) {
            $request->validate(['acompte'=>'nullable|integer|min:0|max:9999999']);
            if (\Illuminate\Support\Facades\Schema::hasColumn('sejours','acompte')) {
                $sejour->acompte = $request->acompte;
            } elseif ($request->filled('acompte')) {
                abort(503,'Migration du catalogue requise pour les acomptes.');
            }
        }
        $sejour->promosion=$request->promo;

        $sejour->jour=$request->jour;
        $sejour->nuit=$request->nuit;
        $sejour->code_sejour=$request->code_sejour;
        
  ////////////////////////////ADD included
  if($request->includeds)
  {
      foreach($request->includeds as $value)
  {
       $si=new Sejour_included();
       $si->sejour_id=$sejour->id;
       $si->nom=$value;

       $si->save();
  }
}

        if($request->hasFile('imagebanner'))
        {

            $image=$request->file('imagebanner');
            $name=time().rand().$image->getClientOriginalName();

            $sejour->bannerimage=$name;

            Storage::disk('public')->put($name,file_get_contents($image));

        }
        $sejour->save();

$log = new Log_user();
$log->add_log('update ', 'sejour ', strval($sejour->id));


//--------------add date
       if($request->datesd)
{
   for($i=1;$i<=count($request->datesd);$i++)
      {
        $sd=new Sejourdate();
            $sd->sejour_id=$sejour->id;
            $sd->dateDebut=$request->datesd[$i];
            $sd->dateFin=$request->datesf[$i];
            $sd->formule=$request->form[$i];
            $sd->singel=$request->singel[$i];
            $sd->deuble=$request->double[$i];
            $sd->Triple=$request->TRIPLE[$i];
         
            $sd->quadruple=$request->QUADRUPLE[$i];
 $sd->quintette=$request->QUINTETTE[$i];
            $sd->preenfant=$request->preENFANT[$i];
            $sd->emeenfant=$request->emeENFANT[$i];
            $sd->bébé=$request->bebe[$i];
      if($request->hasFile('companie'))
           {
               $image=$request->companie[$i];

               $name=time().rand().$image->getClientOriginalName();

               $sd->companieimg=$name;

               Storage::disk('public')->put($name,file_get_contents($image));
               

           }
            $sd->save();

      }
}



        //--------------add image

        if($request->images)
        {
            foreach($request->images as $value)
        {
             $si=new Sejourimage();
             $si->sejour_id=$sejour->id;

             if($request->hasFile('images'))
           {

               $image=$value;

               $name=time().rand().$image->getClientOriginalName();

               $si->image=$name;

               Storage::disk('public')->put($name,file_get_contents($image));



           }



             $si->save();
        }
      }
    //----------------------------------add tarif

      if($request->nomt)
      {
        for($i=1;$i<=count($request->nomt);$i++)
            {
                  $st=new Sejourtarif();
                  $st->sejour_id=$sejour->id;
                  $st->nom=$request->nomt[$i];
                  $st->prix=$request->prixt[$i];
                  $st->save();
            }



      }


      //----------------------------------add excursionnom

        if($request->excursionnom)
        {
          for($i=1;$i<=count($request->excursionnom);$i++)
              {
                    $st=new Sejouroption();
                    $st->sejour_id=$sejour->id;
                    $st->nom=$request->excursionnom[$i];
                    $st->prix=$request->excursionprix[$i];
                    $st->save();
              }

        }

        if($request->lieuxs)
        {
          for($i=1;$i<=count($request->lieuxs);$i++)
        {
             $si=new Sejour_depart();
             $si->sejour_id=$sejour->id;
             $si->lieux=$request->lieuxs[$i];
             $si->heurs=$request->heur[$i];

             $si->save();
        }
      }

        return redirect()->back()->with('success','Bien modifier');


 }
      else
        return view('404');
      }catch (\Exception $e) {
       return redirect()->route('logout');
     }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
      $sejour= Sejour::where('id',$id)->first();
          // DB::table('sejourdates')->where('sejour_id', $id)->delete();
          // DB::table('sejour_departs')->where('sejour_id', $id)->delete();
          //   DB::table('sejourimages')->where('sejour_id', $id)->delete();
          //      DB::table('sejour_includeds')->where('sejour_id', $id)->delete();
          
          //     DB::table('sejouroptions')->where('sejour_id', $id)->delete();
          //       DB::table('sejourtarifs')->where('sejour_id', $id)->delete();
         
         //$sejour->delete();

         $sejour->is_delete=1;

         $sejour->save();

          return redirect()->back()->with('danger','Bien supprimer');
    }

    public  function deletedates($id)
    {
   $sd=Sejourdate::where('id',$id)->first();
     $sd->statut=0;
     $sd->save();
      return response()->json('bien');
    
      return response()->json('bien');
    }

    public  function deleteimagess($id)
    {
      DB::table('sejourimages')->where('id', $id)->delete();
      return response()->json('bien');
    }
    public  function deletetarifs($id)
    {
      DB::table('sejourtarifs')->where('id', $id)->delete();
      return response()->json('bien');
    }
    public  function deleteoptions($id)
    {
      DB::table('sejouroptions')->where('id', $id)->delete();
      return response()->json('bien');
    }

    public  function deletelieux($id)
    {
      DB::table('sejour_departs')->where('id', $id)->delete();
      return response()->json('bien');
    }
    public  function deleteincludesejour($id)
    {
      DB::table('sejour_includeds')->where('id', $id)->delete();
      return response()->json('bien');
    }
    

    public function Searchcategorie(Request $request){
      $pays=Pays::all();
      $sejours=Sejour::where('categorie_id',$request->idcat)->orderBy('id','desc')->where('is_delete',0)->paginate(15);
      $categories=Categorie::all();
      $villes=Ville::all();
      return view('sejour.afficher',compact('pays','villes','categories','sejours'));

    }
    public function Searchtitre(Request $request){
      $pays=Pays::all();

      $sejours=Sejour::where('titre','like','%'.$request->titre.'%')->orderBy('id','desc')->where('is_delete',0)->paginate(15);
      $categories=Categorie::all();
      $villes=Ville::all();
      return view('sejour.afficher',compact('pays','villes','categories','sejours'));

    }

    public function Searchville(Request $request)
    {
      $pays=Pays::all();
      $sejours=Sejour::where('ville_id',$request->idville)->orderBy('id','desc')->where('is_delete',0)->paginate(15);
      $categories=Categorie::all();
      $villes=Ville::all();
      return view('sejour.afficher',compact('pays','villes','categories','sejours'));

    }

    public function addcommentaire($id,Request $request){


        $user=User::where('id',(Auth::user()->id))->first();
      $commentaire=new Commentaire_sejour();
      $commentaire->commentaire=$request->commentaire;
      $commentaire->sejour_id=$id;
      $commentaire->user_id=$user->id;
      $commentaire->save();
     return back();


    }

    public function deletecommentaire($id){


        $commentaire=Commentaire_sejour::where('id',$id)->first();

      $commentaire->delete();
     return back();


    }



        public function addsouscommentaire(Request $request){

            $sous=new Sous_commentaire();
          $sous->commentaire_sejour_id=$request->idcommentaire;
          $sous->commentaire=$request->repender;

             $sous->save();
            return back();


        }


        public function stautsouscommentaire(Request $request){

            $commentaires= Commentaire_sejour::where('statut','0')->get();
            foreach ($commentaires as $key => $value) {
               $value->statut="1";
               $value->save();
            }
             return response()->json('bien');

        }

         public function updatedate(Request $request){
          $request->validate(['dated'=>'required|date','datef'=>'required|date|after_or_equal:dated']);

          $date=Sejourdate::whereId($request->iddate)->first();
          $date->dateDebut=$request->dated;
            $date->dateFin=$request->datef;
              $date->formule=$request->formule;
                $date->par=$request->par;
                  $date->prix=$request->prix;

                  $date->singel=$request->singel;
                  $date->deuble=$request->deuble;
                  $date->Triple=$request->Triple;
                  $date->quadruple=$request->quadruple;
$date->quintette=$request->quintette;
                  $date->preenfant=$request->preenfant;
                  $date->emeenfant=$request->emeenfant;
                  $date->bébé=$request->bébé;
                  $date->save();
                  return redirect()->back();
        }

  public function top(Request $request)
        {
          $sejour=Sejour::whereId($request->idsejour)->first();
          if($sejour->top==1)
          {
            $sejour->top=0;
            $sejour->save();
          }
          else
          {
            $sejour->top=1;
            $sejour->save();
          }
          return response()->json($sejour->top);
        }

  public function sansvisa(Request $request)
        {
          $sejour=Sejour::whereId($request->idsejour)->first();
          if($sejour->sans_visa==1)
          {
            $sejour->sans_visa=0;
            $sejour->save();
          }
          else
          {
            $sejour->sans_visa=1;
            $sejour->save();
          }
          return response()->json($sejour->sans_visa);
        }

 public function Croisiere(Request $request)
        {
          $sejour=Sejour::whereId($request->idsejour)->first();
          if($sejour->Croisiere==1)
          {
            $sejour->Croisiere=0;
            $sejour->save();
          }
          else
          {
            $sejour->Croisiere=1;
            $sejour->save();
          }
          return response()->json($sejour->Croisiere);
        }

 public function hotel(Request $request)
        {
          $sejour=Sejour::whereId($request->idsejour)->first();
          if($sejour->hotel==1)
          {
            $sejour->hotel=0;
            $sejour->save();
          }
          else
          {
            $sejour->hotel=1;
            $sejour->save();
          }
          return response()->json($sejour->hotel);
        }



 public function change_sejour_en_groupe(Request $request)
        {
          $sejour=Sejour::whereId($request->idsejour)->first();
          if($sejour->en_groupe==1)
          {
            $sejour->en_groupe=0;
            $sejour->save();
          }
          else
          {
            $sejour->en_groupe=1;
            $sejour->save();
          }
          return response()->json($sejour->en_groupe);
        }

 public function change_sejour_a_la_carte(Request $request)
        {
          $sejour=Sejour::whereId($request->idsejour)->first();
          if($sejour->a_la_carte==1)
          {
            $sejour->a_la_carte=0;
            $sejour->save();
          }
          else
          {
            $sejour->a_la_carte=1;
            $sejour->save();
          }
          return response()->json($sejour->a_la_carte);
        }



   public function sendwhatsapp(Request $request)
        
     {

       $users=User::where('role','client')->get();
      foreach ($users as $key => $value) {
         $str = substr($value->telephone, 1);
        echo $str .',</br>';


$params=array(
'token' => 'eoqqzedow0ykobuu',
'to' => $str,
'image' => 'https://www.olevoyages.ma/olevoyage/public/images/WhatsApp%20Image%202023-09-25%20at%2015.44.43.jpeg',
'caption' => ''
);
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.ultramsg.com/instance62758/messages/image",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_SSL_VERIFYHOST => 0,
  CURLOPT_SSL_VERIFYPEER => 0,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => http_build_query($params),
  CURLOPT_HTTPHEADER => array(
    "content-type: application/x-www-form-urlencoded"
  ),
));

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
  echo "cURL Error #:" . $err;
} else {
  echo $response;
}


      }
     
       dd('stop');
      

                         return back();
     }

}
		