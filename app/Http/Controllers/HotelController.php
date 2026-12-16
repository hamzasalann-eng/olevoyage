<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Pays;
use App\Ville;
use App\Hotel;
use App\Hotelimg;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Hotel_date;
use App\Hotel_includeds;
use Illuminate\Support\Facades\Auth;
use App\User;


class HotelController extends Controller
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
        try{
        $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')
        {
        $leshotels=Hotel::orderBy('id','desc')->get();
        $pays=Pays::orderBy('id','desc')->get();

      return view('hotel.affichehotel',compact('leshotels','pays'));
         }
        else
    return view('404');
}catch (\Exception $e) {
       return redirect()->route('logout');
     }
       
    }

    public function Searchhotel(Request $request){
    try{
        $pays=Pays::orderBy('id','desc')->get();
        $leshotels=Hotel::where('nom','like',$request->nom.'%')
        ->orderBy('id','desc')

        ->paginate(20);
       return view('hotel.affichehotel',compact('leshotels','pays'));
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
        $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')
        {
        $pays=Pays::all();
        $villes=Ville::all();
        return view('hotel.addhotel',compact('pays','villes'));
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

        $hotel=new Hotel();
        $hotel->nom=$request->nom;
        $hotel->contenu=$request->contenu;
        $hotel->description=$request->description;

        $hotel->prix=$request->prix;
        $hotel->par=$request->par;
            $hotel->Jour=$request->jour;
             $hotel->Nuit=$request->nuit;
             $hotel->jusqua=$request->jusqua;
        $hotel->video=$request->video;
        $hotel->telephone=$request->telephone;
        $hotel->classement=$request->classment;
        $hotel->pays_id=$request->idpays;
        $hotel->ville_id=$request->idville;
        $hotel->adresse=$request->adresse;
        $hotel->facbook=$request->facbook;
        $hotel->instagram=$request->Instagram;
        $hotel->gmail=$request->email;
        if($request->boit)
        $hotel->boit=$request->boit;
        if($request->piscine)
        $hotel->piscine=$request->piscine;
        if($request->jardin)
        $hotel->jardin=$request->jardin;
        if($request->salle)
        $hotel->salesport=$request->salle;
        if($request->wifi)
        $hotel->wifi=$request->wifi;

        if($request->hasFile('imagebanner'))
        {

            $image=$request->file('imagebanner');
            $name=time().rand().$image->getClientOriginalName();

            $hotel->bannerimage=$name;

            Storage::disk('public')->put($name,file_get_contents($image));

        }
        $hotel->save();

        


        if($request->image)
        {
            foreach($request->image as $value)
        {
             $hm=new Hotelimg();
             $hm->hotel_id=$hotel->id;

             if($request->hasFile('image'))
           {

               $image=$value;

               $name=time().rand().$image->getClientOriginalName();

               $hm->image=$name;

               Storage::disk('public')->put($name,file_get_contents($image));

           }

             $hm->save();
        }
      }
      if($request->includeds)
      {
          foreach($request->includeds as $value)
      {
           $si=new Hotel_includeds();
           $si->hotel_id=$hotel->id;
           $si->nom=$value;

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
        $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')
        {

        $hotel=Hotel::whereId($id)->first();

        $pays=Pays::all();
        $villes=Ville::all();
        return view('hotel.editehotel',compact('hotel','villes','pays'));
        }
        else
        return view('404');
    
      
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

        $hotel= Hotel::whereId($id)->first();
        $hotel->nom=$request->nom;
        $hotel->contenu=$request->contenu;
        $hotel->video=$request->video;
        $hotel->Jour=$request->jour;
             $hotel->Nuit=$request->nuit;
             $hotel->jusqua=$request->jusqua;
        $hotel->telephone=$request->telephone;
        $hotel->classement=$request->classment;
        $hotel->pays_id=$request->idpays;
        $hotel->ville_id=$request->idville;
        $hotel->adresse=$request->adresse;
        $hotel->facbook=$request->facbook;
        $hotel->instagram=$request->Instagram;
        $hotel->gmail=$request->email;
        if($request->boit)
        $hotel->boit=$request->boit;
        else
            $hotel->boit=0;

        if($request->piscine)
        $hotel->piscine=$request->piscine;
        else{
            $hotel->piscine=0;
        }
        if($request->jardin)
        $hotel->jardin=$request->jardin;
        else
         $hotel->jardin=0;
        if($request->salle)
        $hotel->salesport=$request->salle;
        else
        $hotel->salesport=0;
        if($request->wifi)
        $hotel->wifi=$request->wifi;
        else
        $hotel->wifi=0;
        $hotel->statut=$request->statut;

        if($request->hasFile('imagebanner'))
        {
            $image=$request->file('imagebanner');
            $name=time().rand().$image->getClientOriginalName();

            $hotel->bannerimage=$name;

            Storage::disk('public')->put($name,file_get_contents($image));

        }
        $hotel->save();
        if($request->image)
        {
            foreach($request->image as $value)
        {
             $hm=new Hotelimg();
             $hm->hotel_id=$hotel->id;

             if($request->hasFile('image'))
           {

               $image=$value;

               $name=time().rand().$image->getClientOriginalName();

               $hm->image=$name;

               Storage::disk('public')->put($name,file_get_contents($image));
           }


             $hm->save();
        }
      }

      if($request->includeds)
      {
          foreach($request->includeds as $value)
      {
           $si=new Hotel_includeds();
           $si->hotel_id=$hotel->id;
           $si->nom=$value;

           $si->save();
      }
    }
        return redirect()->back()->with('warning','Bien Modifie');

    }
   public function deleteimages($id)
   {
    $hm= Hotelimg::whereId($id)->first();
    $hm->delete();
    return response()->json('bien');
   }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       

            $hotel=Hotel::whereId($id)->first();
            DB::table('hotelimgs')->where('hotel_id', $id)->delete();
            DB::table('hotel_includeds')->where('hotel_id', $id)->delete();

            $hotel->delete();
            return redirect()->back()->with('danger','Bien supprimer');
            

    }
    public  function deleteincludehotels($id)
    {
      DB::table('hotel_includeds')->where('id', $id)->delete();
      return response()->json('bien');
    }
}
