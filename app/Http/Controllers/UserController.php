<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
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
        $lesusers=User::where('role','client')->orderBy('id','desc')->paginate(50);
        return view('Client.afficher',compact('lesusers'));
    }
      else
       return redirect()->route('logout');
      }catch (\Exception $e) {
       return redirect()->route('logout');
     }
  
    }
    public function Searchnom(Request $request){
        $lesusers=User::where('role','client')
        ->orderBy('id','desc')
        ->where('name','like',$request->nom.'%')
        ->paginate(20);
        return view('Client.afficher',compact('lesusers'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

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
        $user=User::where('id',(Auth::user()->id))->first();
        $client=User::where('id',$id)->first();


        if($user->role==='admin' || $user->role==='manager')
        {
            return view('Client.Profil',compact('user','client'));

        }
        else
        return view('home');
    }
    public function editeclient($id)
    {
        $user=User::where('id',(Auth::user()->id))->first();
        $client=User::where('id',$id)->first();

        if($user->role==='admin' || $user->role==='manager')
        {
            return view('Client.Edite',compact('user','client'));

        }
        else
        return redirect()->route('logout');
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
        $user=User::where('id',$id)->first();

        $user->name =$request->nomcomplet;
        $user->email = $request->email;
        $user->telephone = $request->tele;
        $user->adresse = $request->adresse;
        if($request->hasFile('image'))
        {

            $image=$request->file('image');
            $name=time().rand().$image->getClientOriginalName();

            $user->image=$name;

            Storage::disk('public')->put($name,file_get_contents($image));

        }

        $user->save();

          return redirect()->back()->with('success','Bien modier');
    }
    public function updatepassword(Request $request, $id)
    {
       $request->validate([

        'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);


        $user=User::where('id',$id)->first();


         $user->password = Hash::make($request->password);

           $user->save();

             return redirect()->back()->with('success','Bien modier');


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


            $user=User::whereId($id)->first();
            $user->delete();
            return redirect()->back()->with('danger','Bien supprimer');
            }
            catch (\Exception $e) {

                return redirect()->back()->with('danger','cette  Pays  elle a  des villes ');
            }
    }

}
