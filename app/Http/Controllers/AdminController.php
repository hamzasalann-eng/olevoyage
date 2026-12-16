<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\User;
use App\Log_user;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class AdminController extends Controller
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
    public function profiladmin()
    {

        
        $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')
        {
            return view('admin.Profil',compact('user'));

        }
        else
        return view('404');
    }
    public function editeadmin()
    {
        $user=User::where('id',(Auth::user()->id))->first();

        if($user->role==='admin' || $user->role==='manager')
        {
            return view('admin.Edite',compact('user'));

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
        //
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

        'password' => ['required', 'string', 'min:6', 'confirmed'],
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
        //
    }

    public function Parametre()
    {
      return view('admin.parametre');
    }


 public function Loguser()

  {
     $logs=Log_user::orderBy('created_at','desc')->paginate(100);
    
      return view('admin.Loguser',compact('logs'));
    }
 
}
