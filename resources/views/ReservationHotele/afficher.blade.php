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
            @include('admin.menuleft',['reservations'=>App\Reservation::where('statut','En traitement')->orderBy('id','desc')->get(),'user'=>App\User::where('id',(Auth::user()->id))->first(),'Surmesure'=>App\Surmesure::where('statut',0)->orderBy('id','desc')->get()])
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
				<form  id="formville" action="{{route('Searchville')}}" >
				@csrf
			<select id="selectpays" onChange="document.getElementById('formville').submit()"   name="idville" class="form-control ">

					 <option value="" selected>Sejour</option>


					 </select>
				 </form>
	</div>


							</div>
 @if(count($reservationhotel))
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
													<th class="text-white">Date reservation</th>
													<th class="text-white">statut</th>
													<th class="text-white">Edite</th>
													<th class="text-white">Delete</th>
													<th class="text-white">action</th>
												</tr>
											</thead>


											<tbody>
											<?php foreach ($reservationhotel as $key => $value): ?>


													<tr>
														<th scope="row">#{{$value->id}}</th>
														<td>{{$value->user->name}}</td>
														 <td>{{$value->user->telephone}}</td>	
															<td>{{$value->Hotel->nom}}</td>
																<td>{{$value->nb_adulte}}</td>
																<td>
																 <ul>
																<li>{{$value->datedebut}}</li>
																<li>{{$value->datefin}}</li>
																</ul>
																</td>
																<td>{{$value->Avance}} DH</td>
																<td>{{$value->Totale}} DH</td>
															<td>{{$value->Payments}}</td>
														<td>{{$value->created_at}}</td>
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
													<td class="text-danger"><span class="w-2 h-2 brround bg-danger d-inline-block"></span> {{$value->statut}}</td>

																	@endif

													<td>
                       @if($value->statut!='En traitement' &&  $value->statut!='refuser')
														<a href=""  class="btn btn-primary "  data-toggle="modal" data-target="#exampleModal3detailhotel{{$value->id}}"><i class="fa fa-pencil"></i></a>

                             @endif
													</td>

													<td>
													@csrf

																											 @method('DELETE')
														 <a href="{{route('deletereservationhotel',['id'=>$value->id])}}" class=" btn btn-danger remove "><i class="fa fa-trash-o"></i></a>
													</td>
										         <td>
															 <div class="dropdown show">
														<a href="{{route('reservationfacture',['id'=>$value->id])}}" style="background-color:#f59531" class="btn  " >
                                      Facture
														</a>

													</div>
														 </td>
													</tr>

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
												{{ $reservationhotel->appends(Request::all())->links() }}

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
			

			<!-- -----------------------------------------------------------modeledite -->
		
        <?php foreach ($reservationhotel as $reservation): ?>
        <div class="modal fade bd-example-modal-lg" id="exampleModal3detailhotel{{$reservation->id}}" tabindex="-1" role="dialog"  aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <form class="" action="{{route('reservationhotel.update',['reservationhotel'=>$reservation->id])}}"  method="POST">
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
                      <td class="font-weight-semibold">#{{$reservation->id}}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Etat de réservation</td>
                      <td class="font-weight-semibold">En traitment</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Nom de l'hotel</td>
                      <td class="font-weight-semibold">{{$reservation->hotel->nom}}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Date de  voyages</td>
                      <td class="font-weight-semibold">
                        <ul>
                          <li>{{$reservation->datedebut}}</li>
                          <li>{{$reservation->datefin}}</li>
                        </ul>
                      </td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Date de réservation / Booking date   </td>
                      <td class="font-weight-semibold">{{$reservation->created_at}}</td>
                    </tr>
                    
                    <tr>
                      <td class="font-weight-semibold">Personnes:   </td>
                      <td class="font-weight-semibold">{{$reservation->nb_adulte}}</td>
                    </tr>
                    @if($reservation->nb_enfant !=0)
                    <tr>
                      <td class="font-weight-semibold">Enfant: </td>
                      <td class="font-weight-semibold">{{$reservation->nb_enfant}}</td>
                    </tr>
                    @endif
                    
                    <tr>
                      <td class="font-weight-semibold">Payment: </td>
                      <td class="font-weight-semibold">{{$reservation->Payments}}</td>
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
                                              <td class="font-weight-semibold">{{$reservation->user->name}}</td>
                                            </tr>
                                            <tr>
                                              <td class="font-weight-semibold">Email</td>
                                              <td class="font-weight-semibold">{{$reservation->user->email}}</td>
                                            </tr>
                                            <tr>
                                              <td class="font-weight-semibold">Numéro de téléphone</td>
                                              <td class="font-weight-semibold">{{$reservation->user->telephone}}</td>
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
                                                  <td class="font-weight-semibold"><input type="text" class="form-control" name="Avance" value="{{$reservation->Avance}}"></td>
                                                </tr>
                                                <tr>
                                                  <td class="font-weight-semibold">Total</td>
                                                  <td class="font-weight-semibold"><input type="text" class="form-control" name="totale" value="{{$reservation->Totale}}"></td>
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
