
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
<a href="/"><img src="/assets/images/brand/logo.png" width="136" alt="Olé Voyages"></a>
                                                     
								
								<p class="afooter" style="font-size:12pt;padding-bottom:2px">
	Olé Voyages votre Agence de Voyage au Maroc vous propose des Promotions sur vos Voyages et Séjours au Maroc et dans le Monde avec les Meilleurs Prix et Services.


								</p>
<h6>Suivez-nous</h6>
<a class="afooter" href="https://web.facebook.com/Olevoyages.ma">Facebook</a> ·
<a class="afooter" href="https://www.instagram.com/olevoyages.ma/">Instagram</a>

							</div>

							<div class="col-xl-3 col-lg-6 col-md-12">
								<h6>INFO UTILES</h6>
								<ul class="list-unstyled mb-0">
									<li><a class="afooter" href="/contact"><i class="fa fa-angle-double-right mr-2 text-secondary"></i>Contact</a></li>
<li><a class="afooter" href="/comment-reserver">Comment réserver</a></li>
<li><a class="afooter" href="/guides">Conseils &amp; Guides</a></li>
<li><button id="preferences" class="btn btn-link text-white p-0" type="button">Cookies</button></li>
									<li><a class="afooter" href="{{route('quisommesnous')}}"><i class="fa fa-angle-double-right mr-2 text-secondary"></i> Qui sommes-nous ?</a></li>
									<li><a class="afooter" href="{{route('Conditions_générales_de_vente')}}"><i class="fa fa-angle-double-right mr-2 text-secondary"></i> Conditions Générales de Vente</a></li>

								</ul>
							</div>
							<div class="col-xl-3 col-lg-6 col-md-12">
								<h6 class="mt-6 mt-xl-0">CONTACT</h6>
								<ul class="list-unstyled mb-0">
									<li>
Siège social · 30 rue Asaad Bnou Zorara, Maârif, Casablanca
									</li>
									<li>
										<a class="afooter" ><i class="fa fa-envelope mr-3 fs-12 text-secondary"></i>  contact@olevoyages.ma</a>
									</li>
									<li>
										<a class="afooter" ><i class="fa fa-envelope mr-3 fs-12 text-secondary"></i> booking@olevoyages.ma</a>
									</li>
<li><a class="afooter" href="https://wa.me/212661924816">WhatsApp</a></li>
@foreach(['06 61 92 48 16','05 22 23 64 65','06 61 57 74 50','06 68 65 51 62','06 61 68 36 41'] as $phone)
<li><a class="afooter" href="tel:+212{{ str_replace(' ','',substr($phone,1)) }}">{{ $phone }}</a></li>
@endforeach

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
                                            <p style="color:white;font-weight:bold;"><i class="fa fa-angle-double-right mr-2 text-secondary"></i>Siège social : Maroc </p>
                                            <p><i class="fa fa-home mr-3 text-secondary"></i>30 Rue Bnou Zarara Maarif, Casablanca</p>
                                           <!-- <p><a style="color:white;" href="#"> <i class="fa fa-fax mr-3 text-secondary"></i>+212 0522 236 465</a></p>			   -->
                                        </div>
										<div class="col-md-4 col-sm-12">

										</div>
                                
                                        <div class="col-md-4 col-sm-12">
                                            <p style="color:white;font-weight:bold;"><i class="fa fa-angle-double-right mr-2 text-secondary"></i>Espagne </p>
                                            <p><i class="fa fa-home mr-3 text-secondary"></i>C/ Cruz num 19 18002 (Granada) Espagne</p>
                                            <!-- <p><a style="color:white;" href="#"> <i class="fa fa-fax mr-3 text-secondary"></i>+34 657 65 52 90</a></p>			   -->
                                        </div>
                                   
                                        
                                        
                            </div>
							<div class="col-lg-12 col-sm-12  mt-2 mb-2 text-center "  >
							<br>

							Copyright © <script>document.write(new Date().getFullYear());</script> <a href="/qui-sommes-nous" class="fs-14 text-secondary">Olé Voyages</a>
							</div>
				</div>
				
				<!-- <div class="text-white-50 p-3" style=" border-top: 1px solid;">
					<div class="container">
						<div class="row d-flex">
							<div class="col-lg-12 col-sm-12  mt-2 mb-2 text-center ">
								Copyright © 2021 <a href="/qui-sommes-nous" class="fs-14 text-secondary">Olé Voyages</a>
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

			</footer>
		</section>

	
		

