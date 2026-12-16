<?php
 
namespace App;
use Illuminate\Support\Facades\Auth;
use App\User;
 
use Illuminate\Database\Eloquent\Model;
 
class Log_user extends Model
{
    public function user()
    {
        return $this->belongsTo('App\User','user_id');
    }


  
    public function add_log($operation,$details_A=NULL,$details_B=NULL)
    {
      $log=new Log_user ();

      $log->user_id=Auth::user()->id;
      $log->operation=$operation;
     $log->details_A=$details_A;
     $log->details_B=$details_B;

      $log->save();
        
    }

 
   
}