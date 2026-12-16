<style>
			.cat{
				font-size: 16px;
    			font-weight: 600;
    		
        color: #1a2b48
			}
			.fher{
				padding-top: 12px;
			}
			.top-bar.app-header-background .top-bar-right .custom li{
				padding-top: 12px;

			}
			li {
				border: none !important;
			}
			.sans{
				border: none !important;
			}

	@media (max-width: 900px) {
  
	#tablepc {
		display:none;
	}
#tablepc2 {
		display:block !important;
                   width: 250%;

	}
}
			
		</style>

		<div id="global-loader" class="bg-primary">
			<div class="loader-svg-img">
				<img src="assets/images/brand/2.png" class="" alt="">
				<div class="flight-icon"><i class="fa fa-plane"></i></div>
			</div>
		</div>
		<!--/Loader-->

		<!--Horizontal Section-->
		<div class="header-main header-style03">
			<div class="top-bar app-header-background app-header-background2">
				<div class="container">
					<div class="row">
						<div class="col-xl-8 col-lg-8 col-sm-4 col-7">
							<div class="top-bar-left d-flex">
								<div class="clearfix">
								<ul class="socials">
										<li>
											<a class="social-icon text-white" href="https://web.facebook.com/Olevoyages.ma"><i class="fa fa-facebook text-white fher"></i></a>
										</li>
										<li>
											<a class="social-icon text-white" href="https://www.instagram.com/olevoyages.ma/?hl=fr"><i class="fa fa-instagram text-white fher"></i></a>
										</li>
										<li  class="text-center">
											<img id="tablepc" style="margin-left:200%"  src="{{asset('olevoyage/public/images/coolor.png')}}"	/>
							
							
										</li>
<li  class="text-center">
											<img id="tablepc2" style="display:none"   src="{{asset('olevoyage/public/images/coolor.png')}}"	/>
							
							
										</li>
										
									</ul>
								</div>

							</div>
						</div>
						<div class="col-xl-4 col-lg-4 col-sm-8 col-5 sans">
							<div class="top-bar-right">
								<ul class="custom sans">
									  @guest

										<li>
											<a href="{{route('login')}}" class="text-white"><i class="fa fa-sign-in mr-1 text-white fher"></i> <span>Connexion</span></a>
										</li>
										      @if (Route::has('register'))
									<li>
										<a href="{{route('register')}}" class="text-white"><i class="fa fa-user mr-1 text-white fher"></i> <span>S'inscrire</span></a>
									</li>
									@endif
									      @else

									<li class="dropdown">
										<a href="#" class="text-white" data-toggle="dropdown"><i class="fa fa-home mr-1 text-white"></i><span>{{ Auth::user()->name }}</span><i class="fa fa-angle-down ml-1 header-dropdown-icon"></i></a>
										<div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
											<a href="/profil" class="dropdown-item">
												<i class="dropdown-icon icon icon-user"></i>  Mon Profil
											</a>
											@if(Auth::user()->role=='admin' || Auth::user()->role=='manager')
											<a href="/home" class="dropdown-item">
												<i class="dropdown-icon icon icon-home"></i> Dashbord
											</a>
											@endif
											
											<a class="dropdown-item" href="{{route('logout')}}">
												<i class="dropdown-icon icon icon-power"></i> déconnecter
											</a>
										</div>
									</li>
									  @endguest
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Mobile Header -->
			<div class="sticky">
				<div class="horizontal-header clearfix ">
					<div class="container ">
						<a id="horizontal-navtoggle" class="animated-arrow"><span></span></a>
						<span class="smllogo "><a href="/"><img src="{{asset('assets/images/brand/logo.png')}}" alt=""></a></span>
					
					</div>
				</div>
			</div>
			<!-- /Mobile Header -->

			<div class="horizontal-main  bg-dark-transparent clearfix py-lg-3">
				<div class="horizontal-mainwrapper container clearfix">
					<div class="desktoplogo ">
						<a href="/"><img src="{{asset('assets/images/brand/logo.png')}}" alt=""></a>
					</div>
					<div class="desktoplogo-1  ">
						<a href="/"><img src="{{asset('assets/images/brand/logo.png')}}" alt=""></a>
					</div>
					<!--Nav-->
					<nav style="text-align: center;" class="horizontalMenu clearfix d-md-flex">
						<ul class="horizontalMenu-list">
						<li class="cat"><a href="#">Voyages en groupe <span class="fa fa-caret-down m-0"></span></a>
								<ul class="sub-menu">
									@foreach($pays as $value)
									<li><a href="{{route('listsejour',['nom'=>$value->nom])}}">{{$value->nom}}</a></li>
									
									@endforeach
								
								
								</ul>
							</li>
							<li class="cat"><a href="#">Packs à la carte <span class="fa fa-caret-down m-0"></span></a>
							<ul class="sub-menu">
								@foreach($pays as $value)
								
									<li><a href="{{route('voyagesalacarte',['nom'=>$value->nom])}}">{{$value->nom}}</a></li>
									
									@endforeach
									
								</ul>
							</li>
							<li class="cat"><a href="#">Hotels <span class="fa fa-caret-down m-0"></span></a>
								<ul class="sub-menu">
									
<li><a href="{{route('listsejourparhotel',['maroc'])}}">Maroc</a></li>
<li><a href="{{route('listsejourparhotel',['Dans le Monde'])}}">Dans le Monde</a></li>
									
								</ul>
							</li>

							<li class="cat"><a href="{{route('listsejourparcategorie',['Croisière'])}}">Croisière </a>
                                                        <li class="cat"><a href="{{route('listsejourparcategorie',['Sansvisa'])}}">Voyages Sans Visa</a>
							
							</li>
							<li class="cat"><a href="/contact"> Contact</a></li>

						</ul>
					</nav>
					<!--Nav-->
				</div>
				<div class="body-progress-container">
					<div class="progress-bar progress-bar-striped progress-bar-animated bg-success" id="myBar"></div>
				</div>
			</div>
		</div>




        <section style="padding:20px" class="bannerimg cover-image bg-background3" data-image-src="../../assets/images/banners/slide-banner.jpg">
			<div class="header-text mb-0">
				<div class="container">
					<div class="row text-white">
						<div class="col"><h1 class="">{{$nom}}</h1></div>
						<div class="col col-auto">
							<ol class="breadcrumb text-center">
								<li class="breadcrumb-item"><a href="/">Accueil</a></li>

								<li class="breadcrumb-item active text-white" aria-current="page">{{$urlnom}}</li>
							</ol>
						</div>
					</div>
				</div>
			</div>
		</section>





		<!--Section-->

		<!--Footer Section-->
	