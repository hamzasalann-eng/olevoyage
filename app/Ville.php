<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Ville extends Model
{
    public function pays()
    {
        return $this->belongsTo('App\Pays');
    }

    public function sejours()
  {
      return $this->hasMany('App\Sejour')->where('statut','public')->where('is_delete',0);
  }
}



