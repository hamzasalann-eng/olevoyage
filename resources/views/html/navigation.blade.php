<li class="cat"><a href="/voyages-organises/europe">Voyages en Europe</a>
<ul class="sub-menu">
@foreach(['espagne','costa-del-sol','scandinavie','europe-centrale','italie','grece','turquie'] as $keyNav)
<li><a href="{{ \App\Catalogue::destination($keyNav) }}">{{ config("voyages.destinations.$keyNav.0") }}</a></li>
@endforeach
</ul></li>
<li class="cat"><a href="/voyages-organises/croisieres">Croisières</a>
<ul class="sub-menu"><li><a href="/croisieres/mediterranee">Méditerranée</a></li></ul></li>
<li class="cat"><a href="/voyages-organises/monde">Asie &amp; Monde</a>
<ul class="sub-menu"><li><a href="/voyages-organises/asie">Asie</a></li>
<li><a href="/voyagesengroupe/Dans%20le%20Monde">Nos Bons Plans</a></li>
<li><a href="{{ route('SurMesure') }}">Sur mesure</a></li></ul></li>
<li class="cat"><a href="{{ route('listsejourparhotel',['maroc']) }}">Maroc</a></li>
<li class="cat"><a href="/contact">Contact</a></li>
<li class="cat"><a href="/guides">Conseils &amp; Guides</a></li>
