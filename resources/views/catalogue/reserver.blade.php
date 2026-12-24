@if($regions->contains('europe') && !$regions->contains('turquie'))
<h2 class="h4">Formalités</h2>
<p>Visa Schengen valide obligatoire pendant toute la durée du voyage.</p>
@endif
<h2 class="h4">Réservation</h2>
@if($acompte = $voyageorganiser->acompte ?? config('voyages.acomptes.'.$voyageorganiser->id))
<p>Réservez votre place avec {{ $acompte }} DH d’acompte</p>
@else
<p>Contactez-nous pour connaître le montant de l’acompte.</p>
@endif
<a class="btn btn-success mb-2" href="https://wa.me/212661924816?text={{ rawurlencode('Bonjour, je suis intéressé(e) par le voyage '.$voyageorganiser->titre) }}">Réserver sur WhatsApp</a>
