<style>
	@media (max-width: 1200px) {
  #tablemobil {
   margin-left:100px;
   
  }
  .cbh-phone{
	margin-left: -15% !important;
  }
}
  .afooter{color: white !important}
  .cbh-phone{display:block;position:fixed;margin-left: -4%;
  bottom: -55px; visibility:hidden;background-color:transparent;width:200px;height:200px;cursor:pointer;z-index:999;
  -webkit-backface-visibility:hidden;
  -webkit-transform:translateZ(0);
  -webkit-transition:visibility .5s;
  -moz-transition:visibility .5s;-o-transition:visibility .5s;transition:visibility .5s}
  .cbh-phone.cbh-show{visibility:visible}@-webkit-keyframes fadeInRight{0%{opacity:0;-webkit-transform:translate3d(100%,0,0);transform:translate3d(100%,0,0)}100%{opacity:1;-webkit-transform:none;transform:none}}@keyframes fadeInRight{0%{opacity:0;-webkit-transform:translate3d(100%,0,0);-ms-transform:translate3d(100%,0,0);transform:translate3d(100%,0,0)}100%{opacity:1;-webkit-transform:none;-ms-transform:none;transform:none}}@-webkit-keyframes fadeInRightBig{0%{opacity:0;-webkit-transform:translate3d(2000px,0,0);transform:translate3d(2000px,0,0)}100%{opacity:1;-webkit-transform:none;transform:none}}@-webkit-keyframes fadeOutRight{0%{opacity:1}100%{opacity:0;-webkit-transform:translate3d(100%,0,0);transform:translate3d(100%,0,0)}}@keyframes fadeOutRight{0%{opacity:1}100%{opacity:0;-webkit-transform:translate3d(100%,0,0);-ms-transform:translate3d(100%,0,0);transform:translate3d(100%,0,0)}}.fadeOutRight{-webkit-animation-name:fadeOutRight;animation-name:fadeOutRight}
  .cbh-phone.cbh-static1{opacity:.6}
  .cbh-phone.cbh-hover1{opacity:1}
  .cbh-ph-circle{width:110px;height:110px;top:40px;left:40px;position:absolute;background-color:transparent;-webkit-border-radius:100%;-moz-border-radius:100%;border-radius:100%;border:2px solid rgba(30,30,30,.4);opacity:.1;-webkit-animation:cbh-circle-anim 1.2s infinite ease-in-out;-moz-animation:cbh-circle-anim 1.2s infinite ease-in-out;-ms-animation:cbh-circle-anim 1.2s infinite ease-in-out;-o-animation:cbh-circle-anim 1.2s infinite ease-in-out;animation:cbh-circle-anim 1.2s infinite ease-in-out;-webkit-transition:all .5s;-moz-transition:all .5s;-o-transition:all .5s;transition:all .5s}
  .cbh-phone.cbh-active .cbh-ph-circle1{-webkit-animation:cbh-circle-anim 1.1s infinite ease-in-out!important;-moz-animation:cbh-circle-anim 1.1s infinite ease-in-out!important;-ms-animation:cbh-circle-anim 1.1s infinite ease-in-out!important;-o-animation:cbh-circle-anim 1.1s infinite ease-in-out!important;animation:cbh-circle-anim 1.1s infinite ease-in-out!important}
  .cbh-phone.cbh-static .cbh-ph-circle{-webkit-animation:cbh-circle-anim 2.2s infinite ease-in-out!important;-moz-animation:cbh-circle-anim 2.2s infinite ease-in-out!important;-ms-animation:cbh-circle-anim 2.2s infinite ease-in-out!important;-o-animation:cbh-circle-anim 2.2s infinite ease-in-out!important;animation:cbh-circle-anim 2.2s infinite ease-in-out!important}
  .cbh-phone.cbh-hover .cbh-ph-circle{border-color:rgba(0,175,242,1);opacity:.5}
  .cbh-phone.cbh-green.cbh-hover .cbh-ph-circle{border-color:rgba(117,235,80,1);opacity:.5}
  .cbh-phone.cbh-green .cbh-ph-circle{border-color:rgba(0,175,242,1);opacity:.5}
  .cbh-phone.cbh-gray.cbh-hover .cbh-ph-circle{border-color:rgba(204,204,204,1);opacity:.5}
  .cbh-phone.cbh-gray .cbh-ph-circle{border-color:rgba(117,235,80,1);opacity:.5}
  .cbh-ph-circle-fill{width:74px;height:74px;top:58px;left:58px;position:absolute;background-color:#000;-webkit-border-radius:100%;-moz-border-radius:100%;border-radius:100%;border:2px solid transparent;opacity:.1;-webkit-animation:cbh-circle-fill-anim 2.3s infinite ease-in-out;-moz-animation:cbh-circle-fill-anim 2.3s infinite ease-in-out;-ms-animation:cbh-circle-fill-anim 2.3s infinite ease-in-out;-o-animation:cbh-circle-fill-anim 2.3s infinite ease-in-out;animation:cbh-circle-fill-anim 2.3s infinite ease-in-out;-webkit-transition:all .5s;-moz-transition:all .5s;-o-transition:all .5s;transition:all .5s}
  .cbh-phone.cbh-active .cbh-ph-circle-fill{-webkit-animation:cbh-circle-fill-anim 1.7s infinite ease-in-out!important;-moz-animation:cbh-circle-fill-anim 1.7s infinite ease-in-out!important;-ms-animation:cbh-circle-fill-anim 1.7s infinite ease-in-out!important;-o-animation:cbh-circle-fill-anim 1.7s infinite ease-in-out!important;animation:cbh-circle-fill-anim 1.7s infinite ease-in-out!important}
  .cbh-phone.cbh-static .cbh-ph-circle-fill{-webkit-animation:cbh-circle-fill-anim 2.3s infinite ease-in-out!important;-moz-animation:cbh-circle-fill-anim 2.3s infinite ease-in-out!important;-ms-animation:cbh-circle-fill-anim 2.3s infinite ease-in-out!important;-o-animation:cbh-circle-fill-anim 2.3s infinite ease-in-out!important;animation:cbh-circle-fill-anim 2.3s infinite ease-in-out!important;opacity:0!important}         .cbh-phone.cbh-hover .cbh-ph-circle-fill{background-color:rgba(0,175,242,.5);opacity:.75!important}
  .cbh-phone.cbh-green.cbh-hover .cbh-ph-circle-fill{background-color:rgba(117,235,80,.5);opacity:.75!important}
  .cbh-phone.cbh-green .cbh-ph-circle-fill{background-color:rgba(0,175,242,.5);opacity:.75!important}
  .cbh-phone.cbh-gray.cbh-hover .cbh-ph-circle-fill{background-color:rgba(204,204,204,.5);opacity:.75!important}
  .cbh-phone.cbh-gray .cbh-ph-circle-fill{background-color:rgba(117,235,80,.5);opacity:1!important}
  .cbh-ph-img-circle1{width:50px;height:50px;top:70px;left:70px;position:absolute;background-image:url(https://seeklogo.com/images/W/whatsapp-logo-8AE44BBBB0-seeklogo.com.png);background-size: 40px 40px;background-color:rgba(30,30,30,.1);background-position:center center;background-repeat:no-repeat;-webkit-border-radius:100%;-moz-border-radius:100%;border-radius:100%;border:2px solid transparent;opacity:1;-webkit-animation:cbh-circle-img-anim 1s infinite ease-in-out;-moz-animation:cbh-circle-img-anim 1s infinite ease-in-out;-ms-animation:cbh-circle-img-anim 1s infinite ease-in-out;-o-animation:cbh-circle-img-anim 1s infinite ease-in-out;animation:cbh-circle-img-anim 1s infinite ease-in-out}
  .cbh-phone.cbh-active .cbh-ph-img-circle1{-webkit-animation:cbh-circle-img-anim 1s infinite ease-in-out!important;-moz-animation:cbh-circle-img-anim 1s infinite ease-in-out!important;-ms-animation:cbh-circle-img-anim 1s infinite ease-in-out!important;-o-animation:cbh-circle-img-anim 1s infinite ease-in-out!important;animation:cbh-circle-img-anim 1s infinite ease-in-out!important}
  .cbh-phone.cbh-static .cbh-ph-img-circle1{-webkit-animation:cbh-circle-img-anim 0s infinite ease-in-out!important;-moz-animation:cbh-circle-img-anim 0s infinite ease-in-out!important;-ms-animation:cbh-circle-img-anim 0s infinite ease-in-out!important;-o-animation:cbh-circle-img-anim 0s infinite ease-in-out!important;animation:cbh-circle-img-anim 0s infinite ease-in-out!important}
  .cbh-phone.cbh-hover .cbh-ph-img-circle1{background-color:rgba(0,175,242,1)}
  .cbh-phone.cbh-green.cbh-hover .cbh-ph-img-circle1:hover{background-color:rgba(117,235,80,1)}
  .cbh-phone.cbh-green .cbh-ph-img-circle1{background-color:rgba(0,175,242,1)}
  .cbh-phone.cbh-green .cbh-ph-img-circle1{background-color:rgba(0,175,242,1)}
  .cbh-phone.cbh-gray.cbh-hover .cbh-ph-img-circle1{background-color:rgba(204,204,204,1)}
  .cbh-phone.cbh-gray .cbh-ph-img-circle1{background-color:rgba(117,235,80,1)}@-moz-keyframes cbh-circle-anim{0%{-moz-transform:rotate(0deg) scale(0.5) skew(1deg);opacity:.1;-moz-opacity:.1;-webkit-opacity:.1;-o-opacity:.1}30%{-moz-transform:rotate(0deg) scale(.7) skew(1deg);opacity:.5;-moz-opacity:.5;-webkit-opacity:.5;-o-opacity:.5}100%{-moz-transform:rotate(0deg) scale(1) skew(1deg);opacity:.6;-moz-opacity:.6;-webkit-opacity:.6;-o-opacity:.1}}@-webkit-keyframes cbh-circle-anim{0%{-webkit-transform:rotate(0deg) scale(0.5) skew(1deg);-webkit-opacity:.1}30%{-webkit-transform:rotate(0deg) scale(.7) skew(1deg);-webkit-opacity:.5}100%{-webkit-transform:rotate(0deg) scale(1) skew(1deg);-webkit-opacity:.1}}@-o-keyframes cbh-circle-anim{0%{-o-transform:rotate(0deg) kscale(0.5) skew(1deg);-o-opacity:.1}30%{-o-transform:rotate(0deg) scale(.7) skew(1deg);-o-opacity:.5}100%{-o-transform:rotate(0deg) scale(1) skew(1deg);-o-opacity:.1}}@keyframes cbh-circle-anim{0%{transform:rotate(0deg) scale(0.5) skew(1deg);opacity:.1}30%{transform:rotate(0deg) scale(.7) skew(1deg);opacity:.5}100%{transform:rotate(0deg) scale(1) skew(1deg);opacity:.1}}@-moz-keyframes cbh-circle-fill-anim{0%{-moz-transform:rotate(0deg) scale(0.7) skew(1deg);opacity:.2}50%{-moz-transform:rotate(0deg) -moz-scale(1) skew(1deg);opacity:.2}100%{-moz-transform:rotate(0deg) scale(0.7) skew(1deg);opacity:.2}}@-webkit-keyframes cbh-circle-fill-anim{0%{-webkit-transform:rotate(0deg) scale(0.7) skew(1deg);opacity:.2}50%{-webkit-transform:rotate(0deg) scale(1) skew(1deg);opacity:.2}100%{-webkit-transform:rotate(0deg) scale(0.7) skew(1deg);opacity:.2}}@-o-keyframes cbh-circle-fill-anim{0%{-o-transform:rotate(0deg) scale(0.7) skew(1deg);opacity:.2}50%{-o-transform:rotate(0deg) scale(1) skew(1deg);opacity:.2}100%{-o-transform:rotate(0deg) scale(0.7) skew(1deg);opacity:.2}}@keyframes cbh-circle-fill-anim{0%{transform:rotate(0deg) scale(0.7) skew(1deg);opacity:.2}50%{transform:rotate(0deg) scale(1) skew(1deg);opacity:.2}100%{transform:rotate(0deg) scale(0.7) skew(1deg);opacity:.2}}@keyframes cbh-circle-img-anim{0%{transform:rotate(0deg) scale(1) skew(1deg)}10%{transform:rotate(-25deg) scale(1) skew(1deg)}20%{transform:rotate(25deg) scale(1) skew(1deg)}30%{transform:rotate(-25deg) scale(1) skew(1deg)}40%{transform:rotate(25deg) scale(1) skew(1deg)}100%,50%{transform:rotate(0deg) scale(1) skew(1deg)}}@-moz-keyframes cbh-circle-img-anim{0%{transform:rotate(0deg) scale(1) skew(1deg)}10%{-moz-transform:rotate(-25deg) scale(1) skew(1deg)}20%{-moz-transform:rotate(25deg) scale(1) skew(1deg)}30%{-moz-transform:rotate(-25deg) scale(1) skew(1deg)}40%{-moz-transform:rotate(25deg) scale(1) skew(1deg)}100%,50%{-moz-transform:rotate(0deg) scale(1) skew(1deg)}}@-webkit-keyframes cbh-circle-img-anim{0%{-webkit-transform:rotate(0deg) scale(1) skew(1deg)}10%{-webkit-transform:rotate(-25deg) scale(1) skew(1deg)}20%{-webkit-transform:rotate(25deg) scale(1) skew(1deg)}30%{-webkit-transform:rotate(-25deg) scale(1) skew(1deg)}40%{-webkit-transform:rotate(25deg) scale(1) skew(1deg)}100%,50%{-webkit-transform:rotate(0deg) scale(1) skew(1deg)}}@-o-keyframes cbh-circle-img-anim{0%{-o-transform:rotate(0deg) scale(1) skew(1deg)}10%{-o-transform:rotate(-25deg) scale(1) skew(1deg)}20%{-o-transform:rotate(25deg) scale(1) skew(1deg)}30%{-o-transform:rotate(-25deg) scale(1) skew(1deg)}40%{-o-transform:rotate(25deg) scale(1) skew(1deg)}100%,50%{-o-transform:rotate(0deg) scale(1) skew(1deg)}}
  .cbh-ph-img-circle1 {}
  .cbh-phone.cbh-green .cbh-ph-circle {border-color: rgb(0, 242, 164)}
  .cbh-phone.cbh-green .cbh-ph-circle-fill {background-color: rgb(0, 242, 164);}
  .cbh-phone.cbh-green .cbh-ph-img-circle1 {background-color:rgb(46, 203, 113);}

  .kmacb__manager-border {
    position: absolute;
    width: 75px;
    height: 75px;
    top: 50%;
    left: 50%;
    margin-top: -39.5px;
    margin-left: -39.5px;
    border-radius: 100%;
    border: 2px solid #ffe787;
    -webkit-animation: kmacb__manager-border-anim 1.5s ease-in-out .5s infinite;
    -moz-animation: kmacb__manager-border-anim 1.5s ease-in-out .5s infinite;
    -ms-animation: kmacb__manager-border-anim 1.5s ease-in-out .5s infinite;
    -o-animation: kmacb__manager-border-anim 1.5s ease-in-out .5s infinite;
    animation: kmacb__manager-border-anim 1.5s ease-in-out .5s infinite;
    opacity: .8;
    transform-origin: center;
  }
  .kmacb__manager-fill {
    background: #52aff7 center bottom no-repeat;
    position: absolute;
    width: 75px;
    height: 75px;
    top: 50%;
    left: 50%;
    margin-top: -37.5px;
    margin-left: -37.5px;
    border-radius: 100%;
    opacity: .5;
    -webkit-animation: kmacb__manager-fill-anim 1.5s ease-in-out infinite;
    -moz-animation: kmacb__manager-fill-anim 1.5s ease-in-out infinite;
    -ms-animation: kmacb__manager-fill-anim 1.5s ease-in-out infinite;
    -o-animation: kmacb__manager-fill-anim 1.5s ease-in-out infinite;
    animation: kmacb__manager-fill-anim 1.5s ease-in-out infinite;
    transform-origin: center;
  }
  .kmacb__manager-circle {
    background: #52aff7;
    position: absolute;
    width: 120px;
    height: 120px;
    top: 50%;
    left: 50%;
    margin-top: -60px;
    margin-left: -60px;
    border-radius: 100%;
  }
</style>

<section >
			<footer style="background-color:#27398f" class=" text-white">
			<div class="py-4 footer-main text-white-50 p-0 border-bottom-0" style="padding-bottom: 0rem !important;">
				 <div class="container">
					 

				 <div class="row" style="padding:20px;margin-left:8%">
						<table>
							<th>Modes de paiement </th>
							<th>Nos Partenaires</th>
							<tr>
							<td><img style="width: 70%;" src="https://www.olevoyages.ma/assets/images/mp_logos.png" alt=""></td>
							<td><img style="width: 70%;" src="https://www.olevoyages.ma/assets/images/part.png" alt=""></td>
							
							</tr>
						</table>
					
				</div>
					  
				 </div>
				

				<div class="footer-main border-bottom py-1" style="height: 60% !important;">
<br>
					<div class="container">
						<div class="row">
							<div class="col-xl-3 col-lg-6 col-md-12 ">
								<h6>OLE VOYAGES</h6>
                                                     
								
								<p class="afooter" style="font-size:12pt;padding-bottom:2px">
	Olé voyages votre Agence de Voyage au Maroc vous propose des Promotions sur vos Voyages et Séjours au Maroc et dans le Monde avec les Meilleurs Prix et Services.


								</p>
								<h6 class="mb-2 mt-5">Suivez-nous-sur</h6>
								<ul class="social-icons mb-0 mt-3"> <li> <a class="" href="https://web.facebook.com/Olevoyages.ma"><img src="{{asset('assets/images/brand/icons8-facebook-nouveau-48.png')}}"></a> </li>  <li> <a class="" href="https://www.instagram.com/olevoyages.ma/?hl=fr"><img src="{{asset('assets/images/brand/icons8-instagram-48.png')}}"></a> </li>  <li> <a class="social-icon" href=""><img src="{{asset('assets/images/brand/icons8-linkedin-48.png')}}"></a></li>  <li> <a class="social-icon" href=""><img src="{{asset('assets/images/brand/icons8-youtube-48.png')}}"></a> </li> </ul>

							</div>

							<div class="col-xl-3 col-lg-6 col-md-12">
								<h6>INFO UTILES</h6>
								<ul class="list-unstyled mb-0">
									<li><a class="afooter" href="/contact"><i class="fa fa-angle-double-right mr-2 text-secondary"></i>Contact</a></li>
									<li><a class="afooter" href="#"><i class="fa fa-angle-double-right mr-2 text-secondary"></i> Procédure de résérvation</a>
									<li><a class="afooter" href="{{route('quisommesnous')}}"><i class="fa fa-angle-double-right mr-2 text-secondary"></i> Qui sommes-nous ?</a></li>
									<li><a class="afooter" href="{{route('Conditions_générales_de_vente')}}"><i class="fa fa-angle-double-right mr-2 text-secondary"></i> Conditions Générales de Vente</a></li>

								</ul>
							</div>
							<div class="col-xl-3 col-lg-6 col-md-12">
								<h6 class="mt-6 mt-xl-0">CONTACT</h6>
								<ul class="list-unstyled mb-0">
									<li>
										<a class="afooter" ><i class="fa fa-home mr-3 text-secondary"></i>30 Rue Bnou Zarara Maarif, Casablanca</a>
									</li>
									<li>
										<a class="afooter" ><i class="fa fa-envelope mr-3 fs-12 text-secondary"></i>  contact@olevoyages.ma</a>
									</li>
									<li>
										<a class="afooter" ><i class="fa fa-envelope mr-3 fs-12 text-secondary"></i> booking@olevoyages.ma</a>
									</li>
									<li>
										<a class="afooter" href="tel:0522 236 465"><i class="fa fa-fax mr-3 text-secondary"></i> +212 0522 236 465</a>
									</li>
									 <li>
										<a class="afooter" ><i class="fa fa-phone mr-3 text-secondary"></i> +212 0661 683 641 / 0661 577 450</a>
                                                                                
									</li>
                                                                        <li>
                                                                                <a class="afooter" ><i class="fa fa-phone mr-3 text-secondary"></i> +212 0661 924 816  / 0668 655 162 </a>
									</li>

									<li>
									 <a class="afooter" ><i class="fa fa-briefcase mr-3 text-secondary"></i>  Patente: 35794009</a>
								 </li>

								 <!-- <li>
									<a  class="afooter"><i class="fa fa-print mr-3 text-secondary"></i> ICE: 000307819000041</a>
								</li> -->
	<!-- <li>
										<a  class="afooter"><i class="fa fa-print mr-3 text-secondary"></i> CNSS: 4761129</a>
									</li> -->
								<li>
								 <a class="afooter" ><i class="fa fa-address-card-o mr-3 text-secondary"></i>  Licence N°: 01P/17</a>
							 </li>
                                                                  
								</ul>
							</div>
<div class="col-xl-3 col-lg-6 col-md-12">
								<h6 class="mb-2 mt-6 mt-xl-0">Inscription newsletter</h6>
								<div class="form-group mb-2 mt-5">
									<div class="caption primary"><img style="width:20% !important" src="{{asset('olevoyage/public/images/picto-mail-contact.png')}}" alt="">
									 <!-- <h4>Inscription newsletter</h4> -->
									</div>
                                                    <p>J'accepte de recevoir les offres commerciales et newsletters de Voyages</p>

								</div>
								<div class="form-group mb-2 mt-0">
												<table>
<tr>
<form action="{{route('add')}}" method="POST">
@csrf
<td><input id="email" type="email" name="email" required class="form-control br-tl-5 br-bl-5" placeholder="Email"></td>
									<td><button type="submit" class="btn btn-secondary btn-block">
										OK
									</button></td>
							</form>
</tr>
</table>
									
								</div>
								<div>
									
								</div>
								
<br>


						</div>
					


						<!-- <div class="row" style="padding:20px;margin-left:8%">
						<table>
							<th>Modes de paiement </th>
							<th>Nos Partenaires</th>
							<tr>
							<td><img style="width: 70%;" src="https://www.olevoyages.ma/assets/images/mp_logos.png" alt=""></td>
							<td><img style="width: 70%;" src="https://www.olevoyages.ma/assets/images/part.png" alt=""></td>
							
							</tr>
						</table>
					
				</div> -->
				
                        
					</div>
					<div class="row"style="margin-left:3%;margin-top: 34px">
                            

                                        <div class="col-md-4 col-sm-12">
                                            <p style="color:white;font-weight:bold;"><i class="fa fa-angle-double-right mr-2 text-secondary"></i>Siége Social : Maroc </p>
                                            <p><i class="fa fa-home mr-3 text-secondary"></i>30 Rue Bnou Zarara Maarif, Casablanca</p>
                                           <!-- <p><a style="color:white;" href="#"> <i class="fa fa-fax mr-3 text-secondary"></i>+212 0522 236 465</a></p>			   -->
                                        </div>
										<div class="col-md-4 col-sm-12">

										</div>
                                
                                        <div class="col-md-4 col-sm-12">
                                            <p style="color:white;font-weight:bold;"><i class="fa fa-angle-double-right mr-2 text-secondary"></i>Espagne </p>
                                            <p><i class="fa fa-home mr-3 text-secondary"></i>C/ Cruz num 19 18002 (Granada) Espagna</p>
                                            <!-- <p><a style="color:white;" href="#"> <i class="fa fa-fax mr-3 text-secondary"></i>+34 657 65 52 90</a></p>			   -->
                                        </div>
                                   
                                        
                                        
                            </div>
							<div class="col-lg-12 col-sm-12  mt-2 mb-2 text-center "  >
							<br>

							Copyright © <script>document.write(new Date().getFullYear());</script> <a href="/qui-sommes-nous" class="fs-14 text-secondary">Ole voyages</a>
							</div>
				</div>
				
				<!-- <div class="text-white-50 p-3" style=" border-top: 1px solid;">
					<div class="container">
						<div class="row d-flex">
							<div class="col-lg-12 col-sm-12  mt-2 mb-2 text-center ">
								Copyright © 2021 <a href="/qui-sommes-nous" class="fs-14 text-secondary">Ole voyages</a>
							</div>
							<div class="col-lg-12 col-sm-12 text-center mb-2 mt-2">
								<ul class="social-icons mb-0">
								
									<li>
										<a class="social-icon" href="https://web.facebook.com/Olevoyages.ma"><i class="fa fa-facebook"></i></a>
									</li>
									<li>
										<a class="social-icon" href="https://www.instagram.com/olevoyages.ma/?hl=fr"><i class="fa fa-instagram"></i></a>
									</li>
								
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div> -->
				</div>
				</div>
				<div class="phone-call cbh-phone cbh-green cbh-show  cbh-static" id="clbh_phone_div" style="">
					<a id="WhatsApp-button" href="https://wa.me/+212661924816" 
					target="_blank" class="phoneJs" title="WhatsApp 360imagem">
					<div class="cbh-ph-circle"></div><div class="cbh-ph-circle-fill">

					</div><div class="cbh-ph-img-circle1"></div></a></div>
			</footer>
		</section>

	
		
								