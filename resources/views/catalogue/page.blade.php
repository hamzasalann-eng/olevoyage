@extends('html.html')
@section('content')
@include('html.header',['nom'=>$heading,'urlnom'=>$label ?? $heading,'pays'=>App\Pays::all()])
<main class="container py-6">
@if(request()->is('comment-reserver'))
    <ol style="list-style:decimal;padding-left:2rem;line-height:2">
        <li>Choisissez votre voyage et votre date de départ.</li>
        <li>Contactez-nous par <a href="tel:+212522236465">téléphone</a> ou <a href="https://wa.me/212661924816">WhatsApp</a>, ou passez à l’agence. Un conseiller vérifie la disponibilité.</li>
        <li>Réservez votre place avec un acompte. Le solde est à régler avant le départ.</li>
        <li>Pour les voyages en Europe, votre visa Schengen doit être valide pendant toute la durée du voyage.</li>
        <li>Vous recevez votre programme détaillé et vos documents de voyage avant le départ.</li>
    </ol>
@elseif(isset($voyages))
    <p class="lead">{{ $intro }}</p>
    <h2>Prochains départs</h2>
    @include('catalogue.cartes')
    <h2>Informations pratiques</h2>
    <p>Avant de réserver, vérifiez les documents nécessaires pour chaque étape, les bagages inclus et les transferts.</p>
    <details><summary>Comment connaître le tarif de mon départ ?</summary>Ouvrez la fiche du voyage et consultez la ligne de votre date dans « Dates et tarifs ».</details>
    <details><summary>Comment réserver pour {{ $label }} ?</summary><a href="/comment-reserver">Consultez les étapes de réservation</a> ou écrivez-nous sur <a href="https://wa.me/212661924816">WhatsApp</a>.</details>
@endif
<h2 class="mt-5">Explorer nos destinations</h2>
@foreach(config('voyages.destinations') as $slug=>$row)
<a class="btn btn-outline-primary mb-2" href="{{ \App\Catalogue::destination($slug) }}">{{ $row[0] }}</a>
@endforeach
</main>
@include('html.footer',['categories'=>App\Categorie::all()])
@endsection
