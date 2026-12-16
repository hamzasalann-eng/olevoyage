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
				 			 <!-- Sidebar menu-->
           @include('admin.menuleft',['reservations'=>App\Reservation::where('statut','En traitement')->orderBy('id','desc')->get(),'user'=>App\User::where('id',(Auth::user()->id))->first(),'Surmesure'=>App\Surmesure::where('statut',0)->orderBy('id','desc')->get()])
                     <!-- Sidebar menu-->


                     <!-- Sidebar menu-->

				<!--app content-->
				<div class="app-content">
                <div class="side-app">
						<div class="page-header">
							<h4 class="page-title">Les categories</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="side-menu__icon fa fa-flag"></i> categories</a></li>
								<li class="breadcrumb-item active" aria-current="page">Afficher</li>
							</ol>
						</div>
						@include('error.alert')

					</div>

					<div class="card">
									<div class="card-header">
										<h3 class="card-title">categories</h3>
										 <!--<button style="margin-left:80% !important;" data-toggle="modal" data-target="#exampleModal3" type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i>Ajoute</button>-->
									</div>
									<div class="table-responsive">
										<table class="table card-table table-vcenter text-nowrap table-primary mb-0">
											<thead class="bg-primary text-white">
												<tr>
													<th class="text-white">N°</th>
													<th class="text-white">Nom</th>
                                                    <th class="text-white">Parent categorie</th>
													<th class="text-white">Statut</th>
													 <!--<th class="text-white">Edite</th>-->
													 <!--<th class="text-white">Delete</th>-->

												</tr>
											</thead>
											<tbody>
											@foreach($lescategories as $categories)
												<tr>
													<th scope="row">#{{$categories->id}}</th>
													<td>{{$categories->nom}}</td>
                                                    <td>{{$categories->parentcategorie->nom}}</td>
													@if($categories->statut=="public")
													<td class="text-success"><span class="w-2 h-2 brround bg-success d-inline-block"></span> {{$categories->statut}}</td>
													@else
													<td class="text-danger"><span class="w-2 h-2 brround bg-danger d-inline-block"></span> {{$categories->statut}}</td>
													@endif
												 <!--<td>

													<a href="#" data-id="{{$categories->id}}" data-statut="{{$categories->statut}}" data-idpc="{{$categories->parentcategorie_id}}" data-nom="{{$categories->nom}}" data-toggle="modal" data-target="#exampleModal3edite " class="btn btn-primary editbtn"><i class="fa fa-pencil"></i></a>


												</td>-->
												 <!--<td>
												@csrf
                                                     @method('DELETE')
													 <a href="{{route('deletecategories',['id'=>$categories->id])}}" class=" btn btn-danger remove "><i class="fa fa-trash-o"></i></a>
												</td>-->

												</tr>

												@endforeach
											</tbody>
										</table>
									</div>
									<!-- table-responsive -->
								</div>
								<!-- -------------------------------------------------modelajouter -->
						<!-- Message Modal -->
			<div class="modal fade" id="exampleModal3" tabindex="-1" role="dialog"  aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="example-Modal3">Ajouter categories</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form action="{{route('categories.store')}}" method="POST">
							@csrf
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Nom categories</label>
									<input type="text" required name="nom" class="form-control" id="recipient-name">
								</div>
                                <div class="form-group">
												<div class="row">
													<div class="col-md-3">
													<label for="recipient-name" class="form-control-label">Nom pays</label>
													</div>

														<select id="selectpays" required name="idpc" class="form-control ">
															<option value="" selected>choix </option>
															@foreach($pcs as $pc)
															<option value="{{$pc->id}}">{{$pc->nom}}</option>
															@endforeach

														</select>

												</div>
									</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary">Ajouter</button>
						</div>
						</form>
					</div>
				</div>
			</div>

			<!-- -----------------------------------------------------------modeledite -->
			<div class="modal fade" id="exampleModal3edite" tabindex="-1" role="dialog"  aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="example-Modal3">Modifier categories</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form action="{{route('categories.update',[0])}}" method="POST">
							@method('PUT')
							@csrf
							<input type="hidden" name="idcategorie" id="idcategories">
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Nom categories</label>
									<input type="text" required name="nom" class="form-control" id="nom">
								</div>
                                <div class="form-group">
												<div class="row">
													<div class="col-md-3">
													<label for="recipient-name" class="form-control-label">Nom pays</label>
													</div>

														<select id="selectpc" required name="idpc" class="form-control ">
															<option value="" selected>choix </option>
															@foreach($pcs as $pc)
															<option value="{{$pc->id}}">{{$pc->nom}}</option>
															@endforeach

														</select>

												</div>
									</div>
								<div class="form-group">
													<div class="form-label">Statut</div>
													<label class="custom-switch">
														<input type="checkbox" id="statut" name="statu"  name="custom-switch-checkbox" class="custom-switch-input">
														<span class="custom-switch-indicator"></span>
														<span id="nomstatut" class="custom-switch-description">public</span>
													</label>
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

					<!-- Back to top -->
		<a href="#top" id="back-to-top"><i class="fe fe-arrow-up"></i></a>



					@include('admin.footer')
					<script src="{{asset('../../assets/js/selectize.min.js')}}"></script>
					<script src="{{asset('../../assets/plugins/select2/select2.full.min.js')}}"></script>
		<script src="{{asset('../../assets/js/select2.js')}}"></script>
					<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.0/axios.min.js" ></script>
<script>
    $(document).ready(function(){
        $('.remove').on('click', function (event) {
    event.preventDefault();
    const url = $(this).attr('href');
      Swal.fire({
   title: 'Sur De supprimé cette categories ?',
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
         'categories supprimé',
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
     var idpc = $(this).data("idpc");
	$('#nom').val(nom);
	$('#idcategories').val(id);

	var idpays=$(this).data("idpays");

	var statut=$(this).data("statut");
	$('#nomstatut').html(statut);
    $('#selectpc option[value='+idpc+']').attr('selected','selected')

	if( statut=='public')
	{
		$('#statut').prop( "checked", true );


	}

 });


});
</script>
                    @endsection
