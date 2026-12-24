<section id="tablereservation" class="card card-body">
<h2>Dates et tarifs</h2>
@if($voyageorganiser->dates->isEmpty())
    <p>Prochaines dates bientôt</p>
@else
<div class="table-responsive">
<table class="table table-striped">
<thead><tr>
@if($voyageorganiser->paravion)<th>Compagnie</th>@endif
<th>Date de début</th><th>Date de fin</th><th>Formule</th><th>Prix</th><th>Réservation</th>
</tr></thead>
<tbody>
@foreach($voyageorganiser->dates as $depart)
<tr>
@if($voyageorganiser->paravion)
<td>
@if($depart->companieimg && is_file(public_path('images/'.$depart->companieimg)))
<img width="80" loading="lazy" alt="" src="{{ asset('images/'.$depart->companieimg) }}">
@else
Vol A/R
@endif
</td>
@endif
<td>{{ \Carbon\Carbon::parse($depart->dateDebut)->format('d/m/Y') }}</td>
<td>{{ \Carbon\Carbon::parse($depart->dateFin)->format('d/m/Y') }}</td>
<td>{{ $voyageorganiser->id == 837 ? 'Croisière en cabine' : \App\Catalogue::corriger($depart->formule ?: "$voyageorganiser->jour jours / $voyageorganiser->nuit nuits") }}</td>
<td>{{ $depart->deuble }} DH / {{ $voyageorganiser->id == 103 ? 'appartement' : 'personne' }}</td>
<td><a class="btn btn-primary" href="{{ $voyageorganiser->categorie_id == 100 ? '/reservationpack/'.rawurlencode($voyageorganiser->titre) : '/reservation/'.rawurlencode($voyageorganiser->titre).'/'.$depart->dateDebut.'/'.$depart->dateFin }}">Je réserve</a></td>
</tr>
@endforeach
</tbody></table></div>
@endif
</section>
