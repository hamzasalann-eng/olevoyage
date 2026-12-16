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
			@include('admin.menuleft',['reservations'=>App\Reservation::where('statut','En traitement')->limit(10)->orderBy('id','desc')->get(),'user'=>App\User::where('id',(Auth::user()->id))->first(),'Surmesure'=>App\Surmesure::where('statut',0)->orderBy('id','desc')->get()])

                     <!-- Sidebar menu-->

				<!--app content-->
				<div class="app-content">
                <div class="side-app">
						<div class="page-header">
							<h4 class="page-title">Les sejour</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="side-menu__icon fa fa-flag"></i> sejour</a></li>
								<li class="breadcrumb-item active" aria-current="page">Afficher</li>
							</ol>
						</div>
						@include('error.alert')


					</div>

					<div class="card">


						<div class="row card-header" >
							<div class="col-sm-3">

								<form id="formcat" action="{{route('Searchcategorie')}}" >
								@csrf
              <select id="selectpays" onChange="document.getElementById('formcat').submit()"  name="idcat" class="form-control ">

	                 <option value="" selected>choix categorie</option>

	                        @foreach($categories as $categorie)
	                       <option value="{{$categorie->id}}" >{{$categorie->nom}}</option>
	                      	@endforeach
                   </select>
                 </form>
				</div>

			<div class=" col-sm-3">
				<form  id="formville" action="{{route('Searchville')}}" >
				@csrf
			<select id="selectpays" onChange="document.getElementById('formville').submit()"   name="idville" class="form-control ">

					 <option value="" selected>choix Ville</option>
									@foreach($villes as $ville)
								 <option value="{{$ville->id}}" >{{$ville->nom}}</option>
									@endforeach
					 </select>
				 </form>
	</div>
	<div class=" col-sm-5">
	<form action="{{route('Searchtitre')}}" >
	@csrf
	<div class="input-group">
<input type="text" class="form-control"  name="titre" placeholder=" Titre">
<div class="input-group-append ">
<button type="submit" class="btn btn-primary ">
	<i class="fa fa-search mr-2" aria-hidden="true"></i> Titre
</button>
</form>
</div>
</div>
</div>

							</div>
									<div class="table-responsive">
										<table class="table card-table table-vcenter text-nowrap table-primary mb-0">
											<thead class="bg-primary text-white">
												<tr>
													<th class="text-white">image</th>
													<th class="text-white">Title</th>
													 
													<th class="text-white">Categorie</th>
													<th class="text-white">N°Personnes</th>
													<th class="text-white">statut</th>
													<th class="text-white">Date</th>
													<th class="text-white">top</th>
                                                                                                        <th class="text-white">sans visa</th>
                                                                                                        <th class="text-white">Croisière</th>
                                                                                                      
													<th class="text-white">En groupe</th>
													<th class="text-white">A la carte</th>
													<th class="text-white">détail</th>
													<th class="text-white">Edite</th>
													<th class="text-white">Delete</th>

													<th class="text-white">Send whatsapp</th>


												</tr>
											</thead>
											<tbody>
											@foreach($sejours as $sejour)
												<tr>
													<td style="width: 20%;" ><img class="image" style="width: 20%;" loading="lazy" src="{{asset("public/images/$sejour->bannerimage")}}"></td>
													<td>{{$sejour->titre}}</td>

														 
													<td>{{$sejour->categorie->nom}}</td>
													<td>{{$sejour->maxperssone}}</td>

													@if($sejour->statut=="public")
													<td class="text-success"><span class="w-2 h-2 brround bg-success d-inline-block"></span> {{$sejour->statut}}</td>
													@else
													<td class="text-danger"><span class="w-2 h-2 brround bg-danger d-inline-block"></span> {{$sejour->statut}}</td>
													@endif
													<td>{{$sejour->created_at->format('d/m/Y')}}</td>
													<td><input type="checkbox" {{$sejour->top==1 ? 'checked ' : ''}}  value="{{$sejour->id}}" class="top" ></td>
                                                                                                        @if($sejour->pays_id !=1)
                                                                                                        <td><input type="checkbox" {{$sejour->sans_visa==1 ? 'checked ' : ''}}  value="{{$sejour->id}}" class="sans_visa" ></td>
                                                                                                        <td><input type="checkbox" {{$sejour->Croisiere==1 ? 'checked ' : ''}}  value="{{$sejour->id}}" class="croisiere" ></td>
                                                                                                        @else
                                                                                                      <td> </td>
                                                                                                      <td> </td>
                                                                                                        @endif
                                                                                                        
  													 
                                                                                                        <td><input type="checkbox" {{$sejour->en_groupe==1 ? 'checked ' : ''}}  value="{{$sejour->id}}" class="en_groupe" ></td>
                                                                                                        <td><input type="checkbox" {{$sejour->a_la_carte==1 ? 'checked ' : ''}}  value="{{$sejour->id}}" class="a_la_carte" ></td>
                                                                                                        
													<td><a style="background-color:#f59531" data-toggle="modal" data-target="#detail{{$sejour->id}} " class="btn "><i class="fe fe-eye"></i></a></td>
												<td>
													<a href="{{route('sejour.show',['sejour'=>$sejour->id])}}" class="btn btn-primary "><i class="fa fa-pencil"></i></a>

												</td>
												<td>
												@csrf
                                                     @method('DELETE')
													 <a href="{{route('deletesejour',['id'=>$sejour->id])}}" class=" btn btn-danger remove "><i class="fa fa-trash-o"></i></a>
												</td>

												<td>
													<a style="background-color: #25D366 !important " 
                                                    data-toggle="modal" onclick="getidsejourforsendwhtsp({{$sejour->id}})" data-target="#exampleModalsendw "
													 class="btn btn-primary "><i class="fa fa-pencil"></i></a>

												</td>

												</tr>


												@endforeach
											</tbody>
										</table>
									</div>
									<!-- table-responsive -->
								</div>
								<div  class="card-body">
										<div class="pagination-wrapper">
											<nav aria-label="Page navigation">
												<ul class="pagination mb-0">
												{{ $sejours->appends(Request::all())->links() }}

												</ul>
											</nav>
										</div>
										<!-- pagination-wrapper -->
									</div>

								<!-- -------------------------------------------------modelajouter -->
						<!-- Message Modal -->
						<?php foreach ($sejours as $sejour): ?>
					<div class="modal fade bd-example-modal-lg" id="detail{{$sejour->id}}" tabindex="-1" role="dialog"  aria-hidden="true">
						<div class="modal-dialog modal-lg" role="document">
							<div class="modal-content">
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
																				<td class="font-weight-semibold">Title</td>
																				<td class="font-weight-semibold">#{{$sejour->titre}}</td>
																			</tr>
																			<tr>
																				<td class="font-weight-semibold">Destination</td>
																				<td class="font-weight-semibold">{{$sejour->ville->nom}}</td>
																			</tr>
																			<tr>
																				<td class="font-weight-semibold">Categorie</td>
																				<td class="font-weight-semibold">{{$sejour->categorie->nom}}</td>
																			</tr>
																			<tr>
																				<td class="font-weight-semibold">N°Personnes</td>
																			<td class="font-weight-semibold">{{$sejour->maxperssone}}</td>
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

																	 <h1>Les dates desponible</h1>

																	</div>
																	<div class="card-body">

																			<div class="card-body leading-normal-2">
																				<div class="table-responsive">
																					<table class="table mb-0 table-bordered border-top table-striped text-nowrap">
																						<thead>
																							<th>date Debut</th>
																							<th>date fin</th>
																							<th>N° place</th>
																								<th>la List</th>
																							<th>List en Excel</th>

																						</thead>
																						<tbody>
																							<?php foreach ($sejour->dates as $key => $value): ?>
																							<tr>
																								<td>{{$value->dateDebut}}</td>
																								<td>{{$value->dateFin}}</td>
																								<td>{{$value->reservation->count()}}</td>
																								<td> <a href="{{route('Reservationdate',['id'=>$value->id])}}" class="btn btn-primary" >List</a></td>

																									<td> <a href="{{route('ReservationExcel',['id'=>$value->id])}}" class="btn btn-success" >Excel</a></td>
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
								</div>

								</form>
							</div>
						</div>
					</div>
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


                                      			<!-- -----------------------------------------------------------send whtsapp -->
			<div class="modal fade" id="exampleModalsendw" tabindex="-1" role="dialog"  aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="example-Modal3">Message pour whatsapp</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form action="{{route('sendwhatsapp')}}" method="POST">
						
							@csrf
							
								<div class="form-group">
									<input type="hidden" id="sendMessageIdSejour" name="sendMessageIdSejour">
									<label for="recipient-name" class="form-control-label">Message</label>
									<textarea  rows="3" cols="3"  required name="messageW" class="form-control" id="messageW">
										</textarea>
								</div>

						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary">Send</button>
						</div>
						</form>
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
   title: 'Sur De supprimé cette sejour ?',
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

 $('.top').on('click', function (event) {
	 
	data=new FormData()
    data.append('idsejour',event.target.value)
    axios.post("{{route('top')}}",data).then(
        res=>{
						if(res.data==1)
			{
				Swal.fire({
  position: 'center',
  icon: 'success',
  title: 'le sejour et top',
  showConfirmButton: false,
  timer: 1000
})
			}
			else{
				Swal.fire({
  position: 'center',
  icon: 'error',
  title: 'le sejour  no top',
  showConfirmButton: false,
  timer: 1000
})
			}
		})

});


 $('.sans_visa').on('click', function (event) {
	 
	data=new FormData()
    data.append('idsejour',event.target.value)
    axios.post("{{route('sans_visa')}}",data).then(
        res=>{
						if(res.data==1)
			{
				Swal.fire({
  position: 'center',
  icon: 'success',
  title: 'le sejour et sans visa ',
  showConfirmButton: false,
  timer: 1000
})
			}
			else{
				Swal.fire({
  position: 'center',
  icon: 'error',
  title: 'le sejour avec visa',
  showConfirmButton: false,
  timer: 1000
})
			}
		})

});



 $('.croisiere').on('click', function (event) {
	 
	data=new FormData()
    data.append('idsejour',event.target.value)
    axios.post("{{route('Croisiere')}}",data).then(
        res=>{
						if(res.data==1)
			{
				Swal.fire({
  position: 'center',
  icon: 'success',
  title: 'le sejour avec croisiére ',
  showConfirmButton: false,
  timer: 1000
})
			}
			else{
				Swal.fire({
  position: 'center',
  icon: 'error',
  title: 'le sejour sans croisiére  ',
  showConfirmButton: false,
  timer: 1000
})
			}
		})

});






 $('.hotelactive').on('click', function (event) {
	 
	data=new FormData()
    data.append('idsejour',event.target.value)
    axios.post("{{route('hotel')}}",data).then(
        res=>{
						if(res.data==1)
			{
				Swal.fire({
  position: 'center',
  icon: 'success',
  title: 'le séjour et  un Hôtel',
  showConfirmButton: false,
  timer: 1000
})
			}
			else{
				Swal.fire({
  position: 'center',
  icon: 'error',
  title: "le séjour n'est pas Hôtel",
  showConfirmButton: false,
  timer: 1000
})
			}
		})

});



});




    function getidsejourforsendwhtsp(id)
    {
    	$('#sendMessageIdSejour').val(id)
    }



 $('.en_groupe').on('click', function (event) {
	 
	data=new FormData()
    data.append('idsejour',event.target.value)
    axios.post("{{route('change_sejour_en_groupe')}}",data).then(
        res=>{
						if(res.data==1)
			{
				Swal.fire({
  position: 'center',
  icon: 'success',
  title: 'le sejour et en groupe ',
  showConfirmButton: false,
  timer: 1000
})
			}
			else{
				Swal.fire({
  position: 'center',
  icon: 'error',
  title: 'le sejour pas en groupe',
  showConfirmButton: false,
  timer: 1000
})
			}
		})

});


 $('.a_la_carte').on('click', function (event) {
	 
	data=new FormData()
    data.append('idsejour',event.target.value)
    axios.post("{{route('change_sejour_a_la_carte')}}",data).then(
        res=>{
						if(res.data==1)
			{
				Swal.fire({
  position: 'center',
  icon: 'success',
  title: 'le sejour a la carte ',
  showConfirmButton: false,
  timer: 1000
})
			}
			else{
				Swal.fire({
  position: 'center',
  icon: 'error',
  title: 'le sejour pas a la carte',
  showConfirmButton: false,
  timer: 1000
})
			}
		})

});
</script>
          @endsection
					