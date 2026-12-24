<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Guide extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['offres'=>'array','published_at'=>'datetime'];

    public const CATEGORIES = ['Destinations','Croisières','Conseils pratiques'];

    public function scopePublies($query)
    {
        return $query->where('published_at','<=',now())->latest('published_at');
    }

    public function sections()
    {
        $blocks = preg_split('/\R\s*\R/u', trim($this->contenu));
        return collect($blocks)->map(function ($block) {
            $html = Str::markdown($block, ['html_input'=>'strip','allow_unsafe_links'=>false]);
            return strip_tags($html, '<p><strong><em><h2><h3><ul><ol><li><a><img><br>');
        });
    }
}
