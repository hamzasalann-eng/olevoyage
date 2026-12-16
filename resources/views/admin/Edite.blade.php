@extends('admin.htmladmin')
@section('content')
<!--Loader-->
		<div id="global-loader" class="bg-primary">
			<div class="loader-svg-img">
				<img src="../../assets/images/brand/2.png" class="" loading="lazy" alt="">
				<div class="flight-icon"><i class="fa fa-plane"></i></div>
			</div>
		</div>
		<!--/Loader-->

		<!-- Section -->
		<div class="page">
			<div class="page-main h-100">
				 <!-- Sidebar menu-->
				 @include('admin.menuleft',['reservations'=>App\Reservation::where('statut','En traitement')->orderBy('id','desc')->get(),'user'=>App\User::where('id',(Auth::user()->id))->first(),'Surmesure'=>App\Surmesure::where('statut',0)->orderBy('id','desc')->get()])


                     <!-- Sidebar menu-->

				<!--app content-->
				<div class="app-content">
                <div class="side-app">
						<div class="page-header">
							<h4 class="page-title">Edit Profile</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="fe   fe-layout mr-1"></i> Pages</a></li>
								<li class="breadcrumb-item active" aria-current="page">Edit Profile</li>
							</ol>
						</div>
						@include('error.alert')
						<div class="row ">
							<div class="col-lg-4">
								<div class="card">
									<div class="card-header">
										<h3 class="card-title">My Profile</h3>
									</div>
									<div class="card-body">
									<form action="{{route('updatepassword',['id'=>$user->id])}}" method="get">
                                                @method('PUT')
                                                         @csrf


											<div class="form-group">
												<label class="form-label">Mot de passe</label>
												<input id="password" type="password"  class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
												@error('password')
                                                        <span class="invalid-feedback" role="alert">
                                                                     <strong>{{ $message }}</strong>
                                                                      </span>
                                                               @enderror
											</div>
											<div class="form-group">
												<label class="form-label">Confirmer le mot de passe</label>
												<input id="password-confirm"  type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
												@error('checkpassword')
                                                  <span class="invalid-feedback" role="alert">
                                                         <strong>{{ $message }}</strong>
                                                   </span>
                                                 @enderror
											</div>

											<div class="form-footer">
												<button class="btn btn-primary btn-block">Save</button>
											</div>
										</form>
									</div>
								</div>
							</div>
							<div class="col-lg-8">
								<form class="card" action="{{route('admin.update',['admin'=>$user->id])}}" method="POST" enctype="multipart/form-data">
								@method('PUT')
                                    @csrf
									<div class="card-header">
										<div class="d-flex mb-3">
											<div class="">
														<label for="test">
												<img id="img" class="avatar brround avatar-xl"loading="lazy" src="{{asset("olevoyage/public/images/$user->image")}}" alt="Avatar-img">
													</label>
													<input id="test"  name="image" type="file"  style="display: none" onchange="previewFile()">

											</div>
											<div class="mt-3 ml-3">
												<h3 class="mb-1 fs-16 font-weight-bold">{{$user->name}}</h3>
												<p class="mb-4 fs-12 text-muted">{{$user->role}}</p>
											</div>
										</div>
									</div>
									<div class="card-body">
										<div class="row">
											<div class="col-md-5">
												<div class="form-group">
													<label class="form-label">Nom Complet</label>
													<input type="text" value="{{$user->name}}" name="nomcomplet" class="form-control" required>
												</div>
											</div>
											<div class="col-sm-6 col-md-3">
												<div class="form-group">
													<label class="form-label">Telephone</label>
													<input type="text" value="{{$user->telephone}}" name="tele" class="form-control" required>
												</div>
											</div>
											<div class="col-sm-6 col-md-4">
												<div class="form-group">
													<label class="form-label">Email address</label>
													<input type="email" value="{{$user->email}}" name="email" class="form-control" required>
												</div>
											</div>


											<div class="col-md-12">
												<div class="form-group">
													<label class="form-label">Address</label>
													<input type="text" value="{{$user->adresse}}" name="adresse" class="form-control" required>
												</div>
											</div>

										</div>
									</div>

									<div class="card-footer text-right">
										<button type="submit" class="btn btn-primary">modifer</button>
									</div>
								</form>
							</div>
						</div>
					</div>


                    </div>
					@include('admin.footer')
					<script>
    function previewFile() {
        var preview = document.querySelector('#img');
        var file    = document.querySelector('input[type=file]').files[0];
        var reader  = new FileReader();


        reader.onloadend = function () {

            preview.src = reader.result;
        }

        if (file) {
            reader.readAsDataURL(file);
        } else {
            preview.src = "";
        }
    }
</script>
                    @endsection
