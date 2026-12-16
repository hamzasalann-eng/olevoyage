@extends('html.html')
@section('content')

@include('html.header',['nom'=>"Connexion",'urlnom'=>'Connexion','pays'=>App\Pays::all()])


<section class="sptb">
			<div class="container customerpage">
				<div class="row">
					<div class="single-page">
						<div class="col-lg-5 col-xl-4 col-md-6 d-block mx-auto">
							<div class="wrapper wrapper2 text-left">

                                <form id="myform" method="POST" action="{{ route('login') }}" id="login" class="card-body" tabindex="500">
                                   @csrf
									<h4 class="font-weight-semibold2 pb-4">Connectez-vous au compte</h4>
									<div class="mail">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror " name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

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
										<Button class="btn btn-primary btn-block"  type="submit"  >Connexion</Button>
									</div>
									<div class="submit">
										<a class="btn  btn-block" href="{{route('register')}}" style="background-color:#f19321"   >S'inscrire</a>
									</div>
									<div class="row">
										<div class="col">
										
										</div>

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
		<script type="text/javascript">
		/*function hamza() {
			document.getElementById("myDIV").style.display = "block";
			setTimeout(function(){ document.getElementById("myform").submit() }, 30000);

		}*/

		</script>
@endsection
