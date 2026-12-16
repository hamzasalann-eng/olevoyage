<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sejour extends Model
{
    public function categorie()
    {
        return $this->belongsTo('App\Categorie');
    }

    public function ville()
    {
        return $this->belongsTo('App\Ville');
    }
    public function pays()
    {
        return $this->belongsTo('App\Pays');
    }
    public function dates()
    {
        return $this->hasMany('App\Sejourdate')->where('statut',1)->orderBy('datedebut','asc');
    }
    public function images()
    {
        return $this->hasMany('App\Sejourimage');
    }
    public function tarifs()
    {
        return $this->hasMany('App\Sejourtarif');
    }
    public function options()
    {
        return $this->hasMany('App\Sejouroption');
    }



    public function includeds()
    {
        return $this->hasMany('App\Sejour_included');
    }

    public function commentaires()
    {
        return $this->hasMany('App\Commentaire_sejour');
    }

    public function departs()
    {
        return $this->hasMany('App\Sejour_depart');
    }

    public function reservation()
    {
        return $this->hasMany('App\Reservation')->where('statut','<>','En traitement');
    }
    public function reservations()
    {
        return $this->hasMany('App\Reservation')->orderBy('id','desc');
    }
}
