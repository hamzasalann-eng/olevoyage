<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    public function ville()
    {
        return $this->belongsTo('App\Ville');
    }
    public function images()
    {
        return $this->hasMany('App\hotelimg');
    }
    public function dates()
    {
        return $this->hasMany('App\Hotel_date');
    }

    public function includeds()
    {
        return $this->hasMany('App\Hotel_includeds');
    }
}
