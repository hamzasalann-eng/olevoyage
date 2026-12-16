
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
    
        <div class="col-xl-12 col-lg-12 col-md-12">
          <!--Add lists-->
          <div class=" mb-lg-0">
            <div class="">
              <div class="item2-gl ">
                
                <div class="tab-content">
                  <div class="tab-pane active" id="tab-11">
                    <div class="row">
                      <?php foreach ($sejours as $key => $value): ?>
                         <div class="col-xl-4 col-lg-4 col-md-6">
		 <div style="height:250px;" class="card cover-image  place-tour-card place-tour-card2 overflow-hidden" style="background: url(&quot;../../assets/images/thumbnails/thumb1.jpg&quot;) center center;">
                     <img style="height:250px;" src="{{asset("public/images/$value->bannerimage")}}"alt="img">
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

                                <?php endforeach; ?>

                    </div>
                  </div>
                  @if($sejours->count()>0)
                  <div class="tab-pane" id="tab-12">
                    <div class="row">
                      
                        <?php foreach ($sejours as $key => $value): ?>
                      <div class="col-lg-6 col-md-6">
                        <div class="card overflow-hidden">
                          <div class="ieh-100">
                            <div class="item-card9-img w-100">
                              <div class="item-card9-imgs">
                				<img  style="height:300px" src="{{asset("public/images/$value->bannerimage")}}" alt="img" class="cover-image">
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
                                      <a href="{{route('detail',['nom'=>$value->id])}}"class="text-dark"><h4 class="font-weight-semibold2 mt-0 mb-0 leading-normal">{{$value->titre}}</h4></a>
                                      <div class="ml-auto"><b class="text-secondary fs-30 leading-tight">{{$value->prix}} DH</b></div>
                                    </div>
                                    
                                  </div>
                                </div>
                              </div>
                              <div class="card-body">
                                <div class="item-card2-desc">
                                  <a href="#" class="mt-1 mb-0 mr-3 pr-3 border-right text-dark"><i class="fe fe-map-pin mr-1 d-inline-block"></i>{{$value->ville->nom}}</a>
                                  <a href="#" class="mt-1 mb-0 mr-3 pr-3 border-right text-dark"><i class="fe fe-clock mr-1 d-inline-block"></i> {{$value->jour}} Jour</a>
                                 @if($value->titre=="L'Escale Appart-hôtel MARINA SMIR")

				<a href="#" class="mt-1 mb-0 mr-3 text-dark"><i class="fe fe-users mr-1 d-inline-block"></i> {{$value->mixperssone}} Appartement</a>
                                 @else
                               <a href="#" class="mt-1 mb-0 mr-3 text-dark"><i class="fe fe-users mr-1 d-inline-block"></i> {{$value->mixperssone}} Personne</a>
                                 @endif
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <?php endforeach; ?>
                     
                    </div>
                  </div>
                   @else
                      <h3 style="font-family: 'Exo';text-align: center"  style="color:red">Pour le moment, les séjours de cette catégorie n'existe pas </h3>

                      @endif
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
