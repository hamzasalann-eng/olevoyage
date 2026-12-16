@extends('html.html')
@section('content')

@include('html.header',['nom'=>"Connexion",'urlnom'=>'Connexion','pays'=>App\Pays::all()])

<section class="sptb">
			<div class="container customerpage">
				<div class="row">
					<div class="single-page">
						<div class="col-lg-5 col-xl-4 col-md-6 d-block mx-auto">
							<div class="wrapper wrapper2 text-left">

                                <form method="POST" action="{{ route('register') }}" id="login" class="card-body" tabindex="500">
                                   @csrf

									<h4 class="font-weight-semibold2 pb-4">Connectez-vous au compte</h4>
                                    <div class="mail">
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

										<label>Nom</label>

									</div>
                                    <div class="mail">
                                    <input id="telephone" type="text" class="form-control @error('telephone') is-invalid @enderror" name="telephone" value="{{ old('telephone') }}" required autocomplete="telephone" autofocus>

										<label>Telephone</label>

									</div>
                                    <div class="mail">
                                    <input id="adresse" type="text" class="form-control @error('adresse') is-invalid @enderror" name="adresse" value="{{ old('adresse') }}" required autocomplete="adresse" autofocus>

										<label>Adresse</label>

									</div>
									<div class="mail">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

										<label>Email</label>
                                        @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>Ces informations d'identification ne correspondent pas à nos enregistrements.</strong>
                                    </span>
                                     @enderror
									</div>

									<div class="passwd">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

										<label>Mot de passe</label>
									</div>
                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
									<div class="submit">
										<Button class="btn btn-primary btn-block" type="submit">S'inscrire</Button>
									</div>

								</form>
								<hr class="divider">
								<div class="card-body text-center">
									<h1 style="color:black"><span class="heading-style text-secondary">Bienvenue sur Ole voyages </span></h1>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		@include('html.footer',['categories'=>App\Categorie::all()])
@endsection
