
@extends('html.html')
@section('content')

@include('html.header',['nom'=>"List",'urlnom'=>'list','categories'=>App\Categorie::where('statut','public')->get()])

	<body class="page-section page-section2">
		<!-- Page -->
		<div class="page page-h">
			<div class="page-content zindex-10">
				<div class="container text-center">
					<div class="display-1 mb-5 font-weight-semibold2">404</div>
					<h1 class="h1 mb-3 font-weight-semibold2">Page Not Found</h1>
					<p class="h4 font-weight-normal mb-7 leading-normal">
                                  Oops!!!! vous avez essayé d'accéder à une page qui n'est pas disponible. retourner à l'accueil</p>
					<a class="btn btn-secondary px-6" href="/">
						<i class="fe fe-arrow-left mr-2"></i> Back To Home
					</a>
				
				</div>
			</div>
		</div>
		<!-- End Page -->
        @include('html.footer',['categories'=>App\Categorie::all()])

@endsection
