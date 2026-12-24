<?php

namespace App;

use Illuminate\Support\Str;

class Catalogue
{
    public const SITE = 'https://www.olevoyages.ma';

    public static function voyages()
    {
        return Sejour::where('statut', 'public')->where('is_delete', 0)->where('id', '<>', 838)
            ->with(['ville', 'dates' => fn ($q) => $q->where('dateDebut', '>=', now('Africa/Casablanca')->toDateString())
                ->whereColumn('dateFin', '>=', 'dateDebut')]);
    }

    public static function destination($key)
    {
        return $key === 'mediterranee' ? '/croisieres/mediterranee' : '/voyages-organises/'.$key;
    }

    public static function regions($id)
    {
        $groups = collect(config('voyages.destinations'))->filter(fn ($row) => in_array((int)$id, $row[2], true))->keys();
        if ($id == 498) $groups->prepend('espagne');
        if ($groups->contains('croisieres')) return $groups->reverse()->values();
        if (!$groups->contains('monde') && isset(config('voyages.urls')[$id])) $groups->prepend('europe');
        return $groups->unique()->values();
    }

    public static function detail($nom)
    {
        $query = self::voyages();
        $id = array_search($nom, config('voyages.urls'), true);
        $voyageorganiser = $id ? $query->findOrFail($id) : (ctype_digit($nom)
            ? $query->findOrFail($nom) : $query->where('titre_url', $nom)->firstOrFail());
        $s = $voyageorganiser;
        if (request()->getPathInfo() !== $s->chemin()) {
            return redirect(self::absolute($s->chemin()), 301);
        }
        $regions = self::regions($s->id);
        $heading = [498=>'Voyage organisé Costa del Sol au départ de Casablanca',794=>'Le meilleur de la Malaisie',
            837=>'Croisière au cœur de la Méditerranée'][$s->id] ?? self::corriger($s->titre);
        $title = [498=>'Voyage organisé Costa del Sol depuis Casablanca – Olé Voyages',
            794=>'Voyage organisé Malaisie depuis Casablanca – Olé Voyages',
            837=>'Croisière Méditerranée au départ de Casablanca – Olé Voyages'][$s->id]
            ?? Str::limit($heading.(mb_strlen($heading) <= 21 ? ' au départ de Casablanca' : ''), 46).' – Olé Voyages';
        $description = "$s->jour jours / $s->nuit nuits, ".self::corriger($s->ville?->nom ?? $heading)
            .($s->paravion ? ', vol inclus' : '').($s->prix ? ", dès $s->prix DH / personne" : '').'. Prochains départs et réservation sur WhatsApp.';
        $photo = $s->photo();
        $s->setRelation('images', $s->images->filter(fn ($img) => is_file(public_path('images/'.$img->image)))->values());
        $voyageorganisers = self::voyages()->where('categorie_id',$s->categorie_id)->where('id','<>',$s->id)
            ->latest('id')->get()->filter(fn ($other) => $other->dates->isNotEmpty())->take(6);
        $datesystem = now('Africa/Casablanca')->toDateString();
        return view($s->categorie_id == 100 ? 'sejour.detailparck' : 'sejour.detail',
            compact('voyageorganiser','voyageorganisers','datesystem','title','description','heading','photo','regions'));
    }

    public static function absolute($path)
    {
        return in_array(request()->getHost(), ['olevoyages.ma','www.olevoyages.ma','mail.olevoyages.ma'])
            ? self::SITE.$path : url($path);
    }

    public static function programme($html)
    {
        $html = preg_replace('~<(/?)h1\b~i','<$1h3',self::corriger($html));
        return preg_replace_callback('~<p\b[^>]*>((?:(?!</p>).)*)</p>~is', function ($match) {
            $line = trim(html_entity_decode(strip_tags($match[1])));
            if (mb_strlen($line) < 140 && preg_match('/^(jour\s*\d+|\d+\s*(er|ème|e)?\s*jour)\b/iu',$line)) {
                return '<h3>'.e($line).'</h3>';
            }
            return $match[0];
        }, $html);
    }

    public static function corriger($text)
    {
        $text = preg_replace([
            '/\bMohammed(?:\s|&nbsp;)+5\b/iu',
            '/\bl(?:\s|&nbsp;)*(?:&lsquo;|&#8216;|‘|\x60)\s*/iu',
            '/Marseille,\s*France(?:\s|&nbsp;)*-(?:\s|&nbsp;)*Casablanca/iu',
            '/Excludes de l(?:&rsquo;|&#39;|’|\x27)offre/iu',
            '/cabine\s+(?:&eacute;|é|e)xt(?:&eacute;|é|e)rieur(?:e)?\b/iu',
        ], ['Mohammed V', 'l’', 'Marseille, France – Casablanca', 'Non inclus dans l’offre', 'cabine extérieure'], (string)$text);

        return strtr($text, ['Cvitavecchia'=>'Civitavecchia','Azrabidjan'=>'Azerbaïdjan','Kuala Lampur'=>'Kuala Lumpur',
            'TRESORS'=>'TRÉSORS','éxterieur'=>'extérieure',"Excludes de l'offre"=>"Non inclus dans l’offre",
            'Maroc -Marseille'=>'Maroc – Marseille','Vol A/R)'=>'Vol A/R','l ‘aéroport'=>"l'aéroport",
            '8 Jour /7 Nuits'=>'8 jours / 7 nuits',
            '(Kuala Lumpur &ndash; Langkawi / Langkawi &ndash; Kuala Lumpur.'=>'(Kuala Lumpur – Langkawi / Langkawi – Kuala Lumpur).']);
    }
}
