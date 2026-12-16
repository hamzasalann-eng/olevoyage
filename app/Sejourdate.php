<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sejourdate extends Model
{
  public function reservation()
  {
      return $this->hasMany('App\Reservation')->where('statut','Confirmé')->orwhere('statut','Payé');
  }

  public function sejours($idpays)
    {

        return $this->belongsTo('App\Sejour','sejour_id')->where('ville_id',$idpays)->orderBy('id','desc');
    }
}
