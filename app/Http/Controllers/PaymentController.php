<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Payment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\User;
class PaymentController extends Controller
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
      $payments=Payment::orderBy('id','desc')->get();
      return view('payment.afficher',compact('payments'));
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

           $payment=new Payment();
           $payment->nom=$request->nom;
           $payment->rib=$request->rib;
           if($request->hasFile('logo'))
           {

               $image=$request->file('logo');
               $name=time().rand().$image->getClientOriginalName();

               $payment->logo=$name;

               Storage::disk('public')->put($name,file_get_contents($image));

           }
           $payment->save();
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
      $payment=Payment::whereId($request->id)->first();
      $payment->nom=$request->nom;
      $payment->rib=$request->rib;
      if($request->statu)
      $payment->statut="public";
      else
      $payment->statut="No public";
      if($request->logo)
      {
      if($request->hasFile('logo'))
      {

          $image=$request->file('logo');
          $name=time().rand().$image->getClientOriginalName();

          $payment->logo=$name;

          Storage::disk('public')->put($name,file_get_contents($image));

      }
    }
      $payment->save();
      return redirect()->back()->with('warning','Bien modifier');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
          $payment=Payment::whereId($id)->first();
          $payment->delete();

            return redirect()->back()->with('danger','Bien supprimer');

    }
}
