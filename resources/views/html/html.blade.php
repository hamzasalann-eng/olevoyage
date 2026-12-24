<!doctype html>
<html lang="fr" dir="ltr">
	<head>
		<!-- META DATA -->
	<!-- META DATA -->
		<meta charset="UTF-8">
		<meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
@include('html.seo')
			   <!-- facebook pixel -->
		<meta name="facebook-domain-verification" content="hjmwheyhwbi2l0e1gehsetyjkghtvh" />

		<meta name="author" content="Agence de voyages Casablanca">
        <link rel="shortcut icon" type="image/x-icon" href="/assets/images/brand/logoolenew.jpeg">


		{{-- osm code  --}}


		<link rel="shortcut icon" type="image/x-icon" href="/assets/images/brand/logoolenew.jpeg">


		{{-- osm code end--}}


		

		<!-- Bootstrap Css -->
		<link href="{{asset('assets/plugins/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" />

		<!-- Style Css -->
		<link href="{{asset('assets/css/style.css')}}" rel="stylesheet" />

		<!-- Icons Css -->
		<link href="{{asset('assets/css/icons.css')}}" rel="stylesheet"/>

		<!-- Jquery-bar-rating css-->
		<link rel="stylesheet" href="{{asset('assets/plugins/jquery-bar-rating/dist/themes/fontawesome-stars.css')}}">

		<!-- Auto Complete css -->
		<link href="{{asset('assets/plugins/autocomplete/jquery.autocomplete.css')}}" rel="stylesheet">

		<!-- Color-Skins -->
		<link id="theme" href="{{asset('assets/color-skins/color.css')}}"  rel="stylesheet"/>
			<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
  />
  <link href='https://fonts.googleapis.com/css?family=Exo' rel='stylesheet'>


        
        

	</head>
	<body >
    @yield ('content')

@include('html.mesure')
<!--Footer Section-->

		<!-- Back to top -->
		<a href="#top" id="back-to-top" ><i class="fe fe-arrow-up"></i></a>

		<!-- JQuery js-->
		<script src="{{asset('assets/js/jquery-3.5.1.min.js')}}"></script>

		<!-- Bootstrap js -->
		<script src="{{asset('assets/plugins/bootstrap/js/popper.min.js')}}"></script>
		<script src="{{asset('assets/plugins/bootstrap/js/bootstrap.bundle.js')}}"></script>

		<!--JQuery Sparkline Js-->
		<script src="{{asset('assets/js/jquery.sparkline.min.js')}}"></script>

		<!-- Circle Progress Js-->
		<script src="{{asset('assets/js/circle-progress.min.js')}}"></script>

		<!-- Selectize Js-->
		<script src="{{asset('assets/js/selectize.min.js')}}"></script>

		<!-- Jquery-bar-rating Js-->
		<script src="{{asset('assets/plugins/jquery-bar-rating/jquery.barrating.js')}}"></script>
		<script src="{{asset('assets/plugins/jquery-bar-rating/js/rating.js')}}"></script>

		<!--Owl Carousel js -->
		<script src="{{asset('assets/plugins/owl-carousel/owl.carousel.js')}}"></script>
		<script src="{{asset('assets/js/owl-carousel.js')}}"></script>

		<!--Horizontal Menu-->
		<script src="{{asset('assets/plugins/horizontal/horizontal-menu/horizontal.js')}}"></script>

		<!--Internal :::  Counters -->
		<script src="{{asset('assets/plugins/counters/counterup.min.js')}}"></script>
		<script src="{{asset('assets/plugins/counters/waypoints.min.js')}}"></script>
		<script src="{{asset('assets/plugins/counters/numeric-counter.js')}}"></script>

		<!--JQuery TouchSwipe js
		<script src=".{{asset('assets/js/jquery.touchSwipe.min.js')}}"></script>-->

		<!--Select2 js -->
		<script src="{{asset('assets/plugins/select2/select2.full.min.js')}}"></script>
		<script src="{{asset('assets/js/select2.js')}}"></script>


		<!--Auto Complete js -->
		<script src="{{asset('assets/plugins/autocomplete/jquery.autocomplete.js')}}"></script>
		<script src="{{asset('assets/plugins/autocomplete/autocomplete.js')}}"></script>

		<!-- Internal :::   Ion.RangeSlider -->
		<script src="{{asset('assets/plugins/jquery-uislider/jquery-ui.js')}}"></script>
		<script src="{{asset('assets/js/price-range.js')}}"></script>

		<!-- sticky Js-->
		<script src="{{asset('assets/js/sticky.js')}}"></script>

		<!-- Internal :::    Swipe Js-->
		<script src="{{asset('assets/js/swipe.js')}}"></script>

		<!-- Scripts Js-->
		<script src="{{asset('assets/js/scripts.js')}}"></script>

		<!-- Internal :::    Swipe Js-->
		<script src="{{asset('assets/js/jquery.showmore.js')}}"></script>
		<script src="{{asset('assets/js/showmore.js')}}"></script>

		<!-- Custom Js-->
		<script src="{{asset('assets/js/custom.js')}}"></script>
			<!-- Internal :::   Datepicker js -->
		<script src="{{asset('assets/js/date-picker.js')}}"></script>
		<!-- Internal :::   Datepicker js -->
		<script src="{{asset('assets/plugins/date-picker/jquery-ui.js')}}"></script>


		


<a aria-label="Contacter Olé Voyages sur WhatsApp" href="https://wa.me/212661924816?text=Bonjour%2C%20je%20souhaite%20des%20informations"
style="position:fixed;bottom:calc(76px + env(safe-area-inset-bottom, 0px));left:20px;z-index:1031;border-radius:50%;background:#128c51;color:white;display:grid;place-items:center;width:56px;height:56px;font-size:32px;box-shadow:0 3px 10px #0003"><i class="fa fa-whatsapp"></i></a>
</body>
</html>

