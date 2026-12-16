<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Commentaire_sejour extends Model
{
  public function user()
  {
      return $this->belongsTo('App\User');
  }
  public function sejour()
  {
      return $this->belongsTo('App\Sejour');
  }

  public function sous()
  {
      return $this->hasMany('App\Sous_commentaire');
  }
}
