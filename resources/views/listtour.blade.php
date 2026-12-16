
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
                  
                  <div class="tab-pane active" id="tab-12">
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

@if($value->categorie_id==6)
				  <b> à partir</b>
@endif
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
