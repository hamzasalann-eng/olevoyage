
@extends('html.html')
@section('content')

@include('html.header',['nom'=>"List",'urlnom'=>'list','pays'=>App\Pays::all()])
<style>
     .item-card7-overlaytext h4{
		 padding : 7px 5px  !important;
	 }
</style>
<!--Add listing-->
  <section class="sptb">
    <div class="container">
      <div class="row">
          <?php foreach ($hotels as $key => $value): ?>

        												<div class="col-lg-4 col-md-12" >
        													<div class="card overflow-hidden">
        														<div class="ieh-100">
        															<div class="item-card9-img w-100">
        																<div class="item-card9-imgs">
        																	<img src="/public/images/{{$value->bannerimage}}"  alt="img" class="cover-image">
        																</div>
        																<div class="item-card9-icons">
        																	<a href="#" class="item-card9-icons1 wishlist"> <i class="fa fa fa-heart-o"></i></a>
        																</div>
        																<div class="item-card7-overlaytext">
        																	<h4 class="mb-0 py-2 fs-20">{{$value->prix}} DH /{{$value->par}}</h4>
        																</div>
        															</div>
        															<div class="card border-0 mb-0 br-0" >
        																<div class="card-body">
        																	<div class="item-card9">
        																		<div class="d-sm-flex">
        																			<div class="">
        																				<span class="badge badge-pill badge-light">Hotel</span>
        																				<a href="{{route('detailhotel',['nom'=>$value->nom])}}" class="text-dark"><h4 class="font-weight-semibold2 mt-1 mb-2 leading-normal">{{$value->nom}} </h4></a>
        																				<a href="#" class="item-card2-desc mt-1 mb-0 text-dark"><i class="fe fe-map-pin mr-1 d-inline-block"></i> {{$value->ville->nom}} </a>
        																			</div>
        																		</div>
        																	</div>
        																	
        																	<div class="star-ratings start-ratings-main clearfix d-flex mb-2">
        																		<div class="stars stars-example-fontawesome stars-example-fontawesome-sm mr-2">
                                              @if($value->classement=='1')
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>

                                                    <a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
                                                    @endif
                                                    @if($value->classement=='2')
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>

                                                    <a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
                                                    @endif
                                                    @if($value->classement=='3')
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>

                                                    <a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>
                                                    @endif
                                                    @if($value->classement=='4')
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star-o text-yellow fs-16"></i></a>

                                                    @endif
                                                    @if($value->classement=='5')
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>
                                                    <a href="#"><i class="fa fa-star text-yellow fs-16"></i></a>

                                                    @endif

                        	                              ({{$value->classement}})
        																		</div> <a class="fs-13 leading-tight mt-1" href="#">96 Reviews</a>
        																	</div>
        																	<div class="text-dark font-weight-normal mb-0 mt-4 hotel-features " >
        																		<a class="" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="Get Directions"><i class="fa fa-map-signs d-inline-block text-warning"></i></a>
        																		<a class="" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="5 Star Hotel"><i class="fa fa-h-square d-inline-block text-secondary"></i></a>
        																		<a class="" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="Free Wifi"><i class="fa fa-wifi d-inline-block text-success"></i></a>
        																		<a class="" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="Shower Bathroom"><i class="fa fa-shower d-inline-block text-info"></i></a>
        																		<a class="" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="Free Food"><i class="fa fa-cutlery d-inline-block text-blue"></i></a>
        																		<a class="" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="Get Directions"><i class="fa fa-map-signs d-inline-block text-warning"></i></a>
        																	</div>
        																</div>
        															</div>
        														</div>
        													</div>
        												</div>
                                <?php endforeach; ?>



      </div>
    </div>
  </section>
  <!--/Add Listings-->

@include('html.footer',['categories'=>App\Categorie::all()])

@endsection
