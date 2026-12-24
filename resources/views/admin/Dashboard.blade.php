@extends('admin.htmladmin')
@section('content')
<a class="btn btn-primary" href="/gestion/guides">Gérer les guides</a>

<!--Loader-->
<div id="global-loader" class="bg-primary">
    <div class="loader-svg-img">
        <img loading="lazy" src="../../assets/images/brand/2.png"  class="" alt="">
        <div class="flight-icon"><i class="fa fa-plane"></i></div>
    </div>
</div>
<!--/Loader-->

<!-- Section -->
<div class="page">
    <div class="page-main h-100">



        <!-- Sidebar menu-->
      @include('admin.menuleft',['reservations'=>App\Reservation::where('statut','En traitement')->limit(10)->orderBy('id','desc')->get(),'Surmesure'=>App\Surmesure::where('statut',0)->orderBy('id','desc')->get()])

        <!-- Sidebar menu-->

        <!--app content-->
        <div class="app-content">
            <div class="side-app">
                <div class="page-header">
                    <h4 class="page-title">Bonjour OLE </h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="fe   fe-home mr-1"></i> Bonjour OLE</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Dashboard 03</li>
                    </ol>
                </div>
                <div class="row">
                    <div class="col-xl-2 col-lg-6 col-md-12">
                        <div class="card ">
                            <div class="card-body text-center">
                                <div class="counter-status dash3-counter">
                                    <div class="counter-icon bg-primary text-white">
                                        <i class="side-menu__icon fe fe-layers text-white"></i>
                                    </div>
                                    <h5 class="mb-0">Réservation </h5>
                                    <h2 class="counter mb-0">{{$reservation->count()}}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-6 col-md-12">
                        <div class="card ">
                            <div class="card-body text-center">
                                <div class="counter-status dash3-counter">
                                    <div class="counter-icon bg-info text-white">
                                        <i class="side-menu__icon fe fe-layers text-white"></i>
                                    </div>
                                    <h5 class="mb-0">Réservation Hotel</h5>
                                    <h2 class="counter mb-0">{{$reservationHotel->count()}}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-6 col-md-12">
                        <div class="card ">
                            <div class="card-body text-center">
                                <div class="counter-status dash3-counter">
                                    <div class="counter-icon bg-success text-white">
                                        <i class="side-menu__icon fa fa-wpforms text-white"></i>
                                    </div>
                                    <h5 class="mb-0">Séjour</h5>
                                    <h2 class="counter mb-0">{{$sejour->count()}}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-6 col-md-12">
                        <div class="card ">
                            <div class="card-body text-center">
                                <div class="counter-status dash3-counter">
                                    <div class="counter-icon bg-danger text-white">
                                        <i class="side-menu__icon fa fa-building text-white"></i>
                                    </div>
                                    <h5 class="mb-0">Hotel</h5>
                                    <h2 class="counter mb-0">{{$hotel->count()}}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-12">
                    <div class="card bg-primary">
									<div class="main-card-img">
									
									</div>
									<div class="text-white p-6">
										<h2 class="mb-2 font-weight-semibold">Bonjour! <span class="font-weight-bold">Ole voyages</span></h2>
										<h4 class="mb-0 font-weight-semibold fs-15 leading-normal-2">
Bonjour! Lilly Sparter
Planifiez votre voyage avec le meilleur conseiller touristique
Profitez de votre voyage avec bonheur</h4>
										<a class="btn btn-secondary btn-pill mt-5" href="/resarvation">Résérvation</a>
									</div>
								</div>
                </div>
                </div>
                <div class="row row-deck">
  <div class="col-xl-8 col-lg-7">
                    
								<div class="card">
									<div class="card-header">
										<div class="card-title">Area Chart</div>
									</div>
									 
								</div>
						
                    </div>
                  
                      <div class="col-xl-4 col-lg-5">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">New Séjour</h3>
                            </div>
                            <div class="card-body p-0">
                                <div class="browser-stats">
                                    @foreach($newsejour as $value)
                                    <div class="d-flex align-items-center border-bottom px-4 py-3">
                                        <div class="d-flex support-service2">
                                         <img style="width: 20%" src="{{asset("olevoyage/public/images/$value->bannerimage")}}" alt="" loading="lazy">
                                            <a  href="{{$value->chemin()}}"> <p style="marging-left:10%" class="fs-16 mt-3 mb-0">{{$value->titre}}</p></a>
                                        </div>
                                        <div class="ml-auto">
                                            
                                        </div>
                                    </div>
                                    @endforeach
                                   
                                   

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                  <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Les Réservations</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered border-top mb-0 w-100 text-nowrap">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0">N°</th>
                                                <th class="border-bottom-0">Client</th>
                                                <th class="border-bottom-0">Telephone</th>
                                                <th class="border-bottom-0">voyage</th>
                                                
                                                <th class="border-bottom-0">Totale</th>
                                                <th class="border-bottom-0">Date Séjour</th>
                                                <th class="border-bottom-0">statut</th>
                                               
                                                <th class="border-bottom-0">Detail</th>
                                            </tr>

                                           
                                        <tbody>
                                        <?php foreach ($reservationinv as $key => $value): ?>
                                            <tr>
                                                <td>#{{$value->id}}</td>
                                                <td class="font-weight-semibold">{{$value->name}}</td>
                                                <td class="font-weight-semibold">{{$value->telephone}}</td>
                                                <td class="font-weight-semibold">{{$value->sejour->titre}}</td>
                                                <td class="font-weight-semibold">{{$value->Totale}} DH</td>
                                                <td class="fs-18 font-weight-semibold">
                                                <ul>

                                                         <li>{{$value->datedebut}}</li>
                                                         <li>{{$value->date->dateFin}}</li>
                                                </ul>
                                                
                                                </td>

                                                    @if($value->statut=='En traitement')
																										<td class=""><span class="w-2 h-2 brround bg-danger d-inline-block"></span> {{$value->statut}}</td>

																										@endif
																											@if($value->statut=='Confirmé')
																									<td class="text-warning"><span class="w-2 h-2 brround bg-warning d-inline-block"></span> {{$value->statut}}</td>
																										@endif

																										@if($value->statut=='Payé')
																								<td class="text-success"><span class="w-2 h-2 brround bg-success d-inline-block"></span> {{$value->statut}}</td>

																									@endif

																				@if($value->statut=='refuser')
																							<td class="" style="color:red"><span class="w-2 h-2 brround bg-danger d-inline-block"></span> {{$value->statut}}</td>

																								@endif
                                                <td class="text-right"><a class="btn btn-light btn-sm"  data-toggle="modal" data-target="#exampleModal3detail{{$value->id}}"><i class="fe fe-eye"></i> View Details</a></td>
                                            </tr>
                                            @endforeach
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
    	<!-- -----------------------------------------------------------modeledite -->
			<?php foreach ($reservationinv as $value): ?>
		<div class="modal fade bd-example-modal-lg" id="exampleModal3detail{{$value->id}}" tabindex="-1" role="dialog"  aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<form class="" action="{{route('resarvation.update',['resarvation'=>$value->id])}}"  method="POST">
						@method('PUT')
						@csrf
					<div class="modal-header">
						<h5 class="modal-title" id="example-Modal3">Détails sejour </h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<br>
						<br>
						<div class="container">
							<div class="row ">
								<div class="col-lg-12 col-md-12">
									<div class="card">
										<div class="card-header">
													<h1>Informations de Séjour</h1>
										</div>
										<div class="card-body">
												<div class="card-body leading-normal-2">
													<div class="table-responsive">
													<table class="table mb-0 table-bordered border-top table-striped text-nowrap">
                  <thead>

                  </thead>
                  <tbody>

                    <tr>
                      <td class="font-weight-semibold">Numéro de réservation</td>
                      <td class="font-weight-semibold">#{{$value->id}}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Etat de réservation</td>
                      <td class="font-weight-semibold">En traitment</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Nom de séjour</td>
                      <td class="font-weight-semibold">{{$value->sejour->titre}}</td>
                    </tr>
                  
                    <td class="font-weight-semibold">Date de  voyages</td>
                      <td class="font-weight-semibold">
                        <ul>
                        <label for="">Date debut</label>
                          <li><input type="Date" name="datedebut" class="form-control" value={{$value->datedebut}}></li>
                          <label for="">Date Fin</label>
                          <li><input type="Date" name="datefin" class="form-control" value={{$value->datefin}}></li>
                         
                        </ul>
                      </td>
                 
                    <tr>
                      <td class="font-weight-semibold">Date de réservation / Booking date	</td>
                      <td class="font-weight-semibold">{{$value->created_at}}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Durée:	</td>
                      <td class="font-weight-semibold">{{$value->sejour->jour}} Jour/{{$value->sejour->nuit}} Nuit</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">chamber:	</td>
                      <td class="font-weight-semibold">{{$value->chambers->count()}}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Adultes:	</td>
                      <td class="font-weight-semibold">{{$value->chambers->sum('nbadulte')}}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Enfant (3-12):	</td>
                      <td class="font-weight-semibold">{{$value->chambers->sum('nbenfant')+$value->chambers->sum('nbenfanteme')}}</td>
                    </tr>

                    <tr>
                      <td class="font-weight-semibold">bébé	</td>
                      <td class="font-weight-semibold">{{$value->chambers->sum('nbbebe')}}</td>
                    </tr>

                    
                    
                   
                    <tr>
                      <td class="font-weight-semibold">Payment: </td>
                      <td class="font-weight-semibold">{{$value->Payments}}</td>
                    </tr>


					<tr>
                      <td class="font-weight-semibold">Totale: </td>
                      <td class="font-weight-semibold">{{$value->Totale}} DH</td>
                    </tr>
                   
 <tr>
                      <td class="font-weight-semibold">Utm source: </td>
                      <td class="font-weight-semibold">{{$value->utmsource}}</td>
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
										<br>
										<br>
                                        @if($value->excursions->count()!=0)
										<div class="container">

											<div class="row ">
												<div class="col-lg-12 col-md-12">
													<div class="card">
														<div class="card-header">

														 <h1>reservation__excursions</h1>

														</div>
														<div class="card-body">

																<div class="card-body leading-normal-2">
																	<div class="table-responsive">
																		<table class="table mb-0 table-bordered border-top table-striped text-nowrap">
																			<thead>

																			</thead>
																			<tbody>
																				<?php foreach ($value->excursions as $key => $excursions): ?>


																				<tr>
																					<td class="font-weight-semibold">nom</td>
																					<td class="font-weight-semibold">{{$excursions->excursion}}</td>
																				</tr>
																				<?php endforeach; ?>


																			</tbody>
																		</table>
																	</div>
															</div>
														</div>
													</div>
													</div>
													</div>

														</div>
														<br>
                                                        @endif
										<div class="container">
											<div class="row ">
												<div class="col-lg-12 col-md-12">
													<div class="card">
														<div class="card-header">

														 <h1>Informations client</h1>

														</div>
														<div class="card-body">

																<div class="card-body leading-normal-2">
																	<div class="table-responsive">
																		<table class="table mb-0 table-bordered border-top table-striped text-nowrap">
																			<thead>

																			</thead>
																			<tbody>
																				<tr>
																					<td class="font-weight-semibold">Prénom</td>
																					<td class="font-weight-semibold">{{$value->name}}</td>
																				</tr>
																				<tr>
																					<td class="font-weight-semibold">Email</td>
																					<td class="font-weight-semibold">{{$value->email}}</td>
																				</tr>
																				<tr>
																					<td class="font-weight-semibold">Numéro de téléphone</td>
																					<td class="font-weight-semibold">{{$value->telephone}}</td>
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
														<div class="container">
															<div class="row ">
																<div class="col-lg-12 col-md-12">
																	<div class="card">
																		<div class="card-header">
																		 <h1>Payments</h1>

																		</div>
																		<div class="card-body">

																				<div class="card-body leading-normal-2">
																					<div class="table-responsive">
																						<table class="table mb-0 table-bordered border-top table-striped text-nowrap">
																							<thead>

																							</thead>
																							<tbody>
																								<tr>
																									<td class="font-weight-semibold">AVANCE</td>
																									<td class="font-weight-semibold"><input type="text" class="form-control" name="Avance" value="{{$value->Avance}}"></td>
																								</tr>
																								<tr>
																									<td class="font-weight-semibold">Total</td>
																									<td class="font-weight-semibold"><input type="text" class="form-control" name="totale" value="{{$value->Totale}}"></td>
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
					<div class="modal-footer">
							<button type="submit" class="btn btn-danger"> Modifier</button>
					</div>
					</form>
				</div>
			</div>
		</div>
		@endforeach



@endsection	