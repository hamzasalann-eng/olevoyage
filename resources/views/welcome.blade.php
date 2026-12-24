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
<section style="position:relative;display:grid;place-items:center;background:#12275e;min-height:360px">
<picture style="position:absolute;inset:0;opacity:.48">
<source media="(max-width:640px)" srcset="/images/catalogue/europe-mobile-640.webp">
<img fetchpriority="high" width="1600" height="600" src="/images/catalogue/voyages-europe-1600.webp" srcset="/images/catalogue/voyages-europe-960.webp 960w, /images/catalogue/voyages-europe-1600.webp 1600w" sizes="100vw" alt="" style="width:100%;height:100%;object-fit:cover">
</picture>
<div class="container text-white text-center py-6" style="position:relative">
<h1 style="font-size:clamp(1.8rem,4vw,3.3rem);color:white">Spécialiste de l’Europe en voyage organisé depuis 2013</h1>
<p class="lead">Circuits en groupe au départ de Casablanca, vol inclus</p>
<a class="btn btn-secondary btn-lg" href="/voyages-organises/europe">Voir nos prochains départs</a>
</div></section>
@include('catalogue.engagements')
<div>
	<div class="container">



		<div class="tab-content" style="background-color: #27398f;
  border-radius: 6px;


  padding: 13px;">
			<div class="tab-pane active" id="tab1">
				<div class="search-background">
					<form action="{{route('rehcerchetour')}}">
						<input type="hidden" value="1" name="checkfilter">
						<div class="form row no-gutters">

							<div class="form-group col-xl-4 col-lg-4 col-md-12 mb-0 select2-lg">

<select name="pays" required aria-label="Destination" class="form-control select2-show-search">
<option value="">Votre Destination</option>
									@foreach($villes as $value)
									<option value="{{$value->id}}">{{ \App\Catalogue::corriger($value->nom) }}</option>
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

		</div>



	</div>
</div>







@include('catalogue.croisieres')

<main class="container py-6">
@foreach(['Offres spéciales'=>$offres,'Nos Bons Plans'=>$voyageorganisers,'Omra et Hajj'=>$aidelfitre,'Votre paradis tropical'=>$packsetranger,'Nos super deals au Maroc'=>$packs,'Top voyage · À la carte'=>$voyagealacarts] as $rubrique=>$voyages)
    @php($voyages = $voyages->reject(fn ($sejour) => $sejour->Croisiere == 1 && $sejour->pays_id != 1))
    @if($voyages->isNotEmpty())
        <section class="py-4">
            <h2 class="text-center mb-5 text-primary">{{ $rubrique }}</h2>
            @include('catalogue.cartes')
        </section>
    @endif
@endforeach
<section class="text-center py-5">
<h2>Ils ont voyagé avec nous</h2>
<p>Google · 4,1/5 sur 103 avis au 16 décembre 2026</p>
@foreach(config('voyages.avis') as $avis)
<blockquote>{{ $avis }}</blockquote>
@endforeach
<a class="btn btn-primary" href="{{ config('voyages.fiche_google') ?: 'https://www.google.com/maps/search/?api=1&query=Ol%C3%A9+Voyages+Maarif+Casablanca' }}">Voir tous les avis</a>
</section>
</main>
@include('html.footer',['categories'=>App\Categorie::all()])
@endsection
