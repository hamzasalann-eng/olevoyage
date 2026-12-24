<?php

use App\Catalogue;
use Illuminate\Support\Facades\Route;

Route::view('/comment-reserver','catalogue.page',['heading'=>'Comment réserver']);
Route::get('/voyages-organises', fn () => view('catalogue.page',['heading'=>'Voyages organisés']));
foreach (config('voyages.destinations') as $key => [$label,$intro]) {
    Route::get(Catalogue::destination($key), function () use ($key,$label,$intro) {
        $heading = match ($key) {
            'mediterranee'=>'Croisière en Méditerranée au départ du Maroc',
            'croisieres'=>'Croisières au départ du Maroc',
            default=>'Voyage organisé au départ de Casablanca · '.$label,
        };
        $regions = match ($key) {
            'costa-del-sol'=>['europe','espagne'], 'mediterranee'=>['croisieres'],
            'asie'=>['monde'], 'europe','monde','croisieres'=>[], default=>['europe'],
        };
        $voyages = Catalogue::voyages()->get()->filter(fn ($s) => Catalogue::regions($s->id)->contains($key) && $s->dates->isNotEmpty());
        return view('catalogue.page',compact('heading','intro','regions','voyages','key','label')+['description'=>$intro]);
    });
}
Route::get('/{nom}',[Catalogue::class,'detail'])->whereIn('nom',array_values(config('voyages.urls')));
Route::get('/sitemap.xml',function () {
    $paths = ['/', '/comment-reserver','/voyages-organises','/guides','/contact','/qui-sommes-nous'];
    foreach (config('voyages.destinations') as $key=>$row) $paths[]=Catalogue::destination($key);
    foreach (Catalogue::voyages()->get() as $s) $paths[]=$s->chemin();
    if (\Illuminate\Support\Facades\Schema::hasTable('guides')) foreach (App\Guide::publies()->pluck('slug') as $slug) $paths[]='/guides/'.$slug;
    $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach (array_unique($paths) as $path) $xml.='<url><loc>'.e(Catalogue::SITE.$path).'</loc></url>';
    return response($xml.'</urlset>',200,['Content-Type'=>'application/xml']);
});

Route::controller(\App\Http\Controllers\GuideController::class)->group(function () {
    Route::get('/guides','index');
    Route::get('/guides/{slug}','show');
    Route::middleware('auth')->group(function () {
        Route::get('/gestion/guides/{id?}','edit')->whereNumber('id');
        Route::post('/gestion/guides/{id?}','save')->whereNumber('id');
    });
});
