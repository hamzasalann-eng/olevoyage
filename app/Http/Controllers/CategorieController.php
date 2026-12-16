<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Categorie;
use App\Parentcategorie;
use Illuminate\Support\Facades\Auth;
use App\User;

class CategorieController extends Controller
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
        $pcs=Parentcategorie::all();
        $lescategories=Categorie::all();
        return view('categorie.afficher',compact('lescategories','pcs'));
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
    public function store(Request $request)
    {
        $categorie=new Categorie();
        $categorie->nom=$request->nom;
        $categorie->parentcategorie_id=$request->idpc;
        $categorie->save();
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
       
        $Categorie=Categorie::whereId($request->idcategorie)->first();
        $Categorie->nom=$request->nom;
        $Categorie->parentcategorie_id=$request->idpc;
        if($request->statu)
        $Categorie->statut="public";
        else
        $Categorie->statut="No public";
        $Categorie->save();
        return redirect()->back()->with('warning','Bien Modifie');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {   
       
        $Categorie=Categorie::whereId($id)->first();
        $Categorie->delete();
        return redirect()->back()->with('danger','Bien supprimer');
    }
}
