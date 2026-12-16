<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Surmesure;

use Carbon\Carbon;
class SurmesurController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    public function store(Request $request)
    {
          $datedebut = Carbon::createFromFormat('m/d/Y', $request->datedebut)->format('Y-m-d');
        $datefin = Carbon::createFromFormat('m/d/Y', $request->datefin)->format('Y-m-d');
        

        $Surmesure=new Surmesure();
        $Surmesure->nom =$request->nom;
        $Surmesure->email =$request->email;
        $Surmesure->téléphone =$request->téléphone;
        $Surmesure->ville_id  =$request->ville;
        $Surmesure->type_hotel  =$request->type_hotel ;
        $Surmesure->chambres =$request->chambres;
        $Surmesure->datedebut =$datedebut;
        $Surmesure->datefin =$datefin;
        $Surmesure->description =$request->description;
      
        $Surmesure->save();

    return redirect()->back()->with('success','Votre demande a été envoyé');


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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

      public function Surmesurrefuser($id)
    {
         $Surmesure= Surmesure::whereId($id)->first();

        $Surmesure->statut=3;

        $Surmesure->save();

        return redirect()->back();


    }
      public function Surmesuraccepter($id)
    {
        $Surmesure= Surmesure::whereId($id)->first();

        $Surmesure->statut=2;

        $Surmesure->save();

        return redirect()->back();

    }


}
