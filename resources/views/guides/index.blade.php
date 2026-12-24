@extends('html.html')
@section('content')
@include('html.header',['nom'=>$heading,'urlnom'=>$heading,'pays'=>App\Pays::all()])
<main class="container py-6">
<div class="row">
@forelse($guides as $guide)
<div class="col-md-4">
<a class="card" href="/guides/{{ $guide->slug }}">
<img src="{{ $guide->photo }}" loading="lazy" alt="{{ $guide->alt }}" style="aspect-ratio:16/9;object-fit:cover;width:100%">
<div class="card-body"><small>{{ $guide->categorie }}</small><h2>{{ $guide->titre }}</h2><p>{{ $guide->resume }}</p></div>
</a></div>
@empty
<p class="col">Nos guides sont en préparation. <a href="/voyages-organises">Explorer les destinations</a></p>
@endforelse
</div>
@if($guides->isNotEmpty()) {{ $guides->links('pagination::bootstrap-4') }} @endif
</main>
@include('html.footer',['categories'=>App\Categorie::all()])
@endsection
