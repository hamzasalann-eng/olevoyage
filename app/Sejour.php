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

    public function chemin()
    {
        $slug = config('voyages.urls.'.$this->id);
        return $slug ? '/'.$slug : '/tour/'.rawurlencode($this->titre_url ?: $this->id);
    }

    public function photo($width = 960)
    {
        $slug = config('voyages.urls.'.$this->id);
        $webp = "/images/catalogue/$slug-$width.webp";
        $original = $this->bannerimage ? public_path('images/'.$this->bannerimage) : null;
        $alternative = config('photos.alternatives.'.$this->id);
        if ($alternative && is_file(public_path('images/'.$alternative[0]))) {
            $size = $original && is_file($original) ? @getimagesize($original) : false;
            if (!$size || $size[0] < 800 || $size[0] <= $size[1]) {
                return '/images/'.rawurlencode($alternative[0]);
            }
        }
        if ($slug && is_file(public_path($webp)) && (!$original || !is_file($original)
            || filemtime(public_path($webp)) >= filemtime($original))) {
            return $webp;
        }
        if ($this->bannerimage && is_file(public_path('images/'.$this->bannerimage))) {
            return '/images/'.rawurlencode($this->bannerimage);
        }
        return '/images/catalogue/voyages-europe-960.webp';
    }

    public function photoAlt($image = null)
    {
        $filename = $image ?: rawurldecode(basename($this->photo()));
        $alternative = config('photos.alternatives.'.$this->id);
        if ($alternative && $filename === $alternative[0]) {
            return $alternative[1];
        }

        return config('photos.descriptions')[$filename] ?? Catalogue::corriger($this->titre);
    }
}
