<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\User;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
class ManagerController extends Controller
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
      $lesmanagers=User::where('role','manager')->orderBy('id','desc')->paginate(20);
      return view('Manager.afficher',compact('lesmanagers'));
      
        }else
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
      $request->validate([

          'adresse' => ['required', 'string'],
          'telephone' => ['required', 'string', 'min:10', 'max:10'],
          'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
          ]);

          $user=new User();
          $user->name=$request->nom;
          $user->telephone=$request->telephone;
          $user->email=$request->email;
          $user->adresse=$request->adresse;
          $user->password = Hash::make('olevoyages2021');
          $user->role="manager";
          $user->save();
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
}
