<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Reservation_Excursion extends Model
{
  public function options()
  {
      return $this->belongsTo('App\Sejouroption','sejouroption_id');
  }
}
