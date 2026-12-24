@extends('html.html')
@section('content')
@php
    $heading = 'Voyages · '.urldecode(request()->segment(2));
@endphp
@include('html.header',['nom'=>$heading,'urlnom'=>$heading,'pays'=>App\Pays::all()])
<main class="container py-6">
@include('catalogue.cartes',['voyages'=>$sejours])
</main>
@include('html.footer',['categories'=>App\Categorie::all()])
@endsection
