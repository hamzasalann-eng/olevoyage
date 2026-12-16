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

	@media (max-width: 900px) {
  #tablemobil {
   margin-left:100px;
  }
#card
{
width:100% !important;
}
#se{
	padding-left: 3% !important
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


 </style>
	<!--Section-->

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
							
							<div class="col-xl-11 col-lg-12 col-md-12 d-block mx-auto mb-1 animate__animated animate__flipInX">
								<div class="search-background p-0">
									<div class="form row no-gutters" >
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
												<input name="datefin" class="form-control fc-datepicker border-right border-left" placeholder="Date Fin" type="text">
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

<!--Sectiontop-->
<!--Section-->
<!-- <section class="categories absolute-banner-section">
			<div class="container">
				<div id="card" class="card mb-0 box-shadow-0 overflow-hidden">
					<div style="padding-bottom:2% !important" class="card-body section-title center-block text-center">
    <span class="heading-style text-secondary sp">Ole Voyages</span>
						<p id="titleo">Olé voyages votre Agence de Voyage au Maroc vous propose des Promotions sur vos Voyages et Séjours au Maroc et dans le Monde avec les Meilleurs Prix et Services.</p>
					</div>
				</div>
			</div>
		</section> -->
    <!--/Categories-->

<!--offres-->
@if($offres->count()>0)
<section id="sptb"  style="padding-top:6rem !important" class="sptb bg-white">
  <div class="container">
    <div class="section-title center-block text-center">
      <h1  class="heading-style text-secondary sp">Offre spéciale</h1>
      <h1>Nos Offres spéciales </h1>
      
    </div>


       <div class="row">
              <?php foreach ($offres as $key => $value): ?>

                      <div style="padding-bottom:10px" class="col-xl-4 col-lg-3 col-md-6">
                           <div class="item">
						<div class="card mb-0 item-card2-card">

							<a href="{{route('detail',['nom'=>$value->id])}}" >

							<div class="item-card2-img">
								<img style="height:200px" src="olevoyage/public/images/{{$value->bannerimage}}" alt="img" class="cover-image">
								<div class="item-card7-overlaytext">
									<h4 class="mb-0">{{$value->prix}} DH</h4>
								</div>
@if(str_contains($value->titre,'fitr'))
<div class="ribbon ribbon-top-left text-primary"><span class="" style="background-color:#f19321 ;font-size: 8px">Offre spéciale aïd al fitr</span></div>
@else
<div class="ribbon ribbon-top-left text-primary"><span class="" style="background-color:#f19321">Offre spéciale</span></div>
@endif


							</div>
							</a>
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
											<a href="{{route('detail',['nom'=>$value->id])}}" class="text-dark"><h4 class="font-weight-bold mb-3">{{$value->titre}}</h4></a>
										</div>

										<p class="mb-0">{{$value->description}} </p>
									</div>
								</div>
							</div>
							<div  class="card-footer d-flex">
								<ul class="d-flex mb-1">
									<li class=""><a href="{{route('detail',['nom'=>$value->id])}}" class="icons"><i class="fe fe-map-pin fs-14 text-muted mr-1"></i> {{$value->ville->nom}} - {{$value->maxperssone}} Places</a></li>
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
<?php endif; ?>
<!--/Offres-->



  
<section id="sptb"  style="padding-top:6rem !important"class="sptb">
  <div class="container">
    <div class="section-title center-block text-center">
      <h1  class="heading-style text-secondary sp">Nos Bons Plans </h1>
      <h1>Nos Voyages En Groupe  </h1>
      
    </div>


       <div class="row">
              <?php foreach ($voyageorganisers as $key => $value): ?>

                      <div style="padding-bottom:10px" class="col-xl-4 col-lg-3 col-md-6">
                           <div class="item">
						<div class="card mb-0 item-card2-card">
							<a href="{{route('detail',['nom'=>$value->id])}}" >
							<div class="item-card2-img">
								<img style="height:200px" src="olevoyage/public/images/{{$value->bannerimage}}" alt="img" class="cover-image">
								<div class="item-card7-overlaytext">
									<h4 class="mb-0">{{$value->prix}} DH</h4>
								</div>

							</div>
							</a>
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
											<a href="{{route('detail',['nom'=>$value->id])}}" class="text-dark"><h4 class="font-weight-bold mb-3">{{$value->titre}}</h4></a>
										</div>

										<p class="mb-0">{{$value->description}} </p>
									</div>
								</div>
							</div>
							<div  class="card-footer d-flex">
								<ul class="d-flex mb-1">
									<li class=""><a href="{{route('detail',['nom'=>$value->id])}}" class="icons"><i class="fe fe-map-pin fs-14 text-muted mr-1"></i> {{$value->ville->nom}} - {{$value->maxperssone}} Places</a></li>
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



<!--Section hotels-->

<!--/Section-->

<section class="sptb bg-white">
  <div class="container">
    <div class="section-title center-block text-center">
      <h1  class="heading-style text-secondary sp">Nos Packs </h1>
      <h1>Dans le Monde </h1>
      <p></p>
    </div>
<div class="row">
							    
							<?php foreach ($packsetranger as $key => $value): ?>
							
      <div style="padding-bottom:10px" class="col-xl-4 col-lg-3 col-md-6">
                           <div class="item">
						<div class="card mb-0 item-card2-card">
							<a href="{{route('detail',['nom'=>$value->id])}}" >
							<div class="item-card2-img">
								<img style="height:200px" src="olevoyage/public/images/{{$value->bannerimage}}" alt="img" class="cover-image">
								<div class="item-card7-overlaytext">
									<small class="text-white"> {{$value->ville->nom}}  </small>
								</div>
							</div>
							</a>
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
											<a href="{{route('detail',['nom'=>$value->id])}}" class="text-dark"><h4 class="font-weight-bold mb-3">{{$value->titre}}</h4></a>
										</div>

										<p class="mb-0">{{$value->description}} </p>
									</div>
								</div>
							</div>
							<div  class="card-footer d-flex">
								<ul class="d-flex mb-1">
									<li class=""><a href="{{route('detail',['nom'=>$value->id])}}" class="icons"><i class="fe fe-map-pin fs-14 text-muted mr-1"></i>  <span>
                      @if($value->jour==$value->nuit)
                          {{$value->jour}}J/N
                          @else
                                            {{$value->jour}}J/{{$value->nuit}}N
                                            @endif
                                    </span></a></li>
								</ul>
								<div class="item-card2-rating mb-0 ml-auto">

									<div class="star-ratings start-ratings-main clearfix d-inline-flex">
<b>
à partir  </b>
                    <span style="color: #f19321 !important;
    font-size: 29px;
">
                     {{$value->prix}} DH
                                    </span>
									</div>
								</div>
							</div>
						</div>
					</div>

                         </div>
								@endforeach
						
					</div>
				</div>
			</div>
		</section>

<section class="sptb">
  <div class="container">
    <div class="section-title center-block text-center">
      <h1  class="heading-style text-secondary sp">Nos Packs </h1>
      <h1>Maroc </h1>
      <p></p>
    </div>
<div class="row">
							    
							<?php foreach ($packs as $key => $value): ?>
							

								<div class="col-xl-4 col-lg-4 col-md-6">
		 <div style="height:250px;" class="card cover-image  place-tour-card place-tour-card2 overflow-hidden" style="background: url(&quot;../../assets/images/thumbnails/thumb1.jpg&quot;) center center;">
                     <img style="height:250px;" src="{{asset("olevoyage/public/images/$value->bannerimage")}}"alt="img">
		  <a class="absolute-link2" href="{{route('detail',['nom'=>$value->id])}}" ></a> 
		
		    </div>
			<div class="item-card2 p-5 mt-3 bg-white br-5">

			  <div class="item-card2-desc"> 

			  <div class="item-card2-text" style="height:50px"> 

			  <a href="{{route('detail',['nom'=>$value->id])}}"  class="text-dark">
			  <h4 class="font-weight-bold mb-2">{{$value->titre}}</h4></a>
<br>
			   </div>
			    <p class="fs-14 mb-1"><b>{{$value->jour}} Jour</b>, <b>{{$value->nuit}}  Nuit</b> </p>
				</div> 
				<div class="d-flex border-top pt-3 mt-3" > 
				<ul class="d-flex mb-1"> 
				<li class=""><a href="#" class="icons">
				<i class="fe fe-map-pin fs-14 text-muted mr-1"></i> {{$value->ville->nom}}</a></li>
                                          
				 </ul> <div class="item-card2-rating mb-0 ml-auto"> 
				 <div class="star-ratings start-ratings-main clearfix d-inline-flex"> 
				 <div class="stars stars-example-fontawesome stars-example-fontawesome-sm mr-2"> 
				  <b> à partir</b>
				  </div> <b class="text-secondary fs-30 leading-tight">{{$value->prix}} DH</b>
                                           
				  </div> 
				  </div>
				   </div> 
				   </div>
				   <br>
			 </div>
								@endforeach
<div class="col-12 text-right">
						<a style="background-color:#f19321 !important;" class="btn btn-white mt-5 pl-6 pr-6" href="/voyagesalacarte/Maroc">Voir plus</a>
					</div>
						
					</div>
				</div>
			</div>
		</section>



<section style="display:none" class="sptb bg-white">
			<div class="container">
				<div class="section-title center-block text-center">
					<h1  class="heading-style text-secondary sp">Top voyage</h1>
					<h2>À la Cart</h2>
					
				</div>
				<div id="myCarousel2" class="owl-carousel owl-carousel-icons">
					<!-- Wrapper for carousel items -->




			<?php foreach ($voyagealacarts as $key => $value): ?>


					<div class="item">
						<div class="card mb-0 overflow-hidden">
							<a href="{{route('detail',['nom'=>$value->id])}}" class="absolute-link2"></a>
							<div class="item-card7-imgs">
								<img src="olevoyage/public/images/{{$value->bannerimage}}" alt="img" class="cover-image">
								<div class="item-card7-overlaytext">
									<span class="text-white bg-success">{{$value->ville->nom}}</span>
									<small class="text-white"><i class="fe fe-map-pin"></i> {{$value->ville->nom}} <i class="ml-3 fe fe-eye"></i> {{$value->maxperssone}}+ Tour Places </small>
								</div>
							</div>
							<div class="card-body">
								<div class="item-card7-desc">
									<div class="item-card7-text d-flex">
										<a href="tours.html" class="text-dark">
											<h4 class="font-weight-semibold2 mb-0">{{$value->titre}}</h4>
                      
											<small class="text-muted">{{$value->description}}</small>
										</a>
										<div class="d-flex ml-auto">
                                            <div class="star-ratings start-ratings-main clearfix d-inline-flex">
												<div class="stars stars-example-fontawesome stars-example-fontawesome-sm mr-2">
													<select class="example-fontawesome" name="rating" autocomplete="off">
														<option value="1">1</option>
														<option value="2">2</option>
														<option value="3">3</option>
														<option value="4" selected>4</option>
														<option value="5">5</option>
													</select>
												</div>
											</div>
										</div>
									</div>
								</div>
								<p class="fs-14 mb-0 mt-3"></p>
							</div>
							<div class="card-footer">
								<div class="footerimg d-flex mt-0 mb-0">
									<div class="d-flex footerimg-l mb-0">
						
										<h5 class="time-title text-muted p-0 leading-normal mt-2 mb-0"><b>{{$value->jour}} Jour</b>, <b>{{$value->nuit}} Nuit</b> Prix ​​à partir de <b style="color:#27398f">{{$value->prix}} DH</b></h5>
									</div>
									<div class="mt-2 footerimg-r ml-auto">
										<a href="#" class="text-muted op-5"><i class="fa fa-heart"></i></a>
									</div>
								</div>
							</div>
						</div>
					</div>


            <?php endforeach; ?>
				</div>
			</div>
		</section>
		
		<!-- <section class="card-body section-title center-block text-center">
  <div class="container ">
    <div class="section-title center-block text-center">
      <h1  class="heading-style text-secondary sp" > Qui Sommes Nous ? </h1>
      
    </div>
	
					<h1 class="text-center"> Ole Voyages </h1>

	<span style="font-size:16pt;">
	Olé voyages votre Agence de Voyage au Maroc vous propose des Promotions sur vos Voyages et Séjours au Maroc et dans le Monde avec les Meilleurs Prix et Services.
	</span>						
					
				
</div>
		</section> -->

		
<!--Section-->
<section class="about-1 cover-image sptb patter-image bg-background-pattern">
  <div class="container content-text">
    
    <div class="row" style=" margin-left: 1px;" id="tablemobil" >
                                                  <div class="col-xl-3 col-lg-4 col-md-6">
                  <div class="item has-matchHeight">
                      <div class="author">
                          <img class="w-8 h-8 mb-4 text-center mx-auto" src="assets/images/brand/percentage1.png" alt="Meilleur Prix Garanti">
                          <div class="author-meta">
                              <h4>Meilleur Prix Garanti</h4>
                                                                      <div class="star">
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                              </div>
                                                              </div>
                      </div>
                  </div>
              </div>
                                                  <div  class="col-xl-3 col-lg-4 col-md-6">
                  <div class="item has-matchHeight">
                      <div class="author">
                          <img class="w-8 h-8 mb-4 text-center mx-auto" src="assets/images/brand/woman-with-headset.png"  alt="Service client à votre écoute">
                          <div class="author-meta">
                              <h4>Service client à votre écoute</h4>
                                                                      <div class="star">
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                              </div>
                                                              </div>
                      </div>
                  </div>
              </div>
                                                  <div  style="padding-left: 3%;"  class="col-xl-3 col-lg-4 col-md-6">
                  <div class="item has-matchHeight">
                      <div class="author">
                          <img class="w-8 h-8 mb-4 text-center mx-auto" src="assets/images/brand/football-medal-with-number-1.png"  alt="Pionnier du voyage organisé">
                          <div class="author-meta">
                              <h4>Pionnier du voyage organisé</h4>
                                                                      <div class="star">
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                              </div>
                                                              </div>
                      </div>
                  </div>
              </div>
			  <div id="se" style="padding-left: 7%;" class="col-xl-3 col-lg-4 col-md-6">
			  <div class="item has-matchHeight">
                      <div class="author">
                          <img class="w-8 h-8 mb-4 text-center mx-auto" src="assets/images/brand/svvv1.png"  alt="Pionnier du voyage organisé">
                          <div class="author-meta">
                              <h4>Paiement sécurisé</h4>
                                                                      <div class="star">
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                                      <i class="fa fa-star"></i>
                                                                              </div>
                                                              </div>
                      </div>
                  </div>

			  </div>

                      </div>
  </div>
</section>

@include('html.footer',['categories'=>App\Categorie::all()])
	<!--  Modal Popup -->
	<div class="modal fade" id="gallery" tabindex="-1" role="dialog">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="product-slider modal-body p-2">
						<div id="carousel" class="carousel slide" data-ride="carousel">
							<a class="gallery-close-button" href="#" data-dismiss="modal" aria-label="Close"><i class="fe fe-x"></i></a>
							<div class="carousel-inner">
								<div class="carousel-item active"><img src="../../assets/images/places/1.jpg" alt="img"> </div>
								<div class="carousel-item"><img src="../../assets/images/places/2.jpg" alt="img"> </div>
								<div class="carousel-item"><img src="../../assets/images/places/3.jpg" alt="img"> </div>
								<div class="carousel-item"><img src="../../assets/images/places/4.jpg" alt="img"> </div>
								<div class="carousel-item"><img src="../../assets/images/places/5.jpg" alt="img"> </div>
								<div class="carousel-item"><img src="../../assets/images/places/1.jpg" alt="img"> </div>
								<div class="carousel-item"><img src="../../assets/images/places/2.jpg" alt="img"> </div>
								<div class="carousel-item"><img src="../../assets/images/places/3.jpg" alt="img"> </div>
								<div class="carousel-item"><img src="../../assets/images/places/4.jpg" alt="img"> </div>
								<div class="carousel-item"><img src="../../assets/images/places/5.jpg" alt="img"> </div>
							</div>
							<a class="carousel-control-prev" href="#carousel" role="button" data-slide="prev">
								<i class="fa fa-angle-left" aria-hidden="true"></i>
							</a>
							<a class="carousel-control-next" href="#carousel" role="button" data-slide="next">
								<i class="fa fa-angle-right" aria-hidden="true"></i>
							</a>
						</div>
						<div class="clearfix">
							<div id="thumbcarousel" class="carousel slide product-slide-thumb" data-interval="false">
								<div class="carousel-inner">
									<div class="carousel-item active">
										<div data-target="#carousel" data-slide-to="0" class="thumb"><img src="../../assets/images/places/1.jpg" alt="img"></div>
										<div data-target="#carousel" data-slide-to="1" class="thumb"><img src="../../assets/images/places/2.jpg" alt="img"></div>
										<div data-target="#carousel" data-slide-to="2" class="thumb"><img src="../../assets/images/places/3.jpg" alt="img"></div>
										<div data-target="#carousel" data-slide-to="3" class="thumb"><img src="../../assets/images/places/4.jpg" alt="img"></div>
										<div data-target="#carousel" data-slide-to="4" class="thumb"><img src="../../assets/images/places/5.jpg" alt="img"></div>

									</div>
									<div class="carousel-item ">
										<div data-target="#carousel" data-slide-to="0" class="thumb"><img src="../../assets/images/places/1.jpg" alt="img"></div>
										<div data-target="#carousel" data-slide-to="1" class="thumb"><img src="../../assets/images/places/2.jpg" alt="img"></div>
										<div data-target="#carousel" data-slide-to="2" class="thumb"><img src="../../assets/images/places/3.jpg" alt="img"></div>
										<div data-target="#carousel" data-slide-to="3" class="thumb"><img src="../../assets/images/places/4.jpg" alt="img"></div>
										<div data-target="#carousel" data-slide-to="4" class="thumb"><img src="../../assets/images/places/5.jpg" alt="img"></div>
									</div>
								</div>
								<a class="carousel-control-prev" href="#thumbcarousel" role="button" data-slide="prev">
									<i class="fa fa-angle-left" aria-hidden="true"></i>
								</a>
								<a class="carousel-control-next" href="#thumbcarousel" role="button" data-slide="next">
									<i class="fa fa-angle-right" aria-hidden="true"></i>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
              <script>
              window.onscroll = function (e) {  
                  if(e>500)
                  {
                            const element = document.querySelector('.packs);
          element.classList.add('animate__animated', 'animate__bounceOutLeft');
                  }

} 
        
              </script>
		<!-- Back to top -->
		<a href="#top" id="back-to-top" ><i class="fe fe-arrow-up"></i></a>

		<!-- JQuery js-->
		<script src="../../assets/js/jquery-3.5.1.min.js"></script>

		<!-- Internal :::   Moment js-->
		<script src="../../assets/plugins/moment/moment.js"></script>

		<!-- Internal :::   Daterange js-->
		<script src="../../assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>
		<script src="../../assets/js/daterange.js"></script>
		

	
@endsection
	