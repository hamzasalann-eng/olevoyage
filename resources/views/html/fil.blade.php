@php
    $links = ['/'=>'Accueil'];
    if (isset($regions)) {
        $links['/voyages-organises']='Voyages organisés';
        foreach ($regions as $region) $links[\App\Catalogue::destination($region)]=config("voyages.destinations.$region.0");
    }
    if (isset($article)) $links['/guides']='Conseils & Guides de voyage';
    $links[request()->getPathInfo()]=$urlnom;
    $items=[];
@endphp
<ol class="breadcrumb">
@foreach($links as $path=>$caption)
    @php
        $items[]=['@type'=>'ListItem','position'=>$loop->iteration,'name'=>$caption,'item'=>\App\Catalogue::SITE.$path];
    @endphp
    <li class="breadcrumb-item text-white">
        @if($loop->last) {{ $caption }} @else <a href="{{ $path }}">{{ $caption }}</a> @endif
    </li>
@endforeach
</ol>
@php
$schema = ['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$items];
@endphp
<script type="application/ld+json">{!! json_encode($schema,JSON_HEX_TAG) !!}</script>
