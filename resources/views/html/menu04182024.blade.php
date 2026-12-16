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
			#top-bar{
				display:  block;
			}


 


 


	@media (max-width: 900px) {
  
	#tablepc {
		display:none;
	}
#tablepc2 {
		display:block !important;
                   width: 270%;
                    margin-left:-45%;

margin-top: 10px;

	}
	#top-bar{
				display:  none !important;
			}


/*.imgtele{
				display:  none !important;
			}
*/


#containertopbar{
	margin-left: 30%;
}
}

.top-bar{
	border-bottom: 0px !important}
			
		</style>

		<!--Loader-->
		<div id="global-loader" class="bg-primary">
			<div class="loader-svg-img">
				<img src="assets/images/brand/2.png" class="" alt="">
				<div class="flight-icon"><i class="fa fa-plane"></i></div>
			</div>
		</div>
		
		<!--/Loader-->

		<!--Horizontal Section-->
		<div  class="header-main header-style03">
			<div class="top-bar app-header-background app-header-background2" style="height: 36px !important" 
			>
				<div id="containertopbar" class="container">
					<div class="row">

		 				<div class="col-xl-2 col-lg-2 col-sm-2 ">
<!-- 							<div class="top-bar-left d-flex">
								<div class="clearfix">
									<ul class="socials">
										
										
										<li  class="text-center">
											<img id="tablepc" style="margin-left:200%"  src="{{asset('olevoyage/public/images/coolor.png')}}"	/>
							
							
										</li>
<li  class="text-center">
											<img id="tablepc2" style="display:none"   src="{{asset('olevoyage/public/images/coolor.png')}}"	/>
							
							
										</li>
									</ul>
								</div>


							</div> -->


						</div> 
						<div class="col-xl-8 col-lg-8 col-sm-10 col-5 sans" style="margin-left: 32%;">
							<div class="top-bar-right">
								<ul class="custom sans" >
									  @guest

										<!-- <li>
											<a href="{{route('login')}}" class="text-white"><i class="fa fa-sign-in mr-1 text-white fher"></i> <span>Connexion</span></a>
										</li> -->
										      @if (Route::has('register'))
									<li>
										<a href="/contact" class="pourpc"><i class="fa fa-home mr-1 text-secondary"></i> <span>Agence </span></a>
									</li>
									<li>
										<a href="{{route('login')}}" class="pourpc"><i class="fa fa-user mr-1 text-secondary"></i> <span>Espace Clients </span></a>
									</li>
									<li>
										<a href="{{route('login')}}" class="pourpc"><i class="fa fa-envelope mr-3 fs-12 text-secondary"></i> <span>Newsletter  </span></a>
									</li>
									
									<li>

										<!-- <a  href="tel:0522236465"   class="smllogo"><i class="fa fa-phone mr-3 text-secondary"></i></a> -->
										<a href="tel:0522236465" ><img class="imgtele" src="{{asset('assets/images/brand/126103.png')}}" style="height: 30px;
                                      margin-top: -9px;width: 30px !important">
                                 		 </a>
										
										<a style="font-size: 30px;color: #312d65 !important ; 
									  font-family: revert;
									  font-size: 22px;
									  font-weight: 700;
									  text-align: left;
									  
										" href="tel:0522236465" class="text-white pourpc"> <span> +212 0522 236 465 </span></a>

										
									</li>

								


								  


									@endif
									      @else
									      <li>
										<a href="/contact" class=""><i class="fa fa-home mr-1 text-secondary"></i> <span>Agence </span></a>
									</li>
									<li>
										<a href="{{route('login')}}" class=""><i class="fa fa-user mr-1 text-secondary"></i> <span>Espace Clients </span></a>
									</li>
									<li>
										<a href="{{route('login')}}" class=""><i class="fa fa-envelope mr-3 fs-12 text-secondary"></i> <span>Newsletter  </span></a>
									</li>
									<li>
										<a href="{{route('login')}}" class=""><i class="fa fa-users mr-1 text-secondary"></i> <span> Voyages de groupe </span></a>
									</li>

									<li class="dropdown">
										<a href="#" class="" data-toggle="dropdown"><i class="fa fa-home mr-1 text-white"></i><span>{{ Auth::user()->name }}</span><i class="fa fa-angle-down ml-1 header-dropdown-icon"></i></a>
										<div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
											<a href="/profil" class="dropdown-item">
												<i class="dropdown-icon icon icon-user"></i> Mon Profil
											</a>
											@if(Auth::user()->role=='admin' || Auth::user()->role=='manager')
											<a href="/home" class="dropdown-item">
												<i class="dropdown-icon icon icon-home"></i> Dashbord
											</a>
											@endif
											
											<a class="dropdown-item" href="{{route('logout')}}">
												<i class="dropdown-icon icon icon-power"></i> Deconnecte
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
			<div class="sticky" >
				<div class="horizontal-header clearfix ">
					<div class="container animate__animated animate__bounce">
						<a id="horizontal-navtoggle" class="animated-arrow"><span></span></a>

						<span class="smllogo">
							<a href="/">
							<img src="{{asset('assets/images/brand/logo.png')}}" style=" width:45% !important;" alt=""></a>
							
						</span>
							<!-- <a  href="tel:0522236465" class="smllogo" style="float: inline-end;font-size: 33px"><i class="fa fa-phone mr-3 text-secondary"></i></a>
 -->
						
					
					</div>
				</div>
			</div>
			<!-- /Mobile Header -->

			<div class="horizontal-main  bg-dark-transparent clearfix py-lg-3">
				<div class="horizontal-mainwrapper container clearfix">
					<div class="desktoplogo animate__animated animate__bounce" style="margin-top: -1%;height: 0px">
						<a href="/"><img src="{{asset('assets/images/brand/logo.png')}}"  style="height: 56px" alt=""></a>
					</div>
					<div class="desktoplogo-1 animate__animated animate__bounce">
						<a href="/"><img src="{{asset('assets/images/brand/logo.png')}}" style="height: 57px;"   alt=""></a>
					</div>
					<!--Nav-->
					<nav style="text-align: center;" class="horizontalMenu clearfix d-md-flex">
						<ul class="horizontalMenu-list">
						<li class="cat "><a  href="#">Nos Bons Plans<span class="fa fa-caret-down m-0"></span></a>
								<ul class="sub-menu">
									@foreach($pays as $value)
									<li><a href="{{route('listsejour',['nom'=>$value->nom])}}">{{$value->nom}}</a></li>
									
									@endforeach
								
								
								</ul>
							</li>
							<li class="cat "><a  href="#">Packs à la carte <span class="fa fa-caret-down m-0"></span></a>
							<ul class="sub-menu">
								@foreach($pays as $value)
								
									<li><a href="{{route('voyagesalacarte',['nom'=>$value->nom])}}">{{$value->nom}}</a></li>
									
									@endforeach
									
								</ul>
							</li>
							<li class="cat "><a  href="#">Hotels <span class="fa fa-caret-down m-0"></span></a>
								<ul class="sub-menu">
									<li><a href="{{route('listsejourparhotel',['maroc'])}}">Maroc</a></li>
									<li><a href="{{route('listsejourparhotel',['Dans le Monde'])}}">Dans le Monde</a></li>
									
								</ul>
							</li>
							
							<li class="cat "><a  href="{{route('listsejourparcategorie',['Croisière'])}}">Croisière </a>
                             <li class="cat"><a  href="{{route('listsejourparcategorie',['Sansvisa'])}}">Voyages Sans Visa</a>
							
							</li>
							<li class="cat" ><a href="/contact"> Contact </a></li>
                      
                       


						</ul>




					</nav>
					<!--Nav-->
				</div>
				<div class="body-progress-container">
					<div class="progress-bar progress-bar-striped progress-bar-animated bg-success" id="myBar"></div>
				</div>
			</div>
		</div>







		<!--Section-->

		<!--Footer Section-->
		