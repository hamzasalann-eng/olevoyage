@extends('html.html')
@section('content')

@include('html.menu',['pays'=>App\Pays::all()])
<style>
	 .sp{
		 font-size:50px !important;
	 }
	 
 </style>
<section>
			<div class="banner-1 cover-image sptb-21 sptb-tab " data-image-src="assets/images/banners/120.jpg">
				<div class="header-text content-text mb-0">
					<div class="container">
						<div class="text-center text-white mb-7 mt-9"  style="margin-top: 56px !important;">
							<h1 style="color:#27398f"  class="mb-1 animate__animated animate__backInDown heading-style">Planifiez votre voyage avec le meilleur conseiller Touristique</h1>
							<p  style="color:#f19321" class="mb-1 animate__animated animate__backInLeft"><b>Votre Voyages Notre Passion !</b></p>
						</div>
		<form action="{{route('rehcerchetour')}}" >
							@csrf
						<div class="row">
							
							<div class="col-xl-11 col-lg-12 col-md-12 d-block mx-auto">
								<div class="search-background p-0">
									<div class="form row no-gutters">
										<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
											<select name="pays" required  class="form-control select2-show-search border-bottom-0 w-100" data-placeholder="Destination">
                                                                            
												<optgroup label="Pays">
                                                                                                    <option select value="">Destination</option>
												@foreach($villes as $value)
												<option value="{{$value->id}}">{{$value->nom}}</option>
												@endforeach
												</optgroup>
											</select>
										
                   </div>
										<div class="form-group col-xl-9 col-lg-9 col-md-12 mb-0 location">
												<div class="row no-gutters">
												<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
												<input name="datedebut" class="form-control fc-datepicker border-right border-left" placeholder="Date debut" type="text">
												</div>




												<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
												<input name="datefin"  class="form-control fc-datepicker border-right border-left" placeholder="Date Fin" type="text">
												</div>
												<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0 select2-lg border-right bg-light-30">
													<div class="input-group d-flex align-items-center">
														<span class="label mr-2 text-default mt-2 fs-14">Personne</span>
														<span class="input-group-btn minus"><i class="fe fe-minus"></i></span>
														<input type="text" name="quantity" class="form-control input-lg text-center qty px-0" value="1">
														<span class="input-group-btn add mr-2"><i class="fe fe-plus"></i></span>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-12 mb-0">
													<button type="submit" class="btn btn-block btn-secondary btn-lg fs-14 br-tl-0 br-bl-0 shadow-none">Rechercher</button>
												</div>
											</div>
										</div>
									</div>
								</div>
							
							</form>
							</div>
						</div>
					</div>
				</div><!-- /header-text -->
			</div>
        </section>
        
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


       <div class="row">
             
				
				<?php foreach ($ville->sejours as $key => $value): ?>
			

                         <div style="padding-bottom:10px" class="col-xl-4 col-lg-3 col-md-6">
                           <div class="item">
						<div class="card mb-0 item-card2-card">
							<a href="{{route('detail',['nom'=>$value->titre_url])}}" class="absolute-link2"></a>
							<div class="item-card2-img">
								<img style="height:250px" src="olevoyage/public/images/{{$value->bannerimage}}" alt="img" class="cover-image">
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
  </div>

</section>
<!--/Sectionolevoyage-->
        @endsection