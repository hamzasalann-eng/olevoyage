<div class="row">
@forelse($voyages as $offre)
    <div class="col-lg-4 col-md-6 mb-4">
        <a class="card h-100 text-dark" href="{{ $offre->chemin() }}">
            <img loading="lazy" width="800" height="450" style="width:100%;height:auto;aspect-ratio:16/9;object-fit:cover"
                src="{{ $offre->photo() }}"
                @if($offre->photo(480) !== $offre->photo())
                    srcset="{{ $offre->photo(480) }} 480w, {{ $offre->photo() }} 960w" sizes="(max-width:768px) 100vw, 360px"
                @endif
                alt="{{ $offre->photoAlt() }}">
            <div class="card-body">
                <span class="badge badge-primary">{{ $offre->a_la_carte || $offre->categorie_id == 2 ? 'À LA CARTE' : 'EN GROUPE' }}</span>
                <h3 class="h4 mt-3">{{ \App\Catalogue::corriger($offre->titre) }}</h3>
                <p>{{ $offre->jour }} jours / {{ $offre->nuit }} nuits</p>
                @if($depart = $offre->dates->first())
                    <p>Prochain départ : {{ \Carbon\Carbon::parse($depart->dateDebut)->format('d/m/Y') }}</p>
                @else
                    <p>Prochaines dates bientôt</p>
                @endif
                @if($offre->prix)
                    <strong class="text-primary">À partir de {{ number_format($offre->prix,0,',',' ') }} DH / {{ $offre->id == 103 ? 'appartement' : 'personne' }}</strong>
                @endif
            </div>
        </a>
    </div>
@empty
<p class="col">Prochaines dates bientôt. <a href="/contact">Contactez nos conseillers</a></p>
@endforelse
</div>
