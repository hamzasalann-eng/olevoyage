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
				<div class="app-content">
                <div class="side-app">
						<div class="page-header">
							<h4 class="page-title">Les  Hôtel</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="side-menu__icon fa fa-building"></i> Hôtel</a></li>
								<li class="breadcrumb-item active" aria-current="page">Affichier</li>
							</ol>
						</div>
						@include('error.alert')
                        <div class="row row-cards">

							<div class="col-lg-12 col-xl-12">
							<form action="{{route('Searchhotel')}}">
								<div class="input-group mb-5">

								@csrf
									<input type="text" name="nom" class="form-control" placeholder="Nom">
									<div class="input-group-append ">
										<button type="submit" class="btn btn-white br-0">
											<i class="fa fa-search" aria-hidden="true"></i>
										</button>
									</div>

								</div>
								</form>
								<div class="row">


									@foreach($leshotels as $hotel)
									<div class="col-lg-3 col-xl-3">
										<div class="card overflow-hidden">
											<div class="power-ribbon power-ribbon-top-left text-warning"><span class="{{$hotel->statut=='public' ? 'bg-success' :'bg-danger'}}"><i class="fa fa-building"></i></span></div>
											<div class="item-card2-img">
												<a href="{{route('hotel.show',['hotel'=>$hotel->id])}}" class="absolute-link2"></a>
												<img style="height:200px" src="{{asset("olevoyage/public/images/$hotel->bannerimage")}}" alt="img" class="cover-image">
												<div class="item-card2-icons">

												</div>
											</div>
											<div class="card-body">
												<div class="item-card2">
													<div class="item-card2-desc">
														<div class="item-card2-text">
															<a href="{{route('hotel.show',['hotel'=>$hotel->id])}}" class="text-dark"><h4 class="mb-0 font-weight-semibold2">{{$hotel->nom}}</h4></a>
														</div>
														<ul class="d-flex mt-3 mb-1">
															<li class=""><a href="#" class="icons"><i class="fe fe-map-pin text-muted mr-1 d-inline-block"></i> {{$hotel->ville->nom}}</a></li>
															<li class=""><i class="fe fe-phone text-muted mr-1 d-inline-block"></i> {{$hotel->telephone}}</li>
														</ul>
														<p class="mt-4 mb-1">{{$hotel->adresse}}</p>
													</div>
												</div>
												<div class="d-flex">
												@if($hotel->classement=='1')
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>

															<a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
															@endif
															@if($hotel->classement=='2')
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>

															<a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
															@endif
															@if($hotel->classement=='3')
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>

															<a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
															@endif
															@if($hotel->classement=='4')
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>

															@endif
															@if($hotel->classement=='5')
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
															<a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>

															@endif
															({{$hotel->classement}})
												</div>

											</div>
											<div class="text-center border-top">
												<a href="{{route('hotel.show',['hotel'=>$hotel->id])}}" class="btn btn-primary btn-sm mt-4 mb-4"> <i class="fa fa-pencil"></i> Modifie</a>
												<a href="{{route('deletehotel',['id'=>$hotel->id])}}"  class="btn btn-danger btn-sm mt-4 mb-4 remove "><i class="fa fa-trash-o"></i> supprimer</a>
											</div>
										</div>
									</div>
                                    @endforeach

								</div>
							</div>
						</div>

					</div>
                    </div>
                    @include('admin.footer')
					<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.0/axios.min.js" ></script>
<script>
    $(document).ready(function(){
        $('.remove').on('click', function (event) {
    event.preventDefault();
    const url = $(this).attr('href');
      Swal.fire({
   title: 'Sur De supprimé cette hotel ?',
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
         'ville supprimé',
         'success'
      );
    window.location.href = url;
  }
})
});
});


 function rehcerch()
 {
	document.getElementById('form').submit();
 }

</script>

                    @endsection
