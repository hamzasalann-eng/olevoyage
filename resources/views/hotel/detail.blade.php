
@extends('html.html')
@section('content')

@include('html.header',['nom'=>"List",'urlnom'=>'list','pays'=>App\Pays::all()])
<!--Section-->
<style media="screen">
	#tablemobil{
		display: none;
	}
	@media (max-width: 900px) {
  #tablemobil {
    display: block;
  }
	#tablepc {
		display: none;
	}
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
							<div class="ribbon ribbon-top-right text-danger"><span class="bg-danger fs-16 font-weight-bold">{{$hotel->prix}} DH <small class="fs-12"> </small></span></div>
							<div class="card-body">
								<div class="item-det mb-4">
									<h3 class="text-dark">{{$hotel->nom}}</h3>
									<div class=" d-flex">
										<ul class="d-flex mb-0">
											<li class="mr-5"><a href="#" class="icons"><i class="fe fe-user text-muted mr-1"></i> Ole voyage</a></li>
											<li class="mr-5"><a href="#" class="icons"><i class="fe fe-map-pin text-muted mr-1"></i> {{$hotel->ville->nom}}- {{$hotel->mixperssone}} Places</a></li>

										</ul>
										<div class="star-ratings start-ratings-main clearfix d-flex mr-5">
											<div class="stars stars-example-fontawesome stars-example-fontawesome-sm mr-2">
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

	                              
											</div> ({{$hotel->classement}})
										</div>
									</div>
								</div>
								<div class="product-slider">
									<div id="carousel2" class="carousel slide" data-ride="carousel">
										<div class="carousel-inner">
											<div class="carousel-item active"><img src="{{asset("olevoyage/public/images/$hotel->bannerimage")}}" alt="img"> </div>
											@<?php foreach ($hotel->images as $key => $value): ?>


											<div class="carousel-item"><img src="{{asset("olevoyage/public/images/$value->image")}}" alt="img"> </div>
															<?php endforeach; ?>
										</div>

										<a class="carousel-control-prev" href="#carousel2" role="button" data-slide="prev">
											<i class="fa fa-angle-left" aria-hidden="true"></i>
										</a>
										<a class="carousel-control-next" href="#carousel2" role="button" data-slide="next">
											<i class="fa fa-angle-right" aria-hidden="true"></i>
										</a>
									</div>
									<div class="clearfix">
										<div id="thumbcarousel2" class="carousel slide product-slide-thumb" data-interval="false">
											<div class="carousel-inner">
													<div class="carousel-item active">
													<div data-target="#carousel2" data-slide-to="0" class="thumb"><img src="{{asset("olevoyage/public/images/$hotel->bannerimage")}}" alt="img"></div>
                                <?php $var=1 ?>
														<?php foreach ($hotel->images as $key => $value): ?>

													<div data-target="#carousel2" data-slide-to="{{$var++}}" class="thumb"><img src="{{asset("olevoyage/public/images/$value->image")}}" alt="img"></div>

	                                 <?php endforeach; ?>
												</div>
												<div class="carousel-item ">
													<div data-target="#carousel2" data-slide-to="0" class="thumb"><img src="{{asset("olevoyage/public/images/$hotel->bannerimage")}}" alt="img"></div>
													<?php $var=1 ?>
											<?php foreach ($hotel->images as $key => $value): ?>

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
								</div>
							</div>
						</div>

						<div class="card details-accordion">
							<div class="card-body">
								<div class="accordion" id="accordionExample">
									<div class="card">
										<a href="#" class="fs-16 font-weight-semibold2 card-header bg-transparent" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
										Programme
										</a>
										<div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
											<div class="card-body leading-normal-2">
												<div class="mb-0">
												{!! $hotel->contenu !!}
												</div>
												<h4 class="card-title mt-6 mb-3 font-weight-semibold2">Lieux de voyage</h4>
												<div class="item-user mt-3">
													<div class="row">
														<div class="col-md-12">
															<h6 class="font-weight-normal"><span><i class="fe fe-map-pin mr-3 mb-2 d-inline-block"></i></span><a href="#" class="text-body"> {{$hotel->ville->nom}}, {{$hotel->mixperssone}}+ places</a></h6>
														</div>
													</div>
												</div>
												<h4 class="card-title mt-6 mb-3 font-weight-semibold2">Contact Info</h4>
												<div class="item-user mt-3">
													<div class="row">
														<div class="col-md-4">
															<h6 class="font-weight-normal"><span><i class="fe fe-mail mr-3 mb-2 d-inline-block"></i></span><a href="#" class="text-body"> contact@olevoyages.ma</a></h6>
														</div>
														<div class="col-md-4">
															<h6 class="font-weight-normal"><span><i class="fe fe-phone mr-3 mb-2 d-inline-block"></i></span>0522 991 372</h6>
														</div>
														<div class="col-md-4">
															<h6 class="font-weight-normal"><span><i class="fe fe-link mr-3 d-inline-block"></i></span><a href="#" class="text-secondary">https://olevoyages.ma/</a></h6>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

							
								</div>
							</div>

						</div>
						<!--/Tours And Travels Overview-->

						<!--/date-->

						<!--/Comments-->
		<form id="myform" action="{{route('reservationhotel.store')}}" method="POST">
		@csrf									
						<div class="card">
							<a href="#" class="fs-16 font-weight-semibold2 collapsed card-header bg-transparent" id="headingThree" >
								Rservation
							</a>
								<div>
			<div class=" cover-image sptb sptb-tab py-9">
				<div class="header-text mb-0">
					<div class="container">
						<div class="row">
							<div class="col-xl-12 col-lg-8 col-md-9">
								<div class="search-background p-6  br-7" style="background-color: #F19321">
							
									<div class="form row">
										<div class="form-group col-xl-6 col-lg-6 col-md-6">
											<label for="">Date debut :</label>
											<input id="datedebut" name="datedebut" class="form-control fc-datepicker border-right border-left" placeholder="Date debut" type="text">
										</div>
										<div class="form-group col-xl-6 col-lg-6 col-md-6">
										<label for="">Date Fin :</label>
											<input id="datefin"  name="datefin" class="form-control fc-datepicker border-right border-left" placeholder="Date fin" type="text">
										</div>
									
										<div class="form-group col-xl-6 col-lg-6 col-md-6">
										<label for="">Adulte :</label>
											<select required name="nb_adulte" class="form-control select2-show-search border-bottom-0 w-100" data-placeholder="Adulte">
													<option value="1">1</option>
													<option value="2">2</option>
													<option value="3">3</option>
													<option value="4">4</option>
													<option value="5">5</option>
													<option value="6">6</option>
													<option value="7">7</option>
													<option value="8">8</option>
													<option value="9">9</option>
													<option value="10">10</option>
													<option value="11">11</option>
													<option value="12">12</option>
												</optgroup>
											</select>
										</div>
										<div class="form-group col-xl-6 col-lg-6 col-md-6">
										<label for="">Anfant :</label>
											<select name="nb_enfant" class="form-control select2-show-search border-bottom-0 w-100" data-placeholder="Enfant">
													<option value="0">0</option>
													<option value="1">1</option>
													<option value="2">2</option>
													<option value="3">3</option>
													<option value="4">4</option>
													<option value="5">5</option>
													<option value="6">6</option>
													<option value="7">7</option>
													<option value="8">8</option>
													<option value="9">9</option>
													<option value="10">10</option>
													<option value="11">11</option>
													<option value="12">12</option>
												</optgroup>
											</select>
										</div>
										<div class="form-group col-xl-6 col-lg-6 col-md-6">
										<label for="">Chamber :</label>
											<select name="nb_chamber" class="form-control select2-show-search border-bottom-0 w-100" data-placeholder="Select">
											
												<optgroup label="Chamber">
												
													<option value="1">1</option>
													<option value="2">2</option>
													<option value="3">3</option>
													<option value="4">4</option>
													<option value="5">5</option>
													<option value="6">6</option>
													<option value="7">7</option>
													<option value="8">8</option>
													<option value="9">9</option>
													<option value="10">10</option>
													<option value="11">11</option>
													<option value="12">12</option>
												</optgroup>
											</select>
										</div>
										
									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div><!-- /header-text -->
			</div>
		</div>
						</div>


						<div class="card">
							<div class="card-header">
								<h3 class="card-title">Payments</h3>
							</div>
							<div class="card-body">
								<div class="tab-content card-body border mb-0 b-0">
									<div class="panel panel-secondary">
										<div class=" tab-menu-heading border-0 pl-0 pr-0 pt-0">
											<div class="tabs-menu1 ">
												<!-- Tabs -->
												<ul class="nav panel-tabs">
														<li><a href="#tab0"  data-toggle="tab">Sur la gence</a></li>
													<?php foreach ($payment as $key => $value): ?>
														<li><a href="#tab{{$value->id}}"  data-toggle="tab">{{$value->nom}}</a></li>

													<?php endforeach; ?>

												</ul>
											</div>
										</div>
										<div class="panel-body tabs-menu-body pl-0 pr-0 border-0">
											<div class="tab-content">
												<div class="tab-pane active " id="tab0">


													<div class="form-group">
														<label class="form-label">Banque</label>
														<input type="text" value="sur la gence" disabled class="form-control" id="name1" placeholder="First Name">
													</div>
													<div class="form-group">
														<p>
	 	                         <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3323.7734467021664!2d-7.6376321853137155!3d33.58523104964403!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda7d2eaf0cf5559%3A0xdf52351e287b21eb!2sOle%20Voyages!5e0!3m2!1sfr!2sma!4v1620254309371!5m2!1sfr!2sma" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
	 	                       </p>
													</div>
													<div class="row">
														<div class="col-lg-12">
														<div class="checkbox checkbox-info">
																<label class="custom-control mt-4">
																	<input type="radio"  name="Payments" value="sur la gence" class="custom-control-input Payments" />
																	<span class="custom-control-label text-dark pl-2">sur la gence</span>
																</label>
															</div>
														</div>
													</div>
												</div>
											<?php foreach ($payment as $key => $value): ?>
												<div class="tab-pane" id="tab{{$value->id}}">
													<div class="form-group">
														<label class="form-label">Banque</label>
														<input type="text" value="{{$value->nom}}"  disabled class="form-control" id="name1" placeholder="First Name">
													</div>
													<div class="form-group">
														<label class="form-label">RIB</label>
														<div class="input-group">
															<input type="text" value="{{$value->rib}}" disabled class="form-control" placeholder="Search for...">
															<span class="input-group-append">
																<button disabled class="btn btn-primary" type="button"><i class="fa fa-cc-visa"></i> &nbsp; <i class="fa fa-cc-amex"></i> &nbsp;
																<i class="fa fa-cc-mastercard"></i></button>
															</span>
														</div>
													</div>
													<div class="row">
														<div class="col-lg-12">
														<div class="checkbox checkbox-info">
																<label class="custom-control mt-4">
																	<input type="radio"  name="Payments" value="{{$value->nom}}" class="custom-control-input Payments" />
																	<span class="custom-control-label text-dark pl-2">sur la gence</span>
																</label>
															</div>
														</div>
													</div>
												</div>

                                           <?php endforeach; ?>

											</div>
										</div>

									</div>

								</div>

							</div>
								<div class="col-xl-12 col-lg-12 col-md-12 mb-0">
											<button  type="button" id="btn" onClick="Reservé()"  class="btn btn-lg btn-block btn-secondary">Réservé</button>
										</div>
						</div>
						<input type="hidden" name="idhotel" value="{{$hotel->id}}">
						</form>
					</div>



					<!--Side Content-->
					<div class="col-xl-4 col-lg-4 col-md-12">
						<div class="card overflow-hidden">
							<div class="card-header">

							</div>
							<div class="card-body item-user">
								<div class="profile-details">
									<div class="profile-pic mb-0 mx-5">
										<img src="../../assets/images/other/logo.png" class="brround w-150 h-150" alt="user">
									</div>
								</div>
								<div class="text-center mt-2">
									<a href="userprofile.html" class="text-dark text-center"><h4 class="mt-0 mb-1 font-weight-semibold2">Ole voyages</h4></a>
									<span class="text-muted mt-1"> <b>{{$hotel->nom}}</b></span>
								
								</div>
							</div>
							<div class="profile-user-tabs">
								<div class="tab-menu-heading border-0 p-0">
									<div class="tabs-menu1">
										<ul class="nav">
											<li class=""><a href="#tab-contact" class="active" style="width:200%" data-toggle="tab">Informations</a></li>

										</ul>
									</div>
								</div>
							</div>
							<div class="tab-content border-0 bg-white">
								<div class="tab-pane active" id="tab-contact">
									<div class="card-body item-user">
										<h4 class="mb-4">Info</h4>
										<div>
											<h6><span class="font-weight-semibold"><i class="fa fa-map mr-3 mb-2"></i></span><b   style="color:#f19321" >{{$hotel->prix}} DH</b> pour <b   style="color:#f19321">{{$hotel->par}}</b>
											({{$hotel->Jour}} jour/{{$hotel->Nuit}} nuit)
											
											</h6>
											@if($hotel->jusqua)
											<h6><span class="font-weight-semibold"><i class="fa fa-envelope mr-3 mb-2"></i></span><b>- Promotion valable jusqu'au <b style="color:#f19321">{{$hotel->jusqua}}</b></b></h6>
											@else
												<h6><span class="font-weight-semibold"><i class="fa fa-envelope mr-3 mb-2"></i></span><b>- Promotion  <b style="color:#f19321">Limitées</b></b></h6>
												@endif
											
										
										</div>
											<div  class="text-dark text-center font-weight-normal mb-0 mt-4 hotel-features ">
											    <ul>
								
											        	<?php foreach ($hotel->includeds as $key => $value): ?>
											       	<h6><span class="font-weight-semibold">-</span><b>{{$value->nom}}</b></h6>
											       		<?php endforeach; ?>
											         
											    </div>
										<div  class="text-dark text-center font-weight-normal mb-0 mt-4 hotel-features ">
        																		<a class="" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="Get Directions"><i class="fa fa-map-signs d-inline-block text-warning"></i></a>
        																		<a class="" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="{{$hotel->classement}} Star Hotel"><i class="fa fa-h-square d-inline-block text-secondary"></i></a>
        																		<a class="" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="Wifi"><i class="fa fa-wifi d-inline-block text-success"></i></a>
        																		<a class="" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="Douche Salle de bain"><i class="fa fa-shower d-inline-block text-info"></i></a>
        																		<a class="" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="Food"><i class="fa fa-cutlery d-inline-block text-blue"></i></a>
        																		
        																	</div>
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
							<div class="card-body">
								<h4 class="font-weight-semibold2">Besoin d'aide pour des détails?</h4>
								<div class="support-service bg-light br-5 mt-4">
									<i class="fa fa-phone bg-primary text-white"></i>
									<h6 class="text-default font-weight-bold mt-1"><a href="tel:05222364655"> +212 0522 236 4655</a></h6>
									<p class="text-default mb-0 fs-12">Free Support!</p>
								</div>
							</div>
						</div>



					</div>
					<!--/Side Content-->
				</div>
			</div>
		</section>


		@include('html.footer',['categories'=>App\Categorie::all()])
		<!-- Modal Popup -->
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
		<!-- Modal Popup -->

		<!-- Back to top -->
		<a href="#top" id="back-to-top" ><i class="fe fe-arrow-up"></i></a>

		<!-- JQuery js-->
		<script src="../../assets/js/jquery-3.5.1.min.js"></script>

		<!-- Bootstrap js -->
		<script src="../../assets/plugins/bootstrap/js/popper.min.js"></script>
		<script src="../../assets/plugins/bootstrap/js/bootstrap.bundle.js"></script>

		<!--JQuery Sparkline Js-->
		<script src="../../assets/js/jquery.sparkline.min.js"></script>

		<!-- Circle Progress Js-->
		<script src="../../assets/js/circle-progress.min.js"></script>

		<!-- Selectize Js-->
		<script src="../../assets/js/selectize.min.js"></script>

		<!-- Jquery-bar-rating Js-->
		<script src="../../assets/plugins/jquery-bar-rating/jquery.barrating.js"></script>
		<script src="../../assets/plugins/jquery-bar-rating/js/rating.js"></script>

		<!--Owl Carousel js -->
		<script src="../../assets/plugins/owl-carousel/owl.carousel.js"></script>
		<script src="../../assets/js/owl-carousel.js"></script>

		<!--Horizontal Menu-->
		<script src="../../assets/plugins/horizontal/horizontal-menu/horizontal.js"></script>

		<!--JQuery TouchSwipe js-->
		<script src="../../assets/js/jquery.touchSwipe.min.js"></script>
		<!-- Cookie js -->
		<script src="../../assets/plugins/cookie/jquery.ihavecookies.js"></script>
		<script src="../../assets/plugins/cookie/cookie.js"></script>

		<!--Auto Complete js -->
		<script src="../../assets/plugins/autocomplete/jquery.autocomplete.js"></script>
		<script src="../../assets/plugins/autocomplete/autocomplete.js"></script>

		<!--Internal :::  Counters -->
		<script src="../../assets/plugins/counters/counterup.min.js"></script>
		<script src="../../assets/plugins/counters/waypoints.min.js"></script>
		<script src="../../assets/plugins/counters/numeric-counter.js"></script>

		<!-- Internal :::   Jquery flexdatalist js -->
		<script src="../../assets/plugins/jquery.flexdatalist/jquery.flexdatalist.js"></script>
		<script src="../../assets/plugins/jquery.flexdatalist/data-list.js"></script>

		<!-- Internal :::   Datepicker js -->
		<script src="../../assets/plugins/date-picker/jquery-ui.js"></script>

		<!-- Internal :::   Datepicker js -->
		<script src="../../assets/js/date-picker.js"></script>

		<!-- sticky Js-->
		<script src="../../assets/js/sticky.js"></script>

		<!-- Internal :::   Vertical scroll bar Js-->
		<script src="../../assets/plugins/vertical-scroll/jquery.bootstrap.newsbox.js"></script>
		<script src="../../assets/plugins/vertical-scroll/vertical-scroll.js"></script>

		<!-- Internal :::   JQVMap -->
		<script src="../../assets/plugins/jqvmap/jquery.vmap.js"></script>
		<script src="../../assets/plugins/jqvmap/maps/jquery.vmap.world.js"></script>
		<script src="../../assets/plugins/jqvmap/jquery.vmap.sampledata.js"></script>
		<script src="../../assets/js/jqvmap.js"></script>

		<!-- Internal :::   Showmore Js-->
		<script src="../../assets/js/jquery.showmore.js"></script>
		<script src="../../assets/js/showmore.js"></script>

		<!-- Internal :::    Swipe Js-->
		<script src="../../assets/js/swipe.js"></script>

		<!-- Scripts Js-->
		<script src="../../assets/js/scripts.js"></script>

		<!-- Custom Js-->
		<script src="../../assets/js/custom.js"></script>
		<link
  rel="stylesheet" type="text/css"
  href="//cdn.jsdelivr.net/gh/loadingio/ldbutton@v1.0.1/dist/ldbtn.min.css"
/>
		<script type="text/javascript">
				function Reservé(){

				var db=	document.getElementById('datedebut').value;
				var df=document.getElementById('datefin').value;
				if(db && df)
				{

                     document.getElementById('btn').classList.add('btn-loading');
					setTimeout(function(){ document.getElementById("myform").submit() }, 3000);

						
				}else{

					alert('Le champs est obligatoire.')

				}
			}

		</script>



    @endsection

