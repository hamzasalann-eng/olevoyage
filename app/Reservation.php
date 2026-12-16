<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{

  public function user()
  {
      return $this->belongsTo('App\User');
  }

  public function sejour()
  {
      return $this->belongsTo('App\Sejour');
  }


  public function date()
  {
      return $this->belongsTo('App\Sejourdate','sejourdate_id');
  }

 

  public function excursions ()
  {
      return $this->hasMany('App\Reservation_Excursion');
  }
  public function chambers ()
  {
      return $this->hasMany('App\Chamber_reservation');
  }



}
