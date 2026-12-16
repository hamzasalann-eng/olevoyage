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
							<h4 class="page-title">Les user</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="side-menu__icon fa fa-flag"></i> user</a></li>
								<li class="breadcrumb-item active" aria-current="page">Afficher</li>
							</ol>
						</div>
						@include('error.alert')
					
					</div>
                    
					<div class="card">
					
									<div class="card-header">
									
									<div class="row "  style="margin-left:60% !important;">
									<div class="col-sm-10">
									<form action="{{route('Searchnom')}}" >
									@csrf
									<div class="input-group">
							<input type="text" class="form-control " name="nom" placeholder=" nom">
							<div class="input-group-append ">
								<button type="submit" class="btn btn-primary ">
									<i class="fa fa-search mr-2" aria-hidden="true"></i> Nom
								</button>
								</form>
							</div>
						</div>
						</div>
						<div class="col-sm-2">
										<button data-toggle="modal" data-target="#exampleModal3" type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i>Ajoute</button>
										</div>
										</div>
									</div>
									<div class="table-responsive">
										<table class="table card-table table-vcenter text-nowrap table-primary mb-0">
											<thead class="bg-primary text-white">
												<tr>
													<th class="text-white">N°</th>
													<th class="text-white">Nom</th>
													<th class="text-white">Email</th>
													<th class="text-white">Telephone</th>
													
                                                    <th class="text-white">date</th>
                                                    <th class="text-white">Edite</th>
                                                    <th class="text-white">Delete</th>
                                        
								
												</tr>
											</thead>
											<tbody>
											@foreach($lesusers as $user)
												<tr>
													<th scope="row">#{{$user->id}}</th>
													<td>{{$user->name}}</td>
                                                    <td>{{$user->email}}</td>
                                                    <td>{{$user->telephone}}</td>
                                                    <td>{{$user->created_at->format('d/m/Y')}}</td>
													
													
												<td>
													
													<a href="{{route('client.show',['client'=>$user->id])}}"  class="btn btn-primary "><i class="fa fa-pencil"></i></a>
													
				
												</td>
												<td>
												@csrf
                                                     @method('DELETE')
													 <a href="{{route('deleteuser',['id'=>$user->id])}}" class=" btn btn-danger remove "><i class="fa fa-trash-o"></i></a>
												</td>
													
												</tr>

												@endforeach
											</tbody>
										</table>
									</div>
									<!-- table-responsive -->
									
								</div>
								<div class="card-body">
										<div class="pagination-wrapper">
											<nav aria-label="Page navigation">
												<ul class="pagination mb-0">
												{{ $lesusers->appends(Request::all())->links() }}
													
												</ul>
											</nav>
										</div>
										<!-- pagination-wrapper -->
									</div>
								<!-- -------------------------------------------------modelajouter -->
						<!-- Message Modal -->
			<div class="modal fade" id="exampleModal3" tabindex="-1" role="dialog"  aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="example-Modal3">Ajouter Client</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form action="{{route('client.store')}}" method="POST">
							@csrf
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Nom Client</label>
									<input type="text" required name="nom" value="{{ old('nom') }}" class="form-control" id="recipient-name">
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Telephone</label>
									<input id="telephone" type="text" class="form-control @error('telephone') is-invalid @enderror" name="telephone" value="{{ old('telephone') }}" required autocomplete="telephone" autofocus>
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Email</label>
									<input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Adresse</label>
									<input type="text" required name="adresse" value="{{ old('asdresse') }}" class="form-control" id="recipient-name">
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
							<h5 class="modal-title" id="example-Modal3">mise à jour user</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form action="{{route('client.update',[0])}}" method="POST">
							@method('PUT')
							@csrf
							<input type="hidden" name="iduser" id="iduser">
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Nom user</label>
									<input type="text" required name="nom" class="form-control" id="nom">
								</div>
                                <div class="form-group">
									<label for="recipient-name" class="form-control-label">Nom user</label>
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
   title: 'Sur De supprimé cette Client ?',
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
         'user supprimé',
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
	$('#iduser').val(id);
	
	var idpays=$(this).data("idpays");
	
	$('#selectpays option[value='+idpays+']').attr('selected','selected');

 });
      
	
});
</script>
                    @endsection
