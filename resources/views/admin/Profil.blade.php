		
        @extends('admin.htmladmin')
@section('content')
<!--Loader-->
		<div id="global-loader" class="bg-primary">
			<div class="loader-svg-img">
				<img src="../../assets/images/brand/2.png" class="" alt="">
				<div class="flight-icon"><i class="fa fa-plane"></i></div>
			</div>
		</div>
		<!--/Loader-->

		<!-- Section -->
		<div class="page">
			<div class="page-main h-100">
				 <!-- Sidebar menu-->
				 @include('admin.menuleft',['reservations'=>App\Reservation::where('statut','En traitement')->orderBy('id','desc')->get(),'user'=>App\User::where('id',(Auth::user()->id))->first(),'reservationshotel'=>App\Reservation_hotel::where('statut','En traitement')->orderBy('id','desc')->get()])

       
                     <!-- Sidebar menu-->

				<!--app content-->
				<div class="app-content">
					<div class="side-app">
						<div class="page-header">
							<h4 class="page-title">Profile</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="fe   fe-layout mr-1"></i> Pages</a></li>
								<li class="breadcrumb-item active" aria-current="page">Profile</li>
							</ol>
						</div>

						<div class="row">
							<div class="col-lg-5 col-xl-4">
								<div class="card card-profile">
									<div class="card-body text-center">
										<img class="card-profile-img" src="{{asset("olevoyage/public/images/$user->image")}}" alt="img">
										<h3 class="mb-1 fs-20 font-weight-semibold2">{{$user->name}}</h3>
										<p class="mb-2">{{$user->email}}</p>
										
										<a href="{{route('editeadmin')}}" class="btn btn-success btn-sm mt-2"><i class="fa fa-pencil" aria-hidden="true"></i> Edit profile</a>
									</div>
								</div>
								<div class="card p-5 ">
									<div class="card-title">
										Contact &amp; Personal Info
									</div>
									<div class="media-list">
										<div class="media mt-1 pb-2">
											<div class="mediaicon">
												<i class="fa fa-link" aria-hidden="true"></i>
											</div>
											<div class="card-body ml-5 p-1">
												<h6 class="mediafont text-dark mb-1 fs-14">Websites</h6><a class="d-block fs-12" href="">http://olevoyages.ma</a> <a class="d-block fs-12" href="">http://Gowell.net</a>
											</div>
											<!-- media-body -->
										</div>
										<!-- media -->

										<!-- media -->
										<div class="media mt-3 pb-2">
											<div class="mediaicon">
												<i class="fa fa-envelope-o" aria-hidden="true"></i>
											</div>
											<div class="card-body p-1 ml-5">
												<h6 class="mediafont text-dark mb-1 fs-14">Email </h6><span class="d-block fs-12">{{$user->email}}</span>
											</div>
											<!-- media-body -->
										</div>
										<!-- media -->
										
										<!-- media -->
									</div>
									<!-- media-list -->
								</div>
								
							</div>
							<div  class="col-lg-7 col-xl-8">
								<div class="card">
									<div class="card-body">
										<div id="profile-log-switch">
											<div class="fade show active " >
												<div class="table-responsive border ">
													<table class="table row table-borderless w-100 m-0 text-nowrap">
														<tbody class="col-lg-12 col-xl-6 p-0">
															<tr>
																<td><strong>Nom Complet :</strong> {{$user->name}}</td>
															</tr>
															<tr>
														
																<td><strong>Emplacement :</strong> Maroc</td>
															</tr>
															<tr>
																<td><strong>Languages :</strong> Arabic francais</td>
															</tr>
														</tbody>
														<tbody class="col-lg-12 col-xl-6 p-0">
															<tr>
																<td><strong>Website :</strong>Olevoyages.ma</td>
															</tr>
															<tr>
																<td><strong>Email :</strong> {{$user->email}}</td>
															</tr>
															<tr>
																<td><strong>Telephone :</strong> {{$user->telephone}}</td>
															</tr>
														</tbody>
													</table>
												</div>
												
											</div>
										</div>
									</div>
								</div>
								
							
							
							</div>
						</div>
					</div>
				</div>
			</div>

			<!--footer-->
			@include('admin.footer')
			<!-- End Footer-->
		</div>
        @endsection