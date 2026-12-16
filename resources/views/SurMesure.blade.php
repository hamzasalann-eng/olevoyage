@extends('html.html')
@section('content')

@include('html.header',['nom'=>"Sur Mesure",'urlnom'=>'Sur Mesure','pays'=>App\Pays::all()])

<section class="sptb">

			<div class="container">
				 @include('error.alert')
				<div class="row ">

					<div class="col-lg-8 col-md-12">
                        <form action="{{route('Surmesur.store')}}" method="POST">
                        	@csrf
						<div class="card">
							<div class="card-header">
								<h3 class="card-title">Informations personnelles</h3>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="col-sm-6 col-md-6">
										<div class="form-group">
											<label class="form-label">Nom</label>
											<input type="text" required class="form-control" name="nom" placeholder="Name">
										</div>
									</div>
									<div class="col-sm-6 col-md-6">
										<div class="form-group">
											<label class="form-label">Email</label>
											<input type="email" required class="form-control" name="email" placeholder="Email Address">
										</div>
									</div>
									<div class="col-sm-6 col-md-6">
										<div class="form-group mb-0">
											<label class="form-label">Téléphone</label>
											<input type="number" required name="téléphone" class="form-control" placeholder="Téléphone">
										</div>
									</div>
									
								</div>
							</div>
						</div>
						
						<div class="card">
							<div class="card-header">
								<h3 class="card-title">Séjour Info</h3>
							</div>
							<div class="card-body">

								<div class="form-group">
									<label class="form-label text-dark">Votre Destination</label>
									<select class="form-control" required data-placeholder="Choose Services"  name="ville">
										
																@foreach($villes as $value)
														<option value="{{$value->id}}">{{$value->nom}}</option>
														@endforeach
														</select>
									</select>
								</div>

								<div class="form-group">
									<label class="form-label">Hôtel</label>
									<select  name="type_hotel" required class="form-control select2">
										
																	<option selected="true">Hôtel 3*</option>
																	<option>Hôtel 4*</option>
																	<option>Hôtel 5*</option>
																	
																	
									</select>
								</div>


								<div class="form-group">
									<label class="form-label">Chambres et occupation</label>
									<select name="chambres" required class="form-control select2">
										 
																	<option>1</option>
																	<option>2</option>
																	<option>3</option>
																	<option>4</option>
																	<option>5</option>
																	<option>6</option>
																	<option>7</option>
																	<option>8</option>
																	<option>9</option>
																	<option>10</option>
																	<option>11</option>
																	<option>12</option>
									</select>
								</div>

								<div class="row">
								<div class="col-md-6">
									<label class="form-label">Votre départn</label>
									<input class="form-control input-lg fc-datepicker br-0 border-right border-left" placeholder="Votre départ " required name="datedebut" type="text">
								</div>

								<div class="col-md-6">
									<label class="form-label">Votre arrivée</label>
									<input class="form-control input-lg fc-datepicker br-0 border-right border-left" placeholder="Votre départ " required name="datefin" type="text">
								</div>
								</div>
								<br>
								<div class="form-group">
														<label class="form-label text-dark">Description</label>
														<textarea class="form-control" name="description" rows="6" placeholder="text here.."></textarea>
													</div>
								
						
							</div>
						</div>

							<div class="float-right mb-5 mb-lg-0">
							<button type="submit" class="btn btn-lg btn-success">Envoyé</button>
						</div>

						
						</form>

					

					</div>
						<div  class="col-xl-4 col-lg-4 col-md-12" style="height:50%">
						<div class="card overflow-hidden">
							
							<div class="card-body item-user">
								<div class="profile-details">
									<div class="profile-pic mb-0 mx-5">
										<img src="../../assets/images/other/logo.png" class="brround w-150 h-150" alt="user">
									</div>
								</div>
								
							</div>
							<div class="profile-user-tabs">
								<div class="tab-menu-heading border-0 p-0">
									<div class="tabs-menu1">
										<ul class="nav">
											<li class=""><a href="/contact" class="active contact" style="width:200%" data-toggle="tab">Contact</a></li>

										</ul>
									</div>
								</div>
							</div>
							<div class="tab-content border-0 bg-white">
								<div class="tab-pane active" id="tab-contact">
									<div class="card-body item-user">
										<h4 class="mb-4">Contact Info</h4>
										<div>
											<h6><span class="font-weight-semibold"><i class="fa fa-map mr-3 mb-2"></i></span><a href="#" class="text-body"> 30 Rue Bnou Zarara Maarif, Casablanca</a></h6>
											<h6><span class="font-weight-semibold"><i class="fa fa-envelope mr-3 mb-2"></i></span><a href="#" class="text-body">  contact@olevoyages.ma</a></h6>
											<h6><span class="font-weight-semibold"><i class="fa fa-phone mr-3 mb-2"></i></span>+212 0522 236 465</h6>
											<h6><span class="font-weight-semibold"><i class="fa fa-link mr-3 "></i></span><a href="https://olevoyages.ma/" target="_blank"  class="text-secondary">https://olevoyages.ma/</a></h6>
										</div>
                                                                                   <hr>
                                                               
									</div>
								</div>
								<div class="tab-pane" id="tab-timings">
									<div class="table-responsive card-body">
										<table class="table table-bordered border-top mb-0 text-nowrap">
											<tbody>
												<tr>
													<td>Canada Tour</td>
													<td class="font-weight-semibold">18th Dec - 10th Jan</td>
												</tr>
												<tr>
													<td>Europe Tour</td>
													<td class="font-weight-semibold">10th Nov - 21st Dec</td>
												</tr>
												<tr>
													<td>France Tour</td>
													<td class="font-weight-semibold">15th Dec - 6th Feb</td>
												</tr>
												<tr>
													<td>Sydney Tour</td>
													<td class="font-weight-semibold">18th Nov - 21st Jan</td>
												</tr>
												<tr>
													<td>Australia Tour</td>
													<td class="font-weight-semibold">16th Sep - 10th Nov</td>
												</tr>
												<tr>
													<td>USA Tour</td>
													<td class="font-weight-semibold">5th Oct - 16th Dec</td>
												</tr>
												<tr>
													<td>Italy Tour</td>
													<td class="font-weight-semibold">14th Oct - 19th Nov</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>

							</div>
						</div>


						<div class="card mt-5">
							<div  class="card-body">
								<h4 class="font-weight-semibold2">Besoin d'aide pour des détails?</h4>
								<div class="support-service bg-light br-5 mt-4">
									<a href="tel:0522 236 465"><i class="fa fa-phone bg-primary text-white"></i>
									<h4 class="text-default  font-weight-bold mt-1" style="color:#f19321 !important"> <b>+212 0522 236 465</b></h4>
										</a>									
								</div>

							</div>
						</div>

					</div>
				</div>
			</div>
		</section>
		<!--/Add posts-section-->

@endsection