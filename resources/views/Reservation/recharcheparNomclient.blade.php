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
				 @include('admin.menuleft',['reservations'=>App\Reservation::where('statut','En traitement')->orderBy('id','desc')->get(),'user'=>App\User::where('id',(Auth::user()->id))->first(),'reservationshotel'=>App\Reservation_hotel::where('statut','En traitement')->orderBy('id','desc')->get()])()])

                     <!-- Sidebar menu-->

				<!--app content-->
		<div class="app-content" style="padding:5px">
                <div class="side-app">
						<div class="page-header">
							<h4 class="page-title">Les Reservation</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="side-menu__icon fa fa-flag"></i> Reservation</a></li>
								<li class="breadcrumb-item active" aria-current="page">Afficher</li>
							</ol>
						</div>
						@include('error.alert')
					</div>

					<div class="card" >

						<div class="row card-header" >
							<div class=" col-sm-3">
							<form action="{{route('Searchnumero')}}" >
							@csrf
							<div class="input-group">
						<input type="text" class="form-control"  name="code" placeholder="Numéro">
						<div class="input-group-append ">
						<button type="submit" class="btn btn-primary ">
							<i class="fa fa-search mr-2" aria-hidden="true"></i> Numéro
						</button>
						</form>
						</div>
						</div>
						</div>

						<div class=" col-sm-3">
						<form action="{{route('Searchnomclient')}}" >
						@csrf
						<div class="input-group">
					<input type="text" class="form-control"  name="nom" placeholder="Nom client">
					<div class="input-group-append ">
					<button type="submit" class="btn btn-primary ">
						<i class="fa fa-search mr-2" aria-hidden="true"></i> Nom client
					</button>
					</form>
					</div>
					</div>
					</div>

			<div class=" col-sm-3">
				<form  id="formsejour" action="{{route('Searchsejour')}}" >
				@csrf
			<select  onChange="document.getElementById('formsejour').submit()"   name="idsejour" class="form-control ">

					 <option value="" selected>Sejour</option>
					 @foreach($sejours as $value)
					 <option value="{{$value->id}}" >{{$value->titre}}</option>
					 @endforeach


					 </select>
				 </form>
	</div>



							</div>
 @if(count($clients))
									<div class="table-responsive">
										<table class="table card-table table-vcenter text-nowrap table-primary mb-0">
											<thead class="bg-primary text-white">
												<tr>
													<th class="text-white">N°</th>
													<th class="text-white">client</th>
													<th class="text-white">telephone</th>
													<th class="text-white">voyage</th>
											    <th class="text-white">N° personne</th>
													<th class="text-white">les dates</th>
													<th class="text-white">Avance</th>
													<th class="text-white">Totale</th>
													<th class="text-white">Payments</th>
													<th class="text-white">Date reservations</th>
													<th class="text-white">statut</th>
													<th class="text-white">Edite</th>
													<th class="text-white">Delete</th>
													<th class="text-white">Voucher</th>
												</tr>
											</thead>


											<tbody>
											<?php foreach ($clients as $key => $client): ?>
                        <?php foreach ($client->reservations as $key => $value): ?>

													<tr>
														<th scope="row">#{{$value->id}}</th>
														<td>{{$value->user->name}}</td>
																											<td>{{$value->user->telephone}}</td>
																											<td>{{$value->sejour->titre}}</td>
																												<td>{{$value->nb_adulte}}</td>
																												<td>
																													<ul>
																														<li>{{$value->date->dateDebut}}</li>
																														<li>{{$value->date->dateFin}}</li>

																													</ul>
																												</td>
																												<td></td>
																												<td>{{$value->Totale}} DH</td>
																													<td>{{$value->Payments}}</td>
																											<td>{{$value->created_at}}</td>											<th></th>


																											<td>
                       @if($value->statut!='En traitement' &&  $value->statut!='refuser')
														<a href=""  class="btn btn-primary "  data-toggle="modal" data-target="#exampleModal3detail{{$value->id}}"><i class="fa fa-pencil"></i></a>

                             @endif
													</td>
													<td>
													@csrf

																											 @method('DELETE')
														 <a href="{{route('deletereservation',['id'=>$value->id])}}" class=" btn btn-danger remove "><i class="fa fa-trash-o"></i></a>
													</td>
										         <td>
															 <div class="dropdown show">
														<a href="{{route('reservationfacture',['id'=>$value->id])}}" target="_blank"  style="background-color:#f59531" class="btn  " >
                                      Voucher
														</a>


													</div>
														 </td>
													</tr>
                        <?php endforeach; ?>
													<?php endforeach; ?>
		                 <tbody>

										</table>

									</div>
									<!-- table-responsive -->
								</div>


								<div style="margin-left:40%" class="card-body">
										<div class="pagination-wrapper">
											<nav aria-label="Page navigation">
												<ul class="pagination mb-0">
												{{ $clients->appends(Request::all())->links() }}

												</ul>
											</nav>
										</div>
										<!-- pagination-wrapper -->
										@else
										 <br>
										 <h2 style=" padding: 200px; text-align: center;" >Rien......</h2>
										 @endif
									</div>


								<!-- -------------------------------------------------modelajouter -->
						<!-- Message Modal -->
						<?php foreach ($clients as $key => $client): ?>
                        <?php foreach ($client->reservations as $key => $value): ?>
		<div class="modal fade bd-example-modal-lg" id="exampleModal3detail{{$value->id}}" tabindex="-1" role="dialog"  aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<form class="" action="{{route('resarvation.update',['resarvation'=>$value->id])}}"  method="POST">
						@method('PUT')
						@csrf
					<div class="modal-header">
						<h5 class="modal-title" id="example-Modal3">Détails sejour</h5>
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
																	<td class="font-weight-semibold">{{$value->statut}}</td>
																</tr>
																<tr>
																	<td class="font-weight-semibold">Nom de séjour</td>
																	<td class="font-weight-semibold">{{$value->sejour->titre}}</td>
																</tr>
																<tr>
																	<td class="font-weight-semibold">Date de  voyages</td>
																	<td class="font-weight-semibold">
																		<ul>
																			<li>{{$value->date->dateDebut}}</li>
																			<li>{{$value->date->dateFin}}</li>
																		</ul>

																	</td>
																</tr>
																<tr>
																	<td class="font-weight-semibold">Date de réservation / Booking date	</td>
																	<td class="font-weight-semibold">{{$value->created_at}}</td>
																</tr>
																<tr>
																	<td class="font-weight-semibold">Durée:	</td>
																	<td class="font-weight-semibold">{{$value->sejour->jour}} Jour/{{$value->sejour->nuit}} Nuit</td>
																</tr>
																<tr>
																	<td class="font-weight-semibold">Personnes:	</td>
																	<td class="font-weight-semibold">{{$value->nb_adulte}}</td>
																</tr>
																@if($value->nb_enfant !=0)
                    <tr>
                      <td class="font-weight-semibold">Enfant: </td>
                      <td class="font-weight-semibold">{{$value->nb_enfant}}</td>
                    </tr>
                    @endif
															
																<tr>
																	<td class="font-weight-semibold">Lieux depart:	</td>
																	<td class="font-weight-semibold">{{$value->lieuxdepart}}</td>
																</tr>
																<tr>
																	<td class="font-weight-semibold">Payment:	</td>
																	<td class="font-weight-semibold">{{$value->Payments}}</td>
																</tr>

																<tr>
																	<td class="font-weight-semibold">Total:	</td>
																	<td class="font-weight-semibold">{{$value->Totale}} DH</td>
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
																					<td class="font-weight-semibold">{{$value->user->name}}</td>
																				</tr>
																				<tr>
																					<td class="font-weight-semibold">Email</td>
																					<td class="font-weight-semibold">{{$value->user->email}}</td>
																				</tr>
																				<tr>
																					<td class="font-weight-semibold">Numéro de téléphone</td>
																					<td class="font-weight-semibold">{{$value->user->telephone}}</td>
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
		@endforeach

			<!-- -----------------------------------------------------------modeledite -->
			<div class="modal fade" id="exampleModal3edite" tabindex="-1" role="dialog"  aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="example-Modal3">Ajouter sejour</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form action="{{route('sejour.update',[0])}}" method="POST">
							@method('PUT')
							@csrf
							<input type="hidden" name="idsejour" id="idsejour">
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Nom sejour</label>
									<input type="text" required name="nom" class="form-control" id="nom">
								</div>

						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary">update</button>
						</div>
						</form>
					</div>
				</div>
			</div>
                    </div>

					@include('admin.footer')
					  </div>


					<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.0/axios.min.js" ></script>
<script>
    $(document).ready(function(){
        $('.remove').on('click', function (event) {
    event.preventDefault();
    const url = $(this).attr('href');
      Swal.fire({
   title: 'Sur De supprimé cette Reservation ?',
   text: "Elle va être supprimé défénitivement",
   icon: 'warning',
   showCancelButton: true,
   confirmButtonColor: '#d33',
   cancelButtonColor: '#3085d6',
   confirmButtonText: 'Oui, Supprimé!',
   cancelButtonText: 'Annuler'
   }).then((result) => {
   if (result.isConfirmed) {
      Swal.fire(
         'Supprimé',
         'sejour supprimé',
         'success'
      );
    window.location.href = url;
  }
})
});
$("a.editbtn").on('click',function(e){
     e.preventDefault();

	 var nom = $(this).data("nom");
	 var id = $(this).data("id");
	$('#nom').val(nom);
	$('#idsejour').val(id);

 });


});
</script>
                    @endsection
