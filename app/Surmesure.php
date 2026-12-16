<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Surmesure extends Model
{
     public function ville()
    {
        return $this->belongsTo('App\Ville','ville_id');
    }
}
