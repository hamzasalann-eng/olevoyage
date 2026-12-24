@extends('html.html')
@section('content')
@include('html.header',['nom'=>$heading,'urlnom'=>$heading,'pays'=>App\Pays::all()])
<main class="container py-6">
@php
$schema = ['@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>$article->titre,
    'author'=>['@type'=>'Person','name'=>$article->auteur],'image'=>\App\Catalogue::SITE.$photo,
    'datePublished'=>$article->published_at->toAtomString(),'dateModified'=>($article->updated_at ?? now())->toAtomString()];
@endphp
<script type="application/ld+json">{!! json_encode($schema,JSON_HEX_TAG) !!}</script>
<article class="mx-auto" style="max-width:800px">
<p>{{ $article->categorie }} · {{ $article->auteur }} · {{ $article->published_at->format('d/m/Y') }} · Mis à jour le {{ ($article->updated_at ?? now())->format('d/m/Y') }}</p>
<img class="img-fluid mb-5" fetchpriority="high" src="{{ $photo }}" alt="{{ $article->alt }}">
<p class="lead">{{ $article->resume }}</p>
@foreach($article->sections() as $section)
{!! $section !!}
@if($loop->iteration == ceil($loop->count / 2))
<p><a href="{{ \App\Catalogue::destination($article->destination) }}">Découvrir nos voyages · {{ config('voyages.destinations.'.$article->destination.'.0') }}</a></p>
@endif
@endforeach
</article>
<h2>Nos voyages</h2>
@include('catalogue.cartes')
<a class="btn btn-success" href="https://wa.me/212661924816">WhatsApp</a>
<a class="btn btn-primary" href="tel:+212522236465">Appeler</a>
<a class="btn btn-secondary" href="/comment-reserver">Demander une réservation</a>
</main>
@include('html.footer',['categories'=>App\Categorie::all()])
@endsection
