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
				<div class="app-content" style="padding:5px">
                <div class="side-app">
						<div class="page-header">
							<h4 class="page-title">Les payment</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="side-menu__icon fa fa-flag"></i> payment</a></li>
								<li class="breadcrumb-item active" aria-current="page">Afficher</li>
							</ol>
						</div>
						@include('error.alert')

					</div>

					<div class="card">
									<div class="card-header">
										<h3 class="card-title">payment</h3>
										<button style="margin-left:85% !important;" data-toggle="modal" data-target="#exampleModal3" type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i>Ajoute</button>
									</div>
									<div class="table-responsive">
										<table class="table card-table table-vcenter text-nowrap table-primary mb-0">
											<thead class="bg-primary text-white">
												<tr>
													<th class="text-white">N°</th>
													<th class="text-white">Nom</th>
                          	<th class="text-white">Rib</th>
                            <th class="text-white">statut</th>
													<th class="text-white">Edite</th>
													<th class="text-white">Delete</th>



												</tr>
											</thead>
											<tbody>
											@foreach($payments as $payment)
												<tr>
                          <td style="width: 20%;" >{{$payment->id}}</td>


													<td>{{$payment->nom}}</td>
                          	<td>{{$payment->rib}}</td>

                            @if($payment->statut=="public")
  													<td class="text-success"><span class="w-2 h-2 brround bg-success d-inline-block"></span> {{$payment->statut}}</td>
  													@else
  													<td class="text-danger"><span class="w-2 h-2 brround bg-danger d-inline-block"></span> {{$payment->statut}}</td>
  													@endif


												<td>

													<a href="#" data-id="{{$payment->id}}" data-statut="{{$payment->statut}}" data-rib="{{$payment->rib}}" data-nom="{{$payment->nom}}" data-toggle="modal" data-target="#exampleModal3edite " class="btn btn-primary editbtn"><i class="fa fa-pencil"></i></a>


												</td>
												<td>
												@csrf
                                                     @method('DELETE')
													 <a href="{{route('deletepayment',['id'=>$payment->id])}}" class=" btn btn-danger remove "><i class="fa fa-trash-o"></i></a>
												</td>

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
							<h5 class="modal-title" id="example-Modal3">Ajouter payment</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form action="{{route('payment.store')}}" method="POST" enctype="multipart/form-data">
							@csrf
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Nom payment</label>
									<input type="text" required name="nom" class="form-control" id="recipient-name">
								</div>
                <div class="form-group">
									<label for="recipient-name" class="form-control-label">Rip</label>
									<input type="text" required name="rib" class="form-control" id="recipient-name">
								</div>
                <div class="form-group">
									<label for="recipient-name" class="form-control-label">logo</label>
									<input type="file" required name="logo" class="form-control" id="recipient-name">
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
							<h5 class="modal-title" id="example-Modal3">Ajouter payment</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form action="{{route('payment.update',[0])}}" method="POST" enctype="multipart/form-data" >
							@method('PUT')
							@csrf
							<input type="hidden" name="id" id="idpayment">
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Nom payment</label>
									<input type="text" required name="nom" class="form-control" id="nom">
								</div>
                <div class="form-group">
                  <label for="recipient-name" class="form-control-label">Rip</label>
                  <input type="text" required name="rib" class="form-control" id="rib">
                </div>
                <div class="form-group">
                  <label for="recipient-name" class="form-control-label">logo</label>
                  <input type="file"  name="logo" class="form-control" id="recipient-name">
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
   title: 'Sur De supprimé cette payment ?',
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
         'payment supprimé',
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
   var rib = $(this).data("rib");
	$('#nom').val(nom);
	$('#idpayment').val(id);
  $('#rib').val(rib);

  var statut=$(this).data("statut");
  $('#nomstatut').html(statut);


  if( statut=='public')
  {
    $('#statut').prop( "checked", true );
  }

 });



});
</script>
                    @endsection
