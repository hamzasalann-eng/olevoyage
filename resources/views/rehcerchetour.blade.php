@extends('html.html')
@section('content')

@include('html.menu',['pays'=>App\Pays::all()])
<style>
	 .sp{
		 font-size:50px !important;
	 }
	  .item-card7-overlaytext h4{
		 padding : 7px 5px  !important;
	 }

	 .slider-pc{
	display: block !important;
}
.slider-mobile{
	display: none !important;
}

	@media (max-width: 900px) {
  #tablemobil {
   margin-left:100px;
  }
#card
{
width:100% !important;
}
#se{
	padding-left: 3% !important;
}
.slider-pc{
	display: none  !important;
}
.slider-mobile{
	display: block !important ;
}

}
#titleo{
   color:#312d65;
   font-size:1.4rem !important
}
#card
{
width:74% !important;
margin-left:13%;
margin-top:-2%
}



.item-search-tabs
{
	border: 2px solid white;
	border-radius: 10px;
	 background: rgba(49, 45, 101, 0.3);
	 padding: 10px 
}

 </style>
			<section>
			<div id="Slider" class="carousel slide" data-ride="carousel">
			
				<a class="carousel-control-prev left-0" href="#Slider" role="button" data-slide="prev">
					<i class="carousel-control-prev-icon fa fa-angle-left"></i>
					<span class="sr-only">Previous</span>
				</a>
				<a class="carousel-control-next right-0" href="#Slider" role="button" data-slide="next">
					<i class="carousel-control-next-icon fa fa-angle-right"></i>
					<span class="sr-only">Next</span>
				</a>
				<div class="carousel-inner">
					<div class="carousel-item active">
						<img class="d-block w-100 slider-pc" alt="" src="assets/images/banners/7.png" 
						data-holder-rendered="true">

						<img class="d-block w-100 slider-mobile" alt="" src="assets/images/banners/mobil7.png" 
						data-holder-rendered="true">


						<div class="header-text slide-header-text mb-0">
							<div class="container">
								<div class="text-center text-white mb-6">
								<!-- 	<h1 class="mb-3 font-weight-bold">Search Your Favorite Tour</h1>
									<p class="fs-18">Find the world's largest collection of tours & travel Packages.</p> -->
								</div>
								
							</div>
						</div>
					</div>
					
					<div class="carousel-item">
						<img class="d-block w-100 slider-pc" alt="" src="assets/images/banners/6.png" data-holder-rendered="true">

						<img class="d-block w-100 slider-mobile" alt="" src="assets/images/banners/mobil6.png" 
						data-holder-rendered="true">

						<div class="header-text slide-header-text mb-0">
							<div class="container">
								<div class="text-center text-white mb-6">
								<!-- 	<h1 class="mb-3 font-weight-bold">Book Flights For Your Destination</h1>
									<p class="fs-18">Find the world's largest collection of tours & travel Packages.</p> -->
								</div>
							
							</div>
						</div>
					</div>
					<div class="carousel-item">
						<img class="d-block w-100 slider-pc" alt="" src="assets/images/banners/5.png" data-holder-rendered="true">

						<img class="d-block w-100 slider-mobile" alt="" src="assets/images/banners/mobil5.png" 
						data-holder-rendered="true"> 
						<div class="header-text slide-header-text mb-0">
							<div class="container">
								<div class="text-center text-white mb-6">
								<!-- 	<h1 class="mb-3 font-weight-bold">Book Car For Your Road Side Trip</h1>
									<p class="fs-18">Find the world's largest collection of tours & travel Packages.</p> -->
								</div>
							
							</div>
						</div>
					</div>


						
					
				</div>
			</div>
		</section>
		<!--Section-->
<div class="categories2 absolute-banner-section2" style="margin-top: -80px !important;">
			<div class="container">
				 
				
						
									<div class="item-search-menu">
										<ul class="nav">
											<li>
												<a class="active " data-toggle="tab"    href="#tab1">Packages</a>
											</li>
											<li>
												<a class="" data-toggle="tab"  href="#tab2"> Hôtels</a>
											</li>
											<li>
												<a class="" target=blank  href="{{route('SurMesure')}}">Sur Mesure </a>
											</li>
											
										</ul>
									</div>
									<div class="tab-content" style="background-color: #27398f;
  border-radius: 6px;


  padding: 13px;">
										<div class="tab-pane active" id="tab1">
											<div class="search-background">
											<form action="{{route('rehcerchetour')}}" >
													@csrf
													<input type="hidden" value="1" name="checkfilter">
												<div class="form row no-gutters">
												
													<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg">
														<select name="pays" required class="form-control select2-show-search border-bottom-0 w-100">
															<option>Destination Location</option>
															@foreach($villes as $value)
														<option value="{{$value->id}}">{{$value->nom}}</option>
														@endforeach
														</select>
													</div>
													<div class="form-group col-xl-8 col-lg-8 col-md-12 mb-0 location">
														<div class="row no-gutters">
															<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
																<input class="form-control input-lg fc-datepicker br-0 border-right border-left" placeholder="Date debut" name="datedebut" type="text">
															</div>
															<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
																<input class="form-control input-lg fc-datepicker br-0 border-right border-left-0" placeholder="Date Fin" name="datefin" type="text">
															</div>
															<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg border-right">
																<select name="quantity" class="form-control select2-show-search border-bottom-0 w-100">
																	<option>Persons</option>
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
															
															<div class="col-xl-2 col-lg-2 col-md-12 mb-0">
																<button type="submit" class="btn btn-block btn-secondary btn-lg fs-14 br-tl-0 br-bl-0 shadow-none">Rechercher</button>
															</div>
														</div>
													</div>
												</div>
											</form>
											</div>
										</div>
										<div class="tab-pane" id="tab2">
											<div class="search-background">
											<form action="{{route('rehcerchetour')}}" >
													@csrf
													<input type="hidden" value="2" name="checkfilter">
												<div class="form row no-gutters">
												
													<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg">
														<select name="pays" class="form-control select2-show-search border-bottom-0 w-100">
															<option>Destination Location</option>
															@foreach($villes as $value)
														<option value="{{$value->id}}">{{$value->nom}}</option>
														@endforeach
														</select>
													</div>
													<div class="form-group col-xl-8 col-lg-8 col-md-12 mb-0 location">
														<div class="row no-gutters">
															<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
																<input class="form-control input-lg fc-datepicker br-0 border-right border-left" placeholder="Date debut" name="datedebut" type="text">
															</div>
															<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
																<input class="form-control input-lg fc-datepicker br-0 border-right border-left-0" placeholder="Date Fin" name="datefin" type="text">
															</div>
															<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg border-right">
																<select name="quantity" class="form-control select2-show-search border-bottom-0 w-100">
																	<option>Persons</option>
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
															
															<div class="col-xl-2 col-lg-2 col-md-12 mb-0">
																<button type="submit" class="btn btn-block btn-secondary btn-lg fs-14 br-tl-0 br-bl-0 shadow-none">Rechercher</button>
															</div>
														</div>
													</div>
												</div>
											</form>
											</div>
										</div>
										<div class="tab-pane" id="tab3">
											<div class="search-background">
											<form action="{{route('rehcerchetour')}}" >
													@csrf
													<input type="hidden" value="3" name="checkfilter">
												<div class="form row no-gutters">
												
													<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg">
														<select name="pays" class="form-control select2-show-search border-bottom-0 w-100">
															<option>Destination Location</option>
															@foreach($villes as $value)
														<option value="{{$value->id}}">{{$value->nom}}</option>
														@endforeach
														</select>
													</div>
													<div class="form-group col-xl-8 col-lg-8 col-md-12 mb-0 location">
														<div class="row no-gutters">
															<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
																<input class="form-control input-lg fc-datepicker br-0 border-right border-left" placeholder="Date debut" name="datedebut" type="text">
															</div>
															<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
																<input class="form-control input-lg fc-datepicker br-0 border-right border-left-0" placeholder="Date Fin" name="datefin" type="text">
															</div>
															<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg border-right">
																<select name="quantity" class="form-control select2-show-search border-bottom-0 w-100">
																	<option>Persons</option>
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
															
															<div class="col-xl-2 col-lg-2 col-md-12 mb-0">
																<button type="submit" class="btn btn-block btn-secondary btn-lg fs-14 br-tl-0 br-bl-0 shadow-none">Rechercher</button>
															</div>
														</div>
													</div>
												</div>
											</form>
											</div>
										</div>
										
									</div>
								
							 
				 
				</div>
			</div>
        
       <!--Section-->

    <!--/Categories-->
    <br>
    <br>
    <section class="sptb">
  <div class="container">
    <div class="section-title center-block text-center">
      <h1  class="heading-style text-secondary sp">Nos Bons Plans </h1>
      <h1> Les destinations de Olé voyages  </h1>
	 
	
      <p></p>
    </div>

 @if($sejours->count()>0)
       <div class="row">
             
				
				<?php foreach ($sejours as $key => $value): ?>
			

                         <div style="padding-bottom:10px" class="col-xl-4 col-lg-3 col-md-6">
                           <div class="item">
						<div class="card mb-0 item-card2-card">
							<a href="{{route('detail',['nom'=>$value->titre_url])}}" class="absolute-link2"></a>
							<div class="item-card2-img">
								<img style="height:250px" src="public/images/{{$value->bannerimage}}" alt="img" class="cover-image">
								<div class="item-card7-overlaytext">
									<h4 class="mb-0">{{$value->prix}} DH</h4>
								</div>
							</div>
							<div class="item-card2-icons">
                @if($value->paravion==1)
								<a href="#" class="item-card2-icons-l bg-primary"> <i class="fa fa-plane"></i></a>
                @endif
                @if($value->parcart==1)
								<a href="#" class="item-card2-icons-l bg-primary"> <i class="fa fa-bus"></i></a>
                @endif
                @if($value->parbateau==1)
								<a href="#" class="item-card2-icons-l bg-primary"> <i class="fa fa-ship"></i></a>
                @endif

							</div>
							<div class="card-body" style="height:150px">
								<div class="item-card2">
									<div class="item-card2-desc">
										<div class="item-card2-text">
											<a href="{{route('detail',['nom'=>$value->titre_url])}}" class="text-dark"><h4 class="font-weight-bold mb-3">{{$value->titre}}</h4></a>
										</div>

										<p class="mb-0">{{$value->description}} </p>
									</div>
								</div>
							</div>
							<div  class="card-footer d-flex">
								<ul class="d-flex mb-1">
									<li class=""><a href="{{route('detail',['nom'=>$value->titre_url])}}" class="icons"><i class="fe fe-map-pin fs-14 text-muted mr-1"></i> {{$value->ville->nom}} - {{$value->maxperssone}} Places</a></li>
								</ul>
								<div class="item-card2-rating mb-0 ml-auto">
									<div class="star-ratings start-ratings-main clearfix d-inline-flex">
                    <span>
                      @if($value->jour==$value->nuit)
                          {{$value->jour}}J/N
                          @else
                                            {{$value->jour}}J/{{$value->nuit}}N
                                            @endif
                                    </span>
									</div>
								</div>
							</div>
						</div>
					</div>

                         </div>
						 <?php endforeach; ?>
              
    </div>
      @else
                      <h3 style="font-family: 'Exo';text-align: center"  style="color:red">Pour le moment, les séjours de cette catégorie n'existe pas </h3>

                      @endif
  </div>

</section>
<!--/Sectionolevoyage-->
        @endsection