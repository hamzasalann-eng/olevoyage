<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Parentcategorie;
use Illuminate\Support\Facades\Auth;
use App\User;

class ParentcategorieController extends Controller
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
        $lesParentCategories=Parentcategorie::all();
        return view('parentcategorie.afficher',compact('lesParentCategories'));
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
        $pc=new Parentcategorie();
        $pc->nom=$request->nom;
      
        $pc->save();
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
       
            $pc=Parentcategorie::whereId($request->idParentCategorie)->first();
            $pc->nom=$request->nom;
            if($request->statu)
            $pc->statut="public";
            else
            $pc->statut="No public";
            $pc->save();
            return redirect()->back()->with('success','Bien Modifie');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try{

       
        $pc=Parentcategorie::whereId($id)->first();
        $pc->delete();
        return redirect()->back()->with('danger','Bien supprimer');
        } 
        catch (\Exception $e) {

            return redirect()->back()->with('danger','cette parent categorie  elle a  des categories ');
        }
    }
}
