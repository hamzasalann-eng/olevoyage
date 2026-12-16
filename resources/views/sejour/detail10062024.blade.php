@extends('html.html')
@section('content')

@include('html.header',['nom'=>"Détail",'urlnom'=>'détail','pays'=>App\Pays::all()])
<!--Section-->
<style media="screen">
	.tablemobil{
		display: none;
	}
.owl-carousel .owl-nav.disabled, .owl-carousel .owl-dots.disabled {
    display: block !important;
margin-top:-12px
}
.owl-dots{
display: none !important;

}
.imgtel{
width: 825px !important;
height:486.997px !important;
left: 0px !important;
top: 0.00154799px !important;
}
	@media (max-width: 900px) {
  .tablemobil {
    display: block;
  }
	.tablepc {
		display: none;
	}
.imgtel{
height:300px !important;
width: 425px !important;
}
.contac
   width:100% !important;
}

.scroller {

  height:500px;
  overflow-y: scroll;
  scrollbar-color: rebeccapurple green;
  scrollbar-width: thin;
}
</style>
    <!--Add listing detailsssssssssssssssssssssssssssssssssssssss-->
		<section class="sptb">
			<div class="container">
				<div class="row">
					<div class="col-xl-8 col-lg-8 col-md-12">


						<!--Tours And Travels Overview-->
						<div class="card overflow-hidden">
							<div class="ribbon ribbon-top-right text-danger"><span class="bg-danger fs-16 font-weight-bold">{{$voyageorganiser->prix}} DH </span></div>
							<div class="card-body">
								<div class="item-det mb-4">
									<a href="#" class="text-dark"><h3>{{$voyageorganiser->titre}}</h3></a>
									<div class=" d-flex">
										<ul class="d-flex mb-0">
											<li class="mr-5"><a href="#" class="icons"><i class="fe fe-user text-muted mr-1"></i> Ole Voyages</a></li>
											<li class="mr-5"><a href="#" class="icons"><i class="fe fe-map-pin text-muted mr-1"></i> {{$voyageorganiser->ville->nom}}- {{$voyageorganiser->maxperssone}} Places</a></li>

										</ul>
										<div class="star-ratings start-ratings-main clearfix d-flex mr-5">
											<div class="stars stars-example-fontawesome stars-example-fontawesome-sm mr-2">
												<select class="example-fontawesome" name="rating" autocomplete="off">
													<option value="1">1</option>
													<option value="2">2</option>
													<option value="3">3</option>
													<option value="4" selected>4</option>
													<option value="5">5</option>
												</select>
											</div> 4.0

										</div>
									</div>
								</div>
								<div class="product-slider">
									<div id="carousel2" class="carousel slide" data-ride="carousel">
										<div class="carousel-inner">
											<div class="carousel-item active"><img class="imgtel"  src="{{asset("olevoyage/public/images/$voyageorganiser->bannerimage")}}" alt="img"> </div>
											<?php foreach ($voyageorganiser->images as $key => $value): ?>


											<div class="carousel-item" ><img class="imgtel"  src="{{asset("olevoyage/public/images/$value->image")}}" alt="img"> </div>
															<?php endforeach; ?>
										</div>

										@if($voyageorganiser->images->count()>0)
										<a class="carousel-control-prev" href="#carousel2" role="button" data-slide="prev">
											<i class="fa fa-angle-left" aria-hidden="true"></i>
										</a>
										<a class="carousel-control-next" href="#carousel2" role="button" data-slide="next">
											<i class="fa fa-angle-right" aria-hidden="true"></i>
										</a>
										@endif
									</div>
									@if($voyageorganiser->images->count()>0)
									<div class="clearfix">
										<div id="thumbcarousel2" class="carousel slide product-slide-thumb" data-interval="false">
											<div class="carousel-inner">
												<div class="carousel-item active">
													<div data-target="#carousel2" data-slide-to="0" class="thumb"><img src="{{asset("olevoyage/public/images/$voyageorganiser->bannerimage")}}" alt="img"></div>
                                <?php $var=1 ?>
														<?php foreach ($voyageorganiser->images as $key => $value): ?>

													<div data-target="#carousel2" data-slide-to="{{$var++}}" class="thumb"><img src="{{asset("olevoyage/public/images/$value->image")}}" alt="img"></div>

	                                 <?php endforeach; ?>
												</div>
												<div class="carousel-item ">
													<div data-target="#carousel2" data-slide-to="0" class="thumb"><img src="{{asset("olevoyage/public/images/$voyageorganiser->bannerimage")}}" alt="img"></div>
													<?php $var=1 ?>
											<?php foreach ($voyageorganiser->images as $key => $value): ?>

										<div data-target="#carousel2" data-slide-to="{{$var++}}" class="thumb"><img src="{{asset("olevoyage/public/images/$value->image")}}" alt="img"></div>

														 <?php endforeach; ?>
												</div>
											</div>
											<a class="carousel-control-prev" href="#thumbcarousel2" role="button" data-slide="prev">
												<i class="fa fa-angle-left" aria-hidden="true"></i>
											</a>
											<a class="carousel-control-next" href="#thumbcarousel2" role="button" data-slide="next">
												<i class="fa fa-angle-right" aria-hidden="true"></i>
											</a>
										</div>
									</div>
									@endif
								</div>
							</div>
						</div>

						<div class="card details-accordion">
							<div class="card-body">
								<div class="accordion table-responsive " id="accordionExample">
									<div class="card table-responsive ">
										<a href="#" class="fs-16 font-weight-semibold2 card-header bg-transparent" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
										 Programme
										</a>
										<div id="collapseOne" class=" table-responsive collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
											<div class="card-body leading-normal-2">
												
											{!! $voyageorganiser->contenu !!}


												

												<h4 class="card-title mt-6 mb-3 font-weight-semibold2">Contact Info</h4>
												<div class="item-user mt-3">
													<div class="row">
														<div class="col-md-4">
															<h6 class="font-weight-normal"><span><i class="fe fe-mail mr-3 mb-2 d-inline-block"></i></span><a href="#" class="text-body">contact@olevoyages.ma</a></h6>
														</div>
														<div class="col-md-4">
															<h6 class="font-weight-normal"><span><i class="fe fe-phone mr-3 mb-2 d-inline-block"></i></span>+212 0522 236 465</h6>
														</div>
														<div class="col-md-4">
															<h6 class="font-weight-normal"><span><i class="fe fe-link mr-3 d-inline-block"></i></span><a href="#" class="text-secondary">https://olevoyages.ma/</a></h6>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="card">
										<a href="#" class="fs-16 font-weight-semibold2 collapsed card-header bg-transparent" id="headingTwo" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
											Dates disponible
										</a>
										<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
											<div class="card-body leading-normal-2">
												<div class="table-responsive">
													<table class="table row table-borderless w-100 m-0 text-nowrap">
														<tbody class="col-lg-6 col-xl-6 p-0">
															<?php foreach ($voyageorganiser->dates as $key => $value): ?>
	                                                                                                                    
															<tr>
																<td class="px-0"><span class="font-weight-semibold">Date Debut :</span> {{$value->dateDebut}}</td>
                                                                                                                              <td class="px-0"><span class="font-weight-semibold" style="padding-left: 50px">     </span>       </td>

                                                                                                                                <td class="px-0"><span class="font-weight-semibold">Date Fin:</span> {{$value->dateFin}}</td>
															</tr>
																<?php endforeach; ?>

														</tbody>
														
													</table>
												</div>
											</div>
										</div>
									</div>
									@if(count($voyageorganiser->includeds) )
									<div class="card">
										<a href="#" class="fs-16 font-weight-semibold2 collapsed card-header bg-transparent" id="headingThree" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
											Included / Excluded
										</a>
										<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
											<div class="card-body leading-normal-2">
												<div class="table-responsive">
													<table class="table row table-borderless w-100 m-0 text-nowrap item-card2-desc">
														<tbody class="col-lg-12 col-xl-6 p-0">
																	<?php foreach ($voyageorganiser->includeds as $key => $value): ?>
															<tr>
																<td class="px-0"><i class="fe fe-check text-success d-inline-block bg-success-transparent mr-2"></i>{{$value->nom}}</td>
															</tr>
                                         
                                           	<?php endforeach; ?>
														</tbody>

													</table>
												</div>
											</div>
										</div>
									</div>
									@endif
                  	@if(count($voyageorganiser->options) )
									<div class="card">
										<a href="#" class="fs-16 font-weight-semibold2 collapsed card-header bg-transparent" id="excursion" data-toggle="collapse" data-target="#collapseFive" aria-expanded="true" aria-controls="collapseFive">
										Excursion
										</a>
										<div id="collapseFive" class="collapse" aria-labelledby="excursion" data-parent="#accordionExample">
											<div class="card-body leading-normal-2">
												<div class="table-responsive">
													<table class="table mb-0 table-bordered border-top table-striped text-nowrap">
														<thead>
															<tr>
																<th class="border-bottom-0">Category</th>
																<th class="border-bottom-0">Prix</th>

															</tr>
														</thead>
														<tbody>
																<?php foreach ($voyageorganiser->options as $key => $value): ?>
															<tr>
																<td class="font-weight-semibold">{{$value->nom}}</td>
																<td class="font-weight-semibold">{{$value->prix}} DH</td>

															</tr>
															<?php endforeach; ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
											@endif

                  @if(count($voyageorganiser->tarifs) )
									<div class="card">
										<a href="#" class="fs-16 font-weight-semibold2 collapsed card-header bg-transparent" id="headingFive" data-toggle="collapse" data-target="#collapseFivef" aria-expanded="true" aria-controls="collapseFive">
											Tarif
										</a>
										<div id="collapseFivef" class="collapse" aria-labelledby="headingFive" data-parent="#accordionExample">
											<div class="card-body leading-normal-2">
												<div class="table-responsive">
													<table class="table mb-0 table-bordered border-top table-striped text-nowrap">
														<thead>
															<tr>
																<th class="border-bottom-0">Category</th>
																<th class="border-bottom-0">Prix</th>
															</tr>
														</thead>
														<tbody>
															<?php foreach ($voyageorganiser->tarifs as $key => $value): ?>

															<tr>
																<td class="font-weight-semibold">{{$value->nom}}</td>
																<td class="font-weight-semibold">{{$value->prix}} DH</td>
															</tr>
															<?php endforeach; ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
									@endif
@if($voyageorganiser->departs->count()>0 )
									<div class="card">
										<a href="#" class="fs-16 font-weight-semibold2 collapsed card-header bg-transparent" id="headingFivel" data-toggle="collapse" data-target="#collapseFivefl" aria-expanded="true" aria-controls="collapseFive">
											Lieux de depart
										</a>
										<div id="collapseFivefl" class="collapse" aria-labelledby="headingFivel" data-parent="#accordionExample">
											<div class="card-body leading-normal-2">
												<div class="table-responsive">
													<table class="table mb-0 table-bordered border-top table-striped text-nowrap">
														<thead>
															<tr>
																<th class="border-bottom-0">Lieux</th>
																<th class="border-bottom-0">Heux</th>
															</tr>
														</thead>
														<tbody>
															<?php foreach ($voyageorganiser->departs as $key => $value): ?>

															<tr>
																<td class="font-weight-semibold">{{$value->lieux}}</td>
																<td class="font-weight-semibold">{{$value->heurs}}</td>
															</tr>
															<?php endforeach; ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
									@endif
						  

								</div>
								<div class="card-footer">
								<div class="icons">
								<a id="programme" href="{{route('sejourpdf',['id'=>$voyageorganiser->id])}}" class="btn btn-primary px-5 facebook"><i class="fe fe-printer fs-16 leading-normal"></i>  Programme</a>
<a href="https://www.facebook.com/sharer/sharer.php?u=http://olevoyages.ma/tour/{{$voyageorganiser->titre_url}}" target="_blank" rel="noopener" title="partage" class="btn btn-light icons"><i class="fa fa-facebook"></i></a>
  
<a href="https://wa.me/?text=https://www.olevoyages.ma/tour/{{$voyageorganiser->titre_url}}" target="_blank" rel="noopener" title="partage" class="btn btn-light icons"><i class="fa fa-whatsapp"></i></a>

								</div>
								
							</div>
							</div>

						</div>
						<!--/Tours And Travels Overview-->


						<!--/date-->
						<div id="tablereservation" class="card details-accordion tablepc  product-slider" style="width:162%">

                                                           
							<div class="" style="padding:2%"  >
                                                                    <h1 class="text-center" style="color:orange">Table de Réservation</h1>

								<table style="width:130%"  class=" table-bordered border-top table card-table table mb-0 table-striped text-nowrap table-vcenter text-nowrap b-0">

									<thead  class="bg-primary text-white">
										<tr style="height:20px">
                                                                                             @if($voyageorganiser->paravion==1)
                                                                                                    <th style="width: 11% !important;color:orange" class="border-bottom-0 text-center">Compagnie</th>
                                                                                              @endif
											<th class="border-bottom-0 text-center" style="color:orange">{{$voyageorganiser->categorie->nom=='PACKS' ? 'période':'
													Date'}} </th>

												<th class="border-bottom-0 text-center" style="color:orange" >Form</th>

														<th class="border-bottom-0 text-center" style="color:orange">Prix</th>


															<th class="border-bottom-0 text-center" style="color:orange">SÉLECTIONNER</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($voyageorganiser->dates as $key => $value): ?>
@if($value->dateFin>=$datesystem)

										<tr  class="font-weight-semibold "> 
@if($voyageorganiser->paravion==1)

@if($value->companieimg=='')
<td>  <p style="color:orange;text-align: center">Vol A/R)</p></td>
@else
 <td> <img style="width: 83% ! important" src="{{asset("olevoyage/public/images/$value->companieimg")}}"</td>
@endif
 @endif											<td  class="font-weight-semibold text-center">
												<div  style="margin-left:20%"  class="col-md-3 col-sm-3 col-xs-3 depart_col text-center">
 <!-- MOURAD EDIT -->
  <div   class="row" class="font-weight-semibold text-center">
<!-- ADD BY MOURAD -->
<!-- FIN MOURAD -->
 <span   style="color:orange" class="orange"><i class="fa fa-plane" aria-hidden="true"></i>
{{$voyageorganiser->categorie->nom=='PACKS' ? 'période':'
Départ le'}} <b  style="color:#312d65">{{Carbon\Carbon::parse($value->dateDebut)->format('d-m-Y')}}</b></span>
 </div>
 <!-- EDIT BY MOURAD -->
  <!-- FIN -->
 <div class="row">
 <!-- Hide by Mourad 3 jours/ 2 nuits -->
|
 </div>
 <!-- FIN MOURAD -->

<div class="row">
<span style="color:orange" class="orange"><i class="fa fa-plane" aria-hidden="true"></i>

{{$voyageorganiser->categorie->nom=='PACKS' ? 'période':'
Retour le'}} <b  style="color:#312d65">{{Carbon\Carbon::parse($value->dateFin)->format('d-m-Y')}}</b></span>
 </div>
  </div>
											</td>

												<td class="font-weight-semibold text-center">{{$value->formule ?$value->formule : 'Hébergement '.$voyageorganiser->jour.' Jour /'.$voyageorganiser->nuit.' Nuits'}}</td>
@if($voyageorganiser->id!=103)

														<td class="font-weight-semibold text-center"><b style="color:orange">{{$value->deuble}} DH</b>  par personne</td>
@else
<td class="font-weight-semibold text-center"><b style="color:orange">{{$value->deuble}} DH</b>  par appartement</td>
@endif
                                  
															<td class="font-weight-semibold text-center">
																<a href="/reservation/{{$voyageorganiser->titre}}/{{$value->dateDebut}}/{{$value->dateFin}}" class="btn btn-primary ">
 Je Réserve</a>
															</td>
														



										</tr>
@endif
										<?php endforeach; ?>
									</tbody>
								</table>


							</div>


						</div>




 <!-- pour mobil -->

						<div id="tablereservation" class="card details-accordion tablemobil  product-slider " >


							<div class="table-responsive card "  >

								<table  class=" table-bordered border-top table card-table table mb-0 table-striped text-nowrap table-vcenter text-nowrap b-0">

									<thead class="bg-primary text-white">
										<tr>
											<th class="border-bottom-0 text-center" style="color:orange">{{$voyageorganiser->categorie->nom=='PACKS' ? 'période':'
													Date'}} </th>
												<th class="border-bottom-0 text-center" style="color:orange" >Form</th>

										</tr>
									</thead>
									<tbody>
										<?php foreach ($voyageorganiser->dates as $key => $value): ?>
@if($value->dateFin>=$datesystem)
										<tr>
											<td class="font-weight-semibold text-center">
												<div class="col-md-3 col-sm-3 col-xs-3 depart_col text-center">
 <!-- MOURAD EDIT -->
	<div class="row ">
<!-- ADD BY MOURAD -->
<!-- FIN MOURAD -->
<span  style="color:orange" class="orange"><i class="fa fa-plane" aria-hidden="true"></i>
{{$voyageorganiser->categorie->nom=='PACKS' ? 'période':'
Départ le'}}  <b  style="color:#312d65">{{Carbon\Carbon::parse($value->dateDebut)->format('d-m-Y')}}</b></ </span>
</div>
 <!-- EDIT BY MOURAD -->
	<!-- FIN -->
 <div class="row text-center">
 <!-- Hide by Mourad 3 jours/ 2 nuits -->
|
 </div>
 <!-- FIN MOURAD -->

<div class="row ">
<span style="color:orange" class="orange"><i class="fa fa-plane" aria-hidden="true"></i>

{{$voyageorganiser->categorie->nom=='PACKS' ? 'période':'
Retour le'}}  <b  style="color:#312d65">{{Carbon\Carbon::parse($value->dateFin)->format('d-m-Y')}}</b></</span>
 </div>
	</div>
	<br>
	<a   href="/reservation/{{$voyageorganiser->titre}}/{{$value->dateDebut}}/{{$value->dateFin}}" class="btn btn-primary text-center ">Je Réserve</a>


										


											</td>

												<td class="font-weight-semibold text-center">{{$value->formule ?$value->formule : 'Hébergement '.$voyageorganiser->jour.' Jour /'.$voyageorganiser->nuit.' Nuits'}}<br>
												<b style="color:orange">{{$value->deuble}} DH</b>  par personne </td>



										</tr>
@endif
										<?php endforeach; ?>
									</tbody>
								</table>


							</div>


						</div>

						<h3 class="mt-6 mb-4 fs-20">VOYAGES SIMILAIRES</h3>

						<!--Related Posts-->
						<div class="row">
							<div id="myCarousel5" class="owl-carousel owl-carousel-icons3">
								<!-- Wrapper for carousel items -->
  <?php foreach ($voyageorganisers as $key => $value): ?>
								<div class="item">
									<div class="card mb-0 item-card2-card">
										<div class="item-card2-img">
											<a href="{{route('detail',['nom'=>$value->titre_url])}}" class="absolute-link2"></a>
											<img style="height:200px" src="{{asset("olevoyage/public/images/$value->bannerimage")}}"  alt="img" class="cover-image">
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
										<div class="card-body" style="height:200px">
											<div class="item-card2">
												<div class="item-card2-desc">
													<div class="item-card2-text">
														<a href="{{route('detail',['nom'=>$value->titre_url])}}" class="text-dark"><h4 class="font-weight-bold mb-3">{{$value->titre}}</h4></a>
													</div>
												<p class="mb-0">{{$value->description}} </p>
												</div>
											</div>
										</div>
										<div class="card-footer d-md-flex">
											<ul class="d-flex mb-1">
												<li class=""><a href="{{route('detail',['nom'=>$value->titre_url])}}" class="icons"><i class="fe fe-map-pin fs-14 text-muted mr-1"></i> {{$value->ville->nom}} - {{$value->mixperssone}} Places</a></li>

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
								  <?php endforeach; ?>
							</div>
</div><!--/Related Posts-->

			
					
					</div>

					<!--Side Content-->
					<div  class="col-xl-4 col-lg-4 col-md-12" style="height:50%">
						<div class="card overflow-hidden">
							<div class="card-header">
								<h3 class="card-title">{{$voyageorganiser->categorie->nom}}</h3>
							</div>
							<div class="card-body item-user">
								<div class="profile-details">
									<div class="profile-pic mb-0 mx-5">
										<img src="../../assets/images/other/logo.png" class="brround w-150 h-150" alt="user">
									</div>
								</div>
								<div class="text-center mt-2">
									<a href="userprofile.html" class="text-dark text-center"><h4 class="mt-0 mb-1 font-weight-semibold2">Ole voyages</h4></a>
									<span class="text-muted mt-1"> <b>{{$voyageorganiser->titre}}</b></span>
									
								</div>
							</div>
							<div class="profile-user-tabs">
								<div class="tab-menu-heading border-0 p-0">
									<div class="tabs-menu1">
										<ul class="nav">
											<li class=""><a href="/contact" class="active contact" style="width:200%" data-toggle="tab">Contact</a></li>

										</ul>
									</div>
								</div>
							</div>
							<div class="tab-content border-0 bg-white">
								<div class="tab-pane active" id="tab-contact">
									<div class="card-body item-user">
										<h4 class="mb-4">Contact Info</h4>
										<div>
											<h6><span class="font-weight-semibold"><i class="fa fa-map mr-3 mb-2"></i></span><a href="#" class="text-body"> 30 Rue Bnou Zarara Maarif, Casablanca</a></h6>
											<h6><span class="font-weight-semibold"><i class="fa fa-envelope mr-3 mb-2"></i></span><a href="#" class="text-body">  contact@olevoyages.ma</a></h6>
											<h6><span class="font-weight-semibold"><i class="fa fa-phone mr-3 mb-2"></i></span>+212 0522 236 465</h6>
											<h6><span class="font-weight-semibold"><i class="fa fa-link mr-3 "></i></span><a href="https://olevoyages.ma/" target="_blank"  class="text-secondary">https://olevoyages.ma/</a></h6>
										</div>
                                                                                   <hr>
                                                                   <a style="width:100%" href="#tablereservation" class="btn btn-primary ">

                                                                             Réserve</a>
									</div>
								</div>
								<div class="tab-pane" id="tab-timings">
									<div class="table-responsive card-body">
										<table class="table table-bordered border-top mb-0 text-nowrap">
											<tbody>
												<tr>
													<td>Canada Tour</td>
													<td class="font-weight-semibold">18th Dec - 10th Jan</td>
												</tr>
												<tr>
													<td>Europe Tour</td>
													<td class="font-weight-semibold">10th Nov - 21st Dec</td>
												</tr>
												<tr>
													<td>France Tour</td>
													<td class="font-weight-semibold">15th Dec - 6th Feb</td>
												</tr>
												<tr>
													<td>Sydney Tour</td>
													<td class="font-weight-semibold">18th Nov - 21st Jan</td>
												</tr>
												<tr>
													<td>Australia Tour</td>
													<td class="font-weight-semibold">16th Sep - 10th Nov</td>
												</tr>
												<tr>
													<td>USA Tour</td>
													<td class="font-weight-semibold">5th Oct - 16th Dec</td>
												</tr>
												<tr>
													<td>Italy Tour</td>
													<td class="font-weight-semibold">14th Oct - 19th Nov</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>

							</div>
						</div>


						<div class="card mt-5">
							<div  class="card-body">
								<h4 class="font-weight-semibold2">Besoin d'aide pour des détails?</h4>
								<div class="support-service bg-light br-5 mt-4">
									<a href="tel:0522 236 465"><i class="fa fa-phone bg-primary text-white"></i>
									<h4 class="text-default  font-weight-bold mt-1" style="color:#f19321 !important"> <b>+212 0522 236 465</b></h4>
										</a>									
								</div>

							</div>
						</div>

					</div>
					<!--/Side Content-->
				</div>
			</div>
		</section>


		<div class="modal fade" id="exampleModal3" tabindex="-1" role="dialog"  aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="example-Modal3">repender</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<form action="{{route('addsouscommentaire')}}" method="POST">
						@csrf
								<input type="hidden"  required name="idcommentaire"  class="form-control" id="idcommentaire">
							<div class="form-group">
								<label for="recipient-name" class="form-control-label">Nom Client</label>
								<input type="text" disabled required name="nom" value="{{ old('nom') }}" class="form-control" id="nom">
							</div>
							<div class="form-group">
								<label for="recipient-name" class="form-control-label">telephone</label>
								<input id="telephone" disabled type="text" class="form-control @error('telephone') is-invalid @enderror" name="telephone" value="{{ old('telephone') }}" required autocomplete="telephone" autofocus>
							</div>
							<div class="form-group">
								<label for="recipient" disabled class="form-control-label">commentaire</label>
								<textarea  id="commentairer"class="form-control" name="contenu" rows="4"   placeholder=" Enter Contenu" style="margin-top: 0px; margin-bottom: 0px; height: 98px;"></textarea>

							</div>
							<div class="form-group">
								<label for="recipient-name" class="form-control-label">repender</label>
								<textarea id="respense" class="form-control" name="repender" rows="4"   placeholder=" Enter Contenu" style="margin-top: 0px; margin-bottom: 0px; height: 98px;"></textarea>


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


		@include('html.footer',['categories'=>App\Categorie::all()])
		<!--Section-->

		    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.0/axios.min.js" ></script>
		<script >

$( document ).ready(function() {

    if(window.location.href.split('?')[1])
{
 var url=window.location.href.split('?')[1];

sessionStorage.setItem("utmsource", url.split('&')[0])
}
else
{
sessionStorage.setItem("utmsource", "")
}

sessionStorage.getItem("utmsource");
});


		function addcommentaire(id){
			console.log(document.getElementById('commentaire').value);
			data=new FormData()
		data.append('commentaire',document.getElementById('commentaire').value)

			axios.post("/addcommentaire/"+id,data).then(
             res=>{
                console.log(res.data.email);

								var li= document.createElement("li");
    						li.className="d-flex"
							var img=document.createElement("img");

							img.className="w-8 h-8 brround tour-before bg-primary"
							var div1= document.createElement("div");
						    div1.className="timeline-data ml-5"
							var div2= document.createElement("div");
							div1.className="media-body"

								var h5= document.createElement("div");
					  	h5.className="mt-0 mb-1 font-weight-semibold2"
							h5.innerHTML=res.data.name


               img.src="../../assets/images/faces/female/3.jpg"



							 	var span1= document.createElement("span");
							 	span1.className="fs-14 ml-0"
							 	var i1=document.createElement("i");
							 	i1.className="fa fa-check-circle-o text-success"
								span1.appendChild(i1);

 li.appendChild(img);
  li.appendChild(div1)
			div1.appendChild(div2)
				div2.appendChild(h5)
									div2.appendChild(span1)




										document.getElementById('ulc').appendChild(li);



         })
		}

		</script>


		        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
		
		<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.0/axios.min.js" ></script>
		<script src="https://cdn.tiny.cloud/1/bga4s5jak974zjrt73cq88hmqkf54hjvyku8zna17kg0ioj0/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>

		<script>

		function hamza(){
			axios.get("/stautsouscommentaire").then(
		    res=>{
		    console.log(res.data);
		    document.getElementById('badge-pill').innerHTML="0";
		    })
		}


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

		  var telephone = $(this).data("telephone");
		 var id = $(this).data("id");
		   var commentaire = $(this).data("commentaire");




		$('#nom').val(nom);
		$('#idcommentaire').val(id);
		$('#telephone').val(telephone);
		$('#commentairer').val(commentaire);





		});


		});



		</script>


    @endsection
				