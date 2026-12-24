<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width">
<title>Rédaction des guides</title>
<link rel="stylesheet" href="/assets/plugins/bootstrap/css/bootstrap.min.css"></head>
<body class="container py-4">
<h1>Conseils &amp; Guides</h1>
<a href="/gestion/guides">Nouveau guide</a> · <a href="/guides">Rubrique publique</a>
@foreach($guides as $item)
<p><a href="/gestion/guides/{{ $item->id }}">Modifier · {{ $item->titre }}</a> · {{ $item->published_at ?? 'Brouillon' }}</p>
@endforeach
@if(session('status'))<p class="alert alert-success">{{ session('status') }}</p>@endif
@foreach($errors->all() as $error)<p class="alert alert-danger">{{ $error }}</p>@endforeach
<form method="post" enctype="multipart/form-data">
@csrf
@foreach(['titre'=>'Titre','slug'=>'Adresse sans espaces, avec des tirets','resume'=>'Résumé','auteur'=>'Auteur','alt'=>'Description de la photo','seo'=>'Titre Google (60 caractères)','description'=>'Description Google (150 caractères)'] as $field=>$caption)
<label class="d-block">{{ $caption }}<input class="form-control" required name="{{ $field }}" value="{{ old($field,$guide->$field) }}"></label>
@endforeach
<label>Photo WebP (3 Mo maximum) <input type="file" accept="image/webp" name="photo" @required(!$guide->exists)></label>
@foreach(['categorie'=>array_combine(App\Guide::CATEGORIES,App\Guide::CATEGORIES),'destination'=>collect(config('voyages.destinations'))->map(fn($row)=>$row[0])] as $field=>$choices)
<label class="d-block">{{ ucfirst($field) }}<select class="form-control" name="{{ $field }}">
@foreach($choices as $key=>$caption)
<option value="{{ $key }}" @selected(old($field,$guide->$field)==$key)>{{ $caption }}</option>
@endforeach
</select></label>
@endforeach
<p>Utilisez ## pour un titre, ### pour un sous-titre, **gras**, - pour une liste, [texte](adresse) ou ![description](adresse-image).</p>
<label class="d-block">Contenu<textarea class="form-control" required rows="14" name="contenu">{{ old('contenu',$guide->contenu) }}</textarea></label>
<label class="d-block">Offres liées (3 maximum)<select class="form-control" name="offres[]" multiple>
@foreach($voyages as $voyage)
<option value="{{ $voyage->id }}" @selected(in_array($voyage->id,old('offres',$guide->offres ?? [])))>{{ $voyage->titre }}</option>
@endforeach
</select></label>
<label>Publication <input type="datetime-local" name="published_at" value="{{ old('published_at',$guide->published_at?->format('Y-m-d\TH:i')) }}"></label>
<button class="btn btn-secondary" name="action" value="brouillon">Brouillon</button>
<button class="btn btn-info" name="action" value="apercu" formtarget="_blank">Aperçu</button>
<button class="btn btn-primary" name="action" value="publier">Publier</button>
</form></body></html>
