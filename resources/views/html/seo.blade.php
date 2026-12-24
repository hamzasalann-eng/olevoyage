@php
    $home = request()->is('/');
    $canonical = \App\Catalogue::SITE.request()->getPathInfo();
    $labelSeo = $heading ?? (['contact'=>'Contact et horaires','qui-sommes-nous'=>'Qui sommes-nous ?','conditions-generales-de-vente'=>'Conditions générales de vente'][request()->path()] ?? Str::headline(request()->segment(1) ?? 'Accueil'));
    $seoTitle = $home ? 'Olé Voyages – Voyages organisés en Europe depuis Casablanca' : ($title ?? $labelSeo.' – Olé Voyages');
    $seoDescription = $home ? 'Agence au Maârif depuis 2013 : circuits en groupe en Europe, croisières vol inclus, Asie. Prix en DH, conseillers par téléphone et WhatsApp.' : ($description ?? "$labelSeo avec Olé Voyages. Contactez nos conseillers au Maârif à Casablanca pour préparer votre voyage.");
    $socialImage = \App\Catalogue::SITE.($photo ?? '/assets/images/brand/logoolenew.jpeg');
@endphp
<title>{{ Str::limit($seoTitle,60) }}</title>
<meta name="description" content="{{ Str::limit(strip_tags($seoDescription),150) }}">
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:type" content="{{ isset($article) ? 'article' : 'website' }}">
<meta property="og:image" content="{{ $socialImage }}">
<meta name="twitter:image" content="{{ $socialImage }}">
<meta name="twitter:card" content="summary_large_image">
@foreach(['title'=>$seoTitle,'description'=>$seoDescription] as $field=>$content)
<meta property="og:{{ $field }}" content="{{ $content }}">
<meta name="twitter:{{ $field }}" content="{{ $content }}">
@endforeach
@if($home)
<script type="application/ld+json">
{"@@context":"https://schema.org","@type":"TravelAgency","name":"Olé Voyages","url":"https://www.olevoyages.ma/","telephone":"+212522236465","foundingDate":"2013","address":{"@type":"PostalAddress","streetAddress":"30 rue Asaad Bnou Zorara, Maârif","addressLocality":"Casablanca","addressCountry":"MA"},"openingHours":["Mo-Fr 09:30-18:30","Sa 09:30-13:30"],"sameAs":["https://web.facebook.com/Olevoyages.ma","https://www.instagram.com/olevoyages.ma/"]}
</script>
@endif
