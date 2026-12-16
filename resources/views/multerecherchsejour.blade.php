    
@extends('html.html')
@section('content')

		<!-- Bootstrap Css -->
		<link href="../../assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" />

		<!-- Style Css -->
		<link href="../../assets/css/style.css" rel="stylesheet" />

		<!-- Icons Css -->
		<link href="../../assets/css/icons.css" rel="stylesheet"/>

		<!-- Jquery-bar-rating css-->
		<link rel="stylesheet" href="../../assets/plugins/jquery-bar-rating/dist/themes/fontawesome-stars.css">

		<!-- Auto Complete css -->
		<link href="../../assets/plugins/autocomplete/jquery.autocomplete.css" rel="stylesheet">

		<!--wickedpicker css-->
		<link href="../../assets/plugins/wildtime/wickedpicker.min.css" rel="stylesheet">

		<!-- jquery ui RangeSlider -->
		<link href="../../assets/plugins/jquery-uislider/jquery-ui.css" rel="stylesheet">

		<!-- Color-Skins -->
		<link id="theme" href="../../assets/color-skins/color.css"  rel="stylesheet"/>
@include('html.header',['nom'=>"List",'urlnom'=>'list','pays'=>App\Pays::all()])

<!--Add listing-->
  <section class="sptb">
    <div class="container">
      <div class="row">
      <div class="col-xl-3 col-lg-4 col-md-5">
      <form id="myform" action="{{route('multerecherch')}}">
      @csrf
													<div class="card mb-0">
														<div class="card-header">
															<h3 class="card-title"><i class="fe fe-sliders"></i> Filters</h3>
														</div>
														<div class="card-body pb-0">
															<h5 class="font-weight-semibold2 mb-3">Les Catégories</h5>
															<div class="">
																<div class="filter-product-checkboxs">
                                @foreach($categoriess as $value)
																	<label class="custom-control custom-checkbox mb-3">
                                
																		<input type="checkbox" name="cate" value="{{$value->id}}" {{$value->id==$categories->id ?'checked' : ''}}   class="custom-control-input"  >
																		<span class="custom-control-label">
																			<a  class="text-dark">{{$value->nom}}<span class="label label-light float-right">14</span></a>
																		</span>
																	</label>
                                  @endforeach
															
																
						
																</div>
															</div>
														</div>
														
														<div class="card-body border-top-0 pb-2">
															<h5 class="font-weight-semibold2 mb-3">Prix</h5>
															<input type="text"  id="price" class="h6">
                              <div id="mySlider"></div>
                              <input type="hidden" name="val1" id="val1">
                              <input type="hidden" name="val2" id="val2">
														</div>
                                                        <br>
                                                        <br>
														<div class="card-body border-top-0 pt-0">
															<button type="submit" class="btn btn-secondary btn-block" href="#">Apply FIlter</button>
														</div>
													</div>
                          </form>
												</div>
        <div class="col-xl-9 col-lg-9 col-md-7">
          <!--Add lists-->
          <div class=" mb-lg-0">
            <div class="">
              <div class="item2-gl ">
                <div  class="">
                  <div  class="bg-white p-5 item2-gl-nav d-flex">
                  <h3 class="heading-style text-secondary">{{$categories->nom}}</h3>
                    <ul class="nav item2-gl-menu ml-auto mt-1">
                      <li class=""><a href="#tab-11" class="active show" data-toggle="tab" title="List style"><i class="fe fe-list"></i></a></li>
                      <li><a href="#tab-12" data-toggle="tab" class="" title="Grid"><i class="fe fe-grid"></i></a></li>
                    </ul>
                  </div>
                </div>
                <div class="tab-content">
                  <div class="tab-pane active" id="tab-11">
                    <div class="row">
                      <?php foreach ($sejours as $key => $value): ?>
                      <div class="col-xl-12 col-lg-6 col-md-12">
                        <div class="card overflow-hidden">
                          <div class="d-xl-flex ieh-100">
                            <div class="item-card9-img w-100">
                              <div id="image-slider1" class="carousel" data-ride="carousel">
                                <div class="carousel-inner">
                                  <div class="carousel-item active">

                                    <img src="{{asset("olevoyage/public/images/$value->bannerimage")}}" alt="img" class="cover-image">
                                  </div>

                                </div>

                              </div>

                            </div>
                            <div class="card border-0 mb-0 br-0">
                              <div class="card-body">
                                <div class="item-card9">
                                  <div class="d-sm-flex">
                                    <div class="">
                                      <div class="star-ratings start-ratings-main clearfix d-flex">
                                        <div class="stars stars-example-fontawesome stars-example-fontawesome-sm mr-2">
                                          <select class="example-fontawesome" name="rating" autocomplete="off">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4" selected>4</option>
                                            <option value="5">5</option>
                                          </select>
                                        </div> <a class="fs-13 leading-tight mt-1" href="#">Superb</a>
                                      </div>
                                      <a href="{{route('detail',['nom'=>$value->titre_url])}}" class="text-dark"><h4 class="font-weight-semibold2 mt-0 mb-0 leading-normal">{{$value->titre}}</h4></a>
                                    </div>
                                    <div class="ml-auto"><b class="text-secondary fs-30 leading-tight">{{$value->prix}} DH</b></div>
                                  </div>
                                </div>
                              </div>
                              <div class="card-body">
                                <div class="item-card2-desc">
                                  <a href="#" class="mt-1 mb-0 mr-3 pr-3 border-right text-dark"><i class="fe fe-map-pin mr-1 d-inline-block"></i>{{$value->ville->nom}}</a>
                                  <a href="#" class="mt-1 mb-0 mr-3 pr-3 border-right text-dark"><i class="fe fe-clock mr-1 d-inline-block"></i> {{$value->jour}}</a>
                                  <a href="#" class="mt-1 mb-0 mr-3 text-dark"><i class="fe fe-users mr-1 d-inline-block"></i> {{$value->mixperssone}} Personne</a>
                                </div>
                                <p class="fs-14 mt-4 leading-normal">{{$value->description}}</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                                <?php endforeach; ?>

                    </div>
                  </div>
                  <div class="tab-pane" id="tab-12">
                    <div class="row">
                        <?php foreach ($categories->sejours as $key => $value): ?>
                      <div class="col-lg-6 col-md-6">
                        <div class="card overflow-hidden">
                          <div class="ieh-100">
                            <div class="item-card9-img w-100">
                              <div class="item-card9-imgs">
                                <img src="{{asset("images/$value->bannerimage")}}" alt="img" class="cover-image">
                              </div>

                            </div>
                            <div class="card border-0 mb-0 br-0">
                              <div class="card-body">
                                <div class="item-card9">
                                  <div class="d-sm-flex">
                                    <div class="">
                                      <div class="star-ratings start-ratings-main clearfix d-flex">
                                        <div class="stars stars-example-fontawesome stars-example-fontawesome-sm mr-2">
                                          <select class="example-fontawesome" name="rating" autocomplete="off">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4" selected>4</option>
                                            <option value="5">5</option>
                                          </select>
                                        </div> <a class="fs-13 leading-tight mt-1" href="#">Great Tour</a>
                                      </div>
                                      <a href="{{route('detail',['nom'=>$value->titre_url])}}"class="text-dark"><h4 class="font-weight-semibold2 mt-0 mb-0 leading-normal">{{$value->titre}}</h4></a>
                                    </div>
                                    <div class="ml-auto"><b class="text-secondary fs-30 leading-tight">{{$value->prix}} DH</b></div>
                                  </div>
                                </div>
                              </div>
                              <div class="card-body">
                                <div class="item-card2-desc">
                                  <a href="#" class="mt-1 mb-0 mr-3 pr-3 border-right text-dark"><i class="fe fe-map-pin mr-1 d-inline-block"></i>{{$value->ville->nom}}</a>
                                  <a href="#" class="mt-1 mb-0 mr-3 pr-3 border-right text-dark"><i class="fe fe-clock mr-1 d-inline-block"></i> {{$value->jour}} Jour</a>
                                  <a href="#" class="mt-1 mb-0 mr-3 text-dark"><i class="fe fe-users mr-1 d-inline-block"></i> {{$value->mixperssone}} Personne</a>
                                </div>
                              </div>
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
          </div>
          <!--/Add lists-->
        </div>
      </div>
    </div>
  </section>
  <!--/Add Listings-->

@include('html.footer',['categories'=>App\Categorie::all()])

		<!-- Back to top -->
		<a href="#top" id="back-to-top" ><i class="fe fe-arrow-up"></i></a>

		<!-- JQuery js-->
		<script src="assets/js/jquery-3.5.1.min.js"></script>
    <script>
    function recherche(){
      document.getElementById('myform').submit();
    }
    </script>

	

@endsection
