<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    public function parentcategorie()
    {
        return $this->belongsTo('App\Parentcategorie');
    }

    public function sejours()
    {
      return $this->hasMany('App\Sejour')->orderBy('id','desc')->where('statut','public')->where('is_delete',0);
    }
}
