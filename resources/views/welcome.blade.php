@extends('html.html')
@section('content')

@include('html.menu',['pays'=>App\Pays::all()])

<style>
	.sp {
		font-size: 50px !important;
	}

	.item-card7-overlaytext h4 {
		padding: 7px 5px !important;
	}

	.slider-pc {
		display: block !important;
	}

	.slider-mobile {
		display: none !important;
		 
	}

	@media (max-width: 900px) {
		#tablemobil {
			margin-left: 100px;
		}

		#card {
			width: 100% !important;
		}

		#se {
			padding-left: 3% !important;
		}

		.slider-pc {
			display: none !important;
		}

		.slider-mobile {
			display: block !important;
		}

	}

	#titleo {
		color: #312d65;
		font-size: 1.4rem !important
	}

	#card {
		width: 74% !important;
		margin-left: 13%;
		margin-top: -2%
	}



	.item-search-tabs {
		border: 2px solid white;
		border-radius: 10px;
		background: rgba(49, 45, 101, 0.3);
		padding: 10px
	}
	   /* Popup Styles */
	   .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            backdrop-filter: blur(5px);
        }

        .popup-content {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            animation: popupAppear 0.5s ease-out;
        }

        @keyframes popupAppear {
            from {
                opacity: 0;
                transform: scale(0.7) translateY(-50px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .popup-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 2rem;
            color: #666;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .popup-close:hover {
            background: #f8f9fa;
            color: #333;
            transform: rotate(90deg);
        }

        .popup-title {
            color: #27398f;
            font-size: 1.8rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }

        .popup-text {
            color: #636e72;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .popup-highlight {
            color: #27398f;
            font-weight: 600;
        }

        .popup-services {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
            border-left: 4px solid #27398f;
        }

        .popup-cta {
            background: linear-gradient(135deg, #ff5941 0%, #ff5941 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            font-weight: 600;
            margin-top: 20px;
        }

        .slider-mobile {
            display: none;
        }

        .message-container {
            margin: 50px auto;
            max-width: 800px;
            padding: 20px;
        }

        .message-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .company-title {
            color: #2d3436;
            font-size: 2rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        .message-text {
            color: #636e72;
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .highlight {
            color: #27398f;
            font-weight: 600;
        }

        .services-list {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            border-left: 4px solid #27398f;
        }

        .cta-message {
            background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            font-size: 1.2rem;
            font-weight: 600;
            margin-top: 30px;
            box-shadow: 0 10px 20px rgba(0, 184, 148, 0.3);
        }

        .language-divider {
            border-top: 2px solid #ddd;
            margin: 40px 0;
            position: relative;
        }

        .language-divider::after {
            content: "🌍";
            background: white;
            padding: 0 15px;
            position: absolute;
            left: 50%;
            top: -15px;
            transform: translateX(-50%);
            font-size: 1.5rem;
        }

        @media (max-width: 768px) {
            .slider-pc {
                display: none;
            }
            
            .slider-mobile {
                display: block;
            }

            .message-card {
                margin: 20px;
                padding: 30px 20px;
            }

            .company-title {
                font-size: 1.5rem;
            }

            .message-text {
                font-size: 1rem;
            }
        }
</style>


 
<!--Section-->

<!--Section-->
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
				<img class="d-block w-100 slider-pc" alt="" loading="lazy" src="assets/images/banners/7.png"
					data-holder-rendered="true">

				<img class="d-block w-100 slider-mobile" alt="" loading="lazy" src="assets/images/banners/mobil7.png"
					data-holder-rendered="true">
 
			</div>
			 


		</div>
	</div>
</section>
<!--Section-->
<div class="categories2 absolute-banner-section2 animate__animated animate__backInDown"
	style="margin-top: -80px !important;">
	<div class="container">



		<div class="item-search-menu">
			<ul class="nav">
				<li>
					<a class="active " data-toggle="tab" href="#tab1">Packages</a>
				</li>
				<li>
					<a class="" data-toggle="tab" href="#tab2"> Hôtels</a>
				</li>
				<li>
					<a class="" target=blank href="{{route('SurMesure')}}">Sur Mesure </a>
				</li>

			</ul>
		</div>
		<div class="tab-content" style="background-color: #27398f;
  border-radius: 6px;


  padding: 13px;">
			<div class="tab-pane active" id="tab1">
				<div class="search-background">
					<form action="{{route('rehcerchetour')}}">
						@csrf
						<input type="hidden" value="1" name="checkfilter">
						<div class="form row no-gutters">

							<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg">

								<select class="form-control select2-show-search border-bottom-0 w-100">
									<option>Votre Destination</option>
									@foreach($villes as $value)
									<option value="{{$value->id}}">{{$value->nom}}</option>
									@endforeach
								</select>

							</div>
							<div class="form-group col-xl-8 col-lg-8 col-md-12 mb-0 location">
								<div class="row no-gutters">
									<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
										<input class="form-control input-lg fc-datepicker br-0 border-right border-left"
											placeholder="Votre départ" name="datedebut" type="text">
									</div>
									<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
										<input
											class="form-control input-lg fc-datepicker br-0 border-right border-left-0"
											placeholder="Votre arrivée" name="datefin" type="text">
									</div>
									<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg border-right">
										<select name="quantity"
											class="form-control select2-show-search border-bottom-0 w-100">
											<option>Chambres et occupation </option>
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
										<button type="submit"
											class="btn btn-block btn-secondary btn-lg fs-14 br-tl-0 br-bl-0 shadow-none">Rechercher</button>
									</div>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
			<div class="tab-pane" id="tab2">
				<div class="search-background">
					<form action="{{route('rehcerchetour')}}">
						@csrf
						<input type="hidden" value="2" name="checkfilter">
						<div class="form row no-gutters">

							<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg">
								<select name="pays" class="form-control select2-show-search border-bottom-0 w-100">
									<option>Votre Destination</option>
									@foreach($villes as $value)
									<option value="{{$value->id}}">{{$value->nom}}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group col-xl-8 col-lg-8 col-md-12 mb-0 location">
								<div class="row no-gutters">
									<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
										<input class="form-control input-lg fc-datepicker br-0 border-right border-left"
											placeholder="Votre départ " name="datedebut" type="text">
									</div>
									<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
										<input
											class="form-control input-lg fc-datepicker br-0 border-right border-left-0"
											placeholder="Votre arrivée" name="datefin" type="text">
									</div>
									<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg border-right">
										<select name="quantity"
											class="form-control select2-show-search border-bottom-0 w-100">
											<option>Chambres et occupation </option>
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
										<button type="submit"
											class="btn btn-block btn-secondary btn-lg fs-14 br-tl-0 br-bl-0 shadow-none">Rechercher</button>
									</div>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
			<div class="tab-pane" id="tab3">
				<div class="search-background">
					<form action="{{route('rehcerchetour')}}">
						@csrf
						<input type="hidden" value="3" name="checkfilter">
						<div class="form row no-gutters">

							<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg">
								<select name="pays" class="form-control select2-show-search border-bottom-0 w-100">
									<option>Votre Destination </option>
									@foreach($villes as $value)
									<option value="{{$value->id}}">{{$value->nom}}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group col-xl-8 col-lg-8 col-md-12 mb-0 location">
								<div class="row no-gutters">
									<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
										<input class="form-control input-lg fc-datepicker br-0 border-right border-left"
											placeholder="Votre départ " name="datedebut" type="text">
									</div>
									<div class="form-group col-xl-3 col-lg-3 col-md-12 mb-0">
										<input
											class="form-control input-lg fc-datepicker br-0 border-right border-left-0"
											placeholder="Votre arrivée" name="datefin" type="text">
									</div>
									<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg border-right">
										<select name="quantity"
											class="form-control select2-show-search border-bottom-0 w-100">
											<option>Chambres et occupation </option>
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
										<button type="submit"
											class="btn btn-block btn-secondary btn-lg fs-14 br-tl-0 br-bl-0 shadow-none">Rechercher</button>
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






<!-- <div class="categories2 absolute-banner-section2">
			<div class="container">
				<div class="card mb-0 zindex-10" style="background: rgba(28, 23, 104, 0.3);">
					<div class="" style="background: rgba(49, 45, 101, 0.3);padding: 7px;">

									<div class="item-search-menu">
										<ul class="nav">
											<li>
												<a class="active" data-toggle="tab"    href="#tab1">Tours</a>
											</li>
											<li>
												<a class="" data-toggle="tab"  href="#tab2"> Hotels</a>
											</li>
											<li>
												<a class="" data-toggle="tab"  href="#tab3">Croisière </a>
											</li>
											
										</ul>
									</div>
									<div class="tab-content">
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
			</div>
		</div> -->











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





<!-- osmh-->

 
<!--offres-->
@if($offres->count()>0)
<section id="sptb" style="padding-top:6rem !important" class="sptb bg-white">
	<div class="container">
		<div class="section-title center-block text-center">
			<h1 class="heading-style text-secondary sp">Offre spéciale</h1>
			<h1>Nos Offres spéciales </h1>

		</div>


		<div class="row">
			<?php foreach ($offres as $key => $value): ?>

			<div style="padding-bottom:10px" class="col-xl-4 col-lg-3 col-md-6">
				<div class="item">
					<div class="card mb-0 item-card2-card">

						<a href="{{route('detail',['nom'=>$value->id])}}">

							<div class="item-card2-img">
								<img style="height:200px" loading="lazy"
									src="public/images/{{$value->bannerimage}}" alt="img" class="cover-image">
								<div class="item-card7-overlaytext">
									<h4 class="mb-0">{{$value->prix}} DH</h4>
								</div>
								@if(str_contains($value->titre,'fitr'))
								<div class="ribbon ribbon-top-left text-primary"><span class=""
										style="background-color:#f19321 ;font-size: 8px">Offre spéciale aïd al
										fitr</span></div>
								@else
								<div class="ribbon ribbon-top-left text-primary"><span class=""
										style="background-color:#f19321">Offre spéciale</span></div>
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
										<a href="{{route('detail',['nom'=>$value->id])}}" class="text-dark">
											<h4 class="font-weight-bold mb-3">{{$value->titre}}</h4>
										</a>
									</div>

									<p class="mb-0">{{$value->description}} </p>
								</div>
							</div>
						</div>
						<div class="card-footer d-flex">
							<ul class="d-flex mb-1">
								<li class=""><a href="{{route('detail',['nom'=>$value->id])}}" class="icons"><i
											class="fe fe-map-pin fs-14 text-muted mr-1"></i> {{$value->ville->nom}} -
										{{$value->maxperssone}} Places</a></li>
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




<section id="sptb" style="padding-top:6rem !important" class="sptb">
	<div class="container">
		<div class="section-title center-block text-center">
			<h1 class="heading-style text-secondary sp animate__animated animate__swing">Nos Bons Plans </h1>


		</div>


		<div class="row">
			<?php foreach ($voyageorganisers as $key => $value): ?>

			<div style="padding-bottom:10px" class="col-xl-4 col-lg-4 col-md-12  ">
				<div class="item" data-aos="flip-right">
					<div class="card mb-0 item-card2-card">
						<a href="{{route('detail',['nom'=>$value->id])}}">
							<div class="item-card2-img">
 
								<!-- Conditional Bands -->
								@if($value->en_groupe == 1)
								<div class="position-absolute"
									style="top: 15px; left: -44px; background-color: #f19321; color: white; padding: 5px 40px; transform: rotate(-45deg); font-size: 12px; font-weight: bold; z-index: 10; box-shadow: 0 2px 5px rgba(0,0,0,0.2); text-align: center;border: 2px solid white !important">
									EN GROUPE
								</div>
								@endif

								@if($value->a_la_carte == 1)
								<div class="position-absolute"
									style="top: 15px; left: -44px; background-color: #342f7a; color: white; padding: 5px 40px; transform: rotate(-45deg); font-size: 12px; font-weight: bold; z-index: 10; box-shadow: 0 2px 5px rgba(0,0,0,0.2); margin-top: {{ $value->en_groupe == 1 ? '35px' : '0px' }}; text-align: center;border: 2px solid white !important">
									À LA CARTE
								</div>
								@endif

								<img style="height:200px" loading="lazy"
									src="public/images/{{$value->bannerimage}}" alt="img" class="cover-image">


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
										<a href="{{route('detail',['nom'=>$value->id])}}" class="text-dark">
											<h4 class="font-weight-bold mb-3" style="font-size: 15px;">{{$value->titre}}
											</h4>
										</a>
									</div>

									<p class="mb-0">{{$value->description}} </p>
								</div>
							</div>
						</div>
						<div class="card-footer d-flex">
							<ul class="d-flex mb-1">
								<li class=""><a href="{{route('detail',['nom'=>$value->id])}}" class="icons"><i
											class="fe fe-map-pin fs-14 text-muted mr-1"></i> {{$value->ville->nom}} -
										{{$value->maxperssone}} Places</a></li>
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









<!--osm start-->
@if($aidelfitre->count()>0)
<style>
	.owl-carousel .owl-nav.disabled,
	.owl-carousel .owl-dots.disabled {
		display: block !important;
	}
</style>

<section class="sptb bg-white">
	<div class="container">
		<div class="section-title center-block text-center">
			<h1 class="heading-style text-secondary sp">Omra et Hajj </h1>
			<p></p>
		</div>




		<div id="myCarousel2" class="owl-carousel owl-carousel-icons">
			<!-- Wrapper for carousel items -->

			<?php foreach ($aidelfitre as $key => $value): ?>
			<div class="item" data-aos="zoom-in-down">
				<div class="card mb-0 overflow-hidden">
					<a href="{{route('detail',['nom'=>$value->id])}}" class="absolute-link2"></a>

					<div class="item-card7-imgs">

						<div id="image-slider1" class="carousel" data-ride="carousel">
							<div class="carousel-inner">
								<div class="carousel-item active">
									<img loading="lazy" style="height:200px" loading="lazy"
										src="public/images/{{$value->bannerimage}}" alt="img"
										class="cover-image">
								</div>

							</div>

						</div>
						<div class="item-card7-overlaytext">
						 
							<small class="text-white"><i class="fe fe-map-pin"></i> {{$value->ville->nom}} </small>

						</div>
					</div>
					<div class="card-body" style=" height:150px">
						<div class="item-card7-desc">
							<div class="item-card7-text d-flex">
								<a href="{{route('detail',['nom'=>$value->id])}}" class="text-dark">
									<h4 class="font-weight-semibold2 mb-0">{{$value->titre}}</h4>

								</a>
								<div class="d-flex ml-auto">
									<div class="star-ratings start-ratings-main clearfix d-inline-flex">
										<div class="stars stars-example-fontawesome stars-example-fontawesome-sm mr-2">
											<select class="example-fontawesome" name="rating" autocomplete="off">
												<option value="1">1</option>
												<option value="2">2</option>
												<option value="3">3</option>
												<option value="4">4</option>
												<option value="5" selected>5</option>
											</select>
										</div>
									</div>
								</div>
							</div>
						</div>
						<p class="fs-14 mb-0 mt-3"><b>{{$value->jour}} Jours</b>, <b>/{{$value->nuit}} Nuits</b></p>
					</div>
					<div class="card-footer">

						<div class="footerimg d-flex mt-0 mb-0">
							<div class="d-flex footerimg-l mb-0">
								<a href="{{route('detail',['nom'=>$value->id])}}" class="btn btn-primary">Réserver </a>
							</div>

							<div class="mt-2 footerimg-r ml-auto">
								à partir </b>
								<span style="color: #f19321 !important;
    font-size: 29px;
">
									<b>{{$value->prix}} DH</b>
								</span>
							</div>
						</div>
					</div>
				</div>
			</div>

			@endforeach

		</div>
	</div>
	</div>
	</div>
</section>





<!--osm end-->
<?php endif; ?>












































<!--/Section-->
















<section class="sptb bg-white">
	<div class="container">
		<div class="section-title center-block text-center">
			<h1 class="heading-style text-secondary sp">Votre Paradis Tropical </h1>
			<h1 data-aos="fade-in">Sur-Mesure</h1>
			<p></p>
		</div>
		<!-- <div class="row">
							    
							<?php foreach ($packsetranger as $key => $value): ?>
							
      <div style="padding-bottom:10px" class="col-xl-4 col-lg-3 col-md-6">
                           <div class="item" data-aos="zoom-in-down">
						<div class="card mb-0 item-card2-card">
							<a href="{{route('detail',['nom'=>$value->id])}}" >
                                                               
							<div class="item-card2-img">
								<img style="height:200px" loading="lazy" src="public/images/{{$value->bannerimage}}" alt="img" class="cover-image">

								<div class="item-card7-overlaytext">
									<small class="text-white"> {{$value->ville->nom}} </small>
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
						
					</div> -->



		<div id="myCarousel2" class="owl-carousel owl-carousel-icons">
			<!-- Wrapper for carousel items -->

			<?php foreach ($packsetranger as $key => $value): ?>
			<div class="item" data-aos="zoom-in-down">
				<div class="card mb-0 overflow-hidden">
					<a href="{{route('detail',['nom'=>$value->id])}}" class="absolute-link2"></a>

					<div class="item-card7-imgs">

						<div id="image-slider1" class="carousel" data-ride="carousel">
							<div class="carousel-inner">
								<div class="carousel-item active">
									<img style="height:200px" loading="lazy"
										src="public/images/{{$value->bannerimage}}" alt="img"
										class="cover-image">
								</div>

							</div>

						</div>
						<div class="item-card7-overlaytext">
							<span class="text-white bg-warning">Date au choix </span>
							<small class="text-white"><i class="fe fe-map-pin"></i> {{$value->ville->nom}} </small>

						</div>
					</div>
					<div class="card-body" style=" height:150px">
						<div class="item-card7-desc">
							<div class="item-card7-text d-flex">
								<a href="{{route('detail',['nom'=>$value->id])}}" class="text-dark">
									<h4 class="font-weight-semibold2 mb-0">{{$value->titre}}</h4>

								</a>
								<div class="d-flex ml-auto">
									<div class="star-ratings start-ratings-main clearfix d-inline-flex">
										<div class="stars stars-example-fontawesome stars-example-fontawesome-sm mr-2">
											<select class="example-fontawesome" name="rating" autocomplete="off">
												<option value="1">1</option>
												<option value="2">2</option>
												<option value="3">3</option>
												<option value="4">4</option>
												<option value="5" selected>5</option>
											</select>
										</div>
									</div>
								</div>
							</div>
						</div>
						<p class="fs-14 mb-0 mt-3"><b>{{$value->jour}} Jours</b>, <b>/{{$value->nuit}} Nuits</b></p>
					</div>
					<div class="card-footer">

						<div class="footerimg d-flex mt-0 mb-0">
							<div class="d-flex footerimg-l mb-0">
								<a href="{{route('detail',['nom'=>$value->id])}}" class="btn btn-primary">Réserver </a>
							</div>

							<div class="mt-2 footerimg-r ml-auto">
								à partir </b>
								<span style="color: #f19321 !important;
    font-size: 29px;
">
									<b>{{$value->prix}} DH</b>
								</span>
							</div>
						</div>
					</div>
				</div>
			</div>

			@endforeach

		</div>
	</div>
	</div>
	</div>
</section>




<section class="sptb">
	<div class="container">
		<div class="section-title center-block text-center">
			<h1 class="heading-style text-secondary sp">Nos Super Deals </h1>
			<h1 data-aos="fade-in">Maroc</h1>
			<p></p>
		</div>
		<div class="row">

			<?php foreach ($packs as $key => $value): ?>


			<div class="col-xl-3 col-lg-3 col-md-6" data-aos="flip-left" data-aos-easing="ease-out-cubic"
				data-aos-duration="2000">
				<div style="height:250px;box-shadow: 1px 1px 3px 0px;"
					class="card cover-image place-tour-card place-tour-card2 overflow-hidden position-relative" center
					center;">

					<!-- Conditional Bands -->
					@if($value->en_groupe == 1)
					<div class="position-absolute"
						style="top: 15px; left: -44px; background-color: #f19321; color: white; padding: 5px 40px; transform: rotate(-45deg); font-size: 12px; font-weight: bold; z-index: 10; box-shadow: 0 2px 5px rgba(0,0,0,0.2); text-align: center;border: 2px solid white !important">
						EN GROUPE
					</div>
					@endif

					@if($value->a_la_carte == 1)
					<div class="position-absolute"
						style="top: 15px; left: -44px; background-color: #342f7a; color: white; padding: 5px 40px; transform: rotate(-45deg); font-size: 12px; font-weight: bold; z-index: 10; box-shadow: 0 2px 5px rgba(0,0,0,0.2); margin-top: {{ $value->en_groupe == 1 ? '35px' : '0px' }}; text-align: center;border: 2px solid white !important">
						À LA CARTE
					</div>
					@endif

					<img style="height:250px" loading="lazy" src="public/images/{{$value->bannerimage}}"
						alt="img" class="cover-image">

					<a class="absolute-link2" href="{{route('detail',['nom'=>$value->id])}}"></a>

				</div>
				<div class="item-card2 p-5 mt-3 bg-white br-5">
					<div class="item-card2-desc">
						<div class="item-card2-text" style="height:50px">
							<a href="{{route('detail',['nom'=>$value->id])}}" class="text-dark">
								<h4 class="font-weight-bold mb-2" style="font-size: 16px !important">{{$value->titre}}
								</h4>
							</a>
							<br>
						</div>
						<p class="fs-14 mb-1"><b>{{$value->jour}} Jour</b>, <b>{{$value->nuit}} Nuit</b> </p>
					</div>
					<div class="d-flex border-top pt-3 mt-3">
						<ul class="d-flex mb-1">
							<li class=""><a href="#" class="icons">
									<i class="fe fe-map-pin fs-14 text-muted mr-1"></i> {{$value->ville->nom}}</a>
							</li>
						</ul>
						<div class="item-card2-rating mb-0 ml-auto">
							<div class="star-ratings start-ratings-main clearfix d-inline-flex">
								<div class="stars stars-example-fontawesome stars-example-fontawesome-sm mr-2"
									style="font-size:11px">
									<b> à partir</b>
								</div>
								<b class="text-secondary fs-30 leading-tight"
									style="font-size: 20px !important;">{{$value->prix}} DH</b>
							</div>
						</div>
					</div>
				</div>
				<br>
			</div>
			@endforeach
			<div class="col-12 text-right">
				<a style="background-color:#f19321 !important;" class="btn btn-white mt-5 pl-6 pr-6"
					href="/Hotels/maroc">Voir plus</a>
			</div>

		</div>
	</div>
	</div>
</section>



<section style="display:none" class="sptb bg-white">
	<div class="container">
		<div class="section-title center-block text-center">
			<h1 class="heading-style text-secondary sp">Top voyage</h1>
			<h2>À la Cart</h2>

		</div>
		<div id="myCarousel2" class="owl-carousel owl-carousel-icons">
			<!-- Wrapper for carousel items -->




			<?php foreach ($voyagealacarts as $key => $value): ?>


			<div class="item">
				<div class="card mb-0 overflow-hidden">
					<a href="{{route('detail',['nom'=>$value->id])}}" class="absolute-link2"></a>
					<div class="item-card7-imgs">
						<img loading="lazy" src="public/images/{{$value->bannerimage}}" alt="img"
							class="cover-image">
						<div class="item-card7-overlaytext">
							<span class="text-white bg-success">{{$value->ville->nom}}</span>
							<small class="text-white"><i class="fe fe-map-pin"></i> {{$value->ville->nom}} <i
									class="ml-3 fe fe-eye"></i> {{$value->maxperssone}}+ Tour Places </small>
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

								<h5 class="time-title text-muted p-0 leading-normal mt-2 mb-0"><b>{{$value->jour}}
										Jour</b>, <b>{{$value->nuit}} Nuit</b> Prix ​​à partir de <b
										style="color:#27398f">{{$value->prix}} DH</b></h5>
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


<!--<section class="sptb bg-white">
			<div class="container" style="font-size: 17px !important;">
<div class="section-title center-block text-center">
					<span class="heading-style text-secondary sp">Can 2025</span>
					<h2>Bienvenue chez Olé Voyages</h2>

				</div>
 
	<div class="popup-text">
		<span class="popup-highlight">Olé Voyages</span>, agence réceptive (DMC) basée à Casablanca, est spécialisée dans la gestion de groupes, événements sportifs et voyages sur mesure.
	</div>
	
	<div class="popup-text">
		Pour la <span class="popup-highlight">CAN 2025 au Maroc</span>, nous accompagnons agences, sociétés et groupes avec des services complets :
	</div>
	
	<div class="popup-services">
		transferts aéroport – hôtels – stades, réservations hôtelières, transport privé, circuits touristiques, excursions culturelles, logistique événementielle et accueil VIP.
	</div>
	
	<div class="popup-text">
		<span class="popup-highlight">Olé Voyages</span>, a Destination Management Company (DMC) based in Casablanca, specializes in group travel, sports events logistics, and tailor-made tourism in Morocco.
	</div>
	
	<div class="popup-text">
		During <span class="popup-highlight">AFCON 2025 in Morocco</span>, we support agencies, companies, and groups with full services: airport – hotel – stadium transfers, hotel bookings, private transport, guided tours, cultural excursions, event logistics, and VIP hospitality.
	</div>
	
	<div class="popup-cta">
		⬤ Votre partenaire fiable pour la CAN 2025 au Maroc<br>
		⬤ Your trusted partner for AFCON 2025 in Morocco
	</div>
			  
			</div>
		</section>-->

<!--Section-->
<section class="about-1 cover-image sptb patter-image bg-background-pattern">
	<div class="container content-text">

		<div class="row" style=" margin-left: 1px;" id="tablemobil">
			<div class="col-xl-3 col-lg-4 col-md-6">
				<div class="item has-matchHeight">
					<div class="author">
						<img class="w-8 h-8 mb-4 text-center mx-auto" src="assets/images/brand/percentage1.png"
							alt="Meilleur Prix Garanti">
						<div class="author-meta">
							<h4>Meilleur Prix Garanti</h4>
							<div class="star" style="color: #f19321">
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
			<div class="col-xl-3 col-lg-4 col-md-6">
				<div class="item has-matchHeight">
					<div class="author">
						<img class="w-8 h-8 mb-4 text-center mx-auto" loading="lazy"
							src="assets/images/brand/woman-with-headset.png" alt="Service client à votre écoute">
						<div class="author-meta">
							<h4>Service client à votre écoute</h4>
							<div class="star" style="color: #f19321">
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
			<div style="padding-left: 3%;" class="col-xl-3 col-lg-4 col-md-6">
				<div class="item has-matchHeight">
					<div class="author">
						<img class="w-8 h-8 mb-4 text-center mx-auto" loading="lazy"
							src="assets/images/brand/football-medal-with-number-1.png"
							alt="Pionnier du voyage organisé">
						<div class="author-meta">
							<h4>Pionnier du voyage organisé</h4>
							<div class="star" style="color: #f19321">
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
						<img class="w-8 h-8 mb-4 text-center mx-auto" loading="lazy" src="assets/images/brand/svvv1.png"
							alt="Pionnier du voyage organisé">
						<div class="author-meta">
							<h4>Paiement sécurisé</h4>
							<div class="star" style="color: #f19321">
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
					<a class="gallery-close-button" href="#" data-dismiss="modal" aria-label="Close"><i
							class="fe fe-x"></i></a>
					<div class="carousel-inner">
						<div class="carousel-item active"><img src="../../assets/images/places/1.jpg" alt="img"> </div>
						<div class="carousel-item"><img loading="lazy" src="../../assets/images/places/2.jpg" alt="img">
						</div>
						<div class="carousel-item"><img loading="lazy" src="../../assets/images/places/3.jpg" alt="img">
						</div>
						<div class="carousel-item"><img loading="lazy" src="../../assets/images/places/4.jpg" alt="img">
						</div>
						<div class="carousel-item"><img loading="lazy" src="../../assets/images/places/5.jpg" alt="img">
						</div>
						<div class="carousel-item"><img loading="lazy" src="../../assets/images/places/1.jpg" alt="img">
						</div>
						<div class="carousel-item"><img loading="lazy" src="../../assets/images/places/2.jpg" alt="img">
						</div>
						<div class="carousel-item"><img loading="lazy" src="../../assets/images/places/3.jpg" alt="img">
						</div>
						<div class="carousel-item"><img loading="lazy" src="../../assets/images/places/4.jpg" alt="img">
						</div>
						<div class="carousel-item"><img loading="lazy" src="../../assets/images/places/5.jpg" alt="img">
						</div>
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
								<div data-target="#carousel" data-slide-to="0" class="thumb"><img
										src="../../assets/images/places/1.jpg" alt="img" loading="lazy"></div>
								<div data-target="#carousel" data-slide-to="1" class="thumb"><img
										src="../../assets/images/places/2.jpg" alt="img" loading="lazy"></div>
								<div data-target="#carousel" data-slide-to="2" class="thumb"><img
										src="../../assets/images/places/3.jpg" alt="img" loading="lazy"></div>
								<div data-target="#carousel" data-slide-to="3" class="thumb"><img
										src="../../assets/images/places/4.jpg" alt="img" loading="lazy"></div>
								<div data-target="#carousel" data-slide-to="4" class="thumb"><img
										src="../../assets/images/places/5.jpg" alt="img" loading="lazy"></div>

							</div>
							<div class="carousel-item ">
								<div data-target="#carousel" data-slide-to="0" class="thumb"><img
										src="../../assets/images/places/1.jpg" alt="img" loading="lazy"></div>
								<div data-target="#carousel" data-slide-to="1" class="thumb"><img
										src="../../assets/images/places/2.jpg" alt="img" loading="lazy"></div>
								<div data-target="#carousel" data-slide-to="2" class="thumb"><img
										src="../../assets/images/places/3.jpg" alt="img" loading="lazy"></div>
								<div data-target="#carousel" data-slide-to="3" class="thumb"><img
										src="../../assets/images/places/4.jpg" alt="img" loading="lazy"></div>
								<div data-target="#carousel" data-slide-to="4" class="thumb"><img
										src="../../assets/images/places/5.jpg" alt="img" loading="lazy"></div>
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


 


 

<!-- Back to top -->
<a href="#top" id="back-to-top"><i class="fe fe-arrow-up"></i></a>

<!-- JQuery js-->
<script src="../../assets/js/jquery-3.5.1.min.js"></script>

<!-- Internal :::   Moment js-->
<script src="../../assets/plugins/moment/moment.js"></script>

<!-- Internal :::   Daterange js-->
<script src="../../assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="../../assets/js/daterange.js"></script>




@endsection