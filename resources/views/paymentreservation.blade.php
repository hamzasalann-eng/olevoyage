@extends('html.html')
@section('content')

@include('html.header',['nom'=>"Réservation ",'urlnom'=>'Réservation','pays'=>App\Pays::all()])
<link
  rel="stylesheet" type="text/css"
  href="//cdn.jsdelivr.net/gh/loadingio/ldbutton@v1.0.1/dist/ldbtn.min.css"
/>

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
.card-header{
		background: #27398f;
       color:#f59531;
   
	}
	.card-title{
		text-align: center;
	}
	.form-label{
		color:#27398f;
		font-size:15px
  }
  button:hover{
	background: #f59531 !important;
}
</style>
    <!--Add listing detailsssssssssssssssssssssssssssssssssssssss-->

    <!--Add posts-section-->
		<section class="sptb">
				<form id="myform" action="{{route('updatepayment')}}" method="get" >
					@csrf
			<div class="container">
				<input type="hidden" name="reservation_id" value="{{$reservation->id}}">
				<div class="row ">
					<div class="col-lg-8 col-md-8">
	
          <div class="card">
							<div class="card-header">
								<h3 class="card-title">MODE DE PAIEMENT</h3>
							</div>
							<div class="card-body p-0">
								
              <div class="card details-accordion">
							<div class="card-body">
								<div class="accordion" id="accordionExample">
									<div class="card">
										<a href="#" class="fs-16 font-weight-semibold2 card-header bg-transparent collapsed" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                    A l'agence
										</a>
										<div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample" style="">
                    <div class="tab-content card-body border mb-0 b-0">
									<div class="panel panel-secondary">
										
										<div class="panel-body tabs-menu-body pl-0 pr-0 border-0">
											<div class="tab-content">
												<div class="tab-pane active " id="tab0">


													<div class="form-group">
														<label class="form-label"> A l'agence</label>
														<input type="text" value="A l'agence" disabled="" class="form-control" id="name1" placeholder="First Name">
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
																	<input type="checkbox" name="Payments" value="A l'agence" class="custom-control-input Paymentsr">
																	<span class="custom-control-label text-dark pl-2">A l'agence</span>
																</label>
															</div>
														</div>
													</div>
												</div>
										

                             
											</div>
										</div>
									</div>
								</div>
										</div>
									</div>
                    @foreach($payment as $value)
									<div class="card">
										<a href="#" class="fs-16 font-weight-semibold2 card-header bg-transparent collapsed" id="headingTwo" data-toggle="collapse" data-target="#collapseTwo{{$value->id}}" aria-expanded="false" aria-controls="collapseTwo{{$value->id}}">
										{{$value->nom}}
										</a>
										<div id="collapseTwo{{$value->id}}" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample" style="">
											<div class="card-body leading-normal-2">
                      <div class="panel-body tabs-menu-body pl-0 pr-0 border-0">
											<div class="tab-content">
												
													
												<div class="tab-pane active" id="tab3">
													<div class="form-group">
														<label class="form-label">Banque</label>
														<input type="text" value="{{$value->nom}}" disabled="" class="form-control" id="name1" placeholder="First Name">
													</div>
													<div class="form-group">
														<label class="form-label">RIB</label>
														<div class="input-group">
															<input type="text" value="{{$value->rib}}" disabled="" class="form-control" placeholder="Search for...">
															<span class="input-group-append">
																<button disabled="" class="btn btn-primary" type="button"><i class="fa fa-cc-visa"></i> &nbsp; <i class="fa fa-cc-amex"></i> &nbsp;
																<i class="fa fa-cc-mastercard"></i></button>
															</span>
														</div>
													</div>
													<div class="row">
													<div class="col-lg-12">
															<div class="checkbox checkbox-info">
																<label class="custom-control mt-4">
																	<input type="checkbox" name="Payments" value="{{$value->nom}}" class="custom-control-input Paymentsr">
																	<span class="custom-control-label text-dark pl-2">{{$value->nom}}</span>
																</label>
															</div>
														</div>
													</div>
												</div>

                             
											</div>
										</div>
											</div>
										</div>
									</div>
                  @endforeach
									                  	
                  						  
								</div>
								<div class="card-footer">
								<div class="row">
												 <div class="col-lg-12">
														 <div class="checkbox checkbox-info">
																<label class="custom-control mt-4">
																	<input type="checkbox" required value="A l'agence" class="custom-control-input accepte">
																	<span class="custom-control-label text-dark pl-2">J'accepte les Conditions Générales de Vente</span>
																</label>
															</div>
														</div>
<p style="color:red" id="erreure"></p>
													</div>
								<div class="icons">
								<button type="button" style="width: 100%;" id="btnpayment1" onClick="reserve()" class="btn btn-primary px-5 facebook"> Valider </a>

								</div>
							</div>
							</div>

						</div>
							</div>
						</div>
            </div>
					<div class="col-lg-4 col-md-12">
						<div class="card">
							<div class="card-header">
								<h3 class="card-title">RECAP DE VOTRE RESERVATION</h3>
							</div>
							<div class="card-body p-0">
								<ul class="list-unstyled widget-spec mb-0">
									<li>
										<i class="fa fa-check-circle text-success" aria-hidden="true"></i><h5>{{$reservation->sejour->titre}}</h5>
										
									</li>
									<li>
										@if($reservation->sejourdate_id==1)
										<i class="fa fa-check-circle text-success" aria-hidden="true"></i><h5>{{$reservation->datedebut}}=>{{$reservation->datefin}}</h5>
										@else
										<i class="fa fa-check-circle text-success" aria-hidden="true"></i><h5>{{$reservation->date->dateDebut}}=>{{$reservation->date->dateFin}}</h5>
										@endif
									</li>
									@if($reservation->sejourdate_id != 1)
									<li >

										<i class="fa fa-check-circle text-success" aria-hidden="true"></i><h5>{{$reservation->sejour->jour}}Jour/{{$reservation->sejour->nuit}}Nuit</h5>
									</li>
									@endif
									<?php $i=1 ?>
										@foreach($reservation->chambers as $chamber)
										

                                         @if($chamber->vu)
										<li><b >Chambre vu {{$chamber->vu}}{{$chamber->options}} {{$i++}}:</b>{{$chamber->nbadulte}} Adulte(s)<br>
										@else
										<li><b >Chambre Standard  {{$chamber->options}} {{$i++}}:</b>{{$chamber->nbadulte}} Adulte(s)<br>
										@endif
										@if($chamber->nbenfant)
										{{$chamber->nbenfant }}- Enfant(s) 2-6 ans 	<br>
										@endif
										@if($chamber->nbenfanteme)
										{{$chamber->nbenfanteme }}- Enfant(s) 6-12 ans 	<br>
										@endif
										@if($chamber->nbbebe)
										{{$chamber->nbbebe }}- BéBé 0-2 ans 	<br>
										@endif

										

										
										
										</li>
									   
										@endforeach
									
									 @if($reservation->Totale>0)
									<li class="" style="background: #f59531;">

										<table id="pb-table" class="table mb-0  table-striped text-nowrap">
                  <thead>
                      
                  </thead>
                 
                  <tbody >
                      <tr style="background: #f59531;">
                        <td  class="fs-16 font-weight-semibold"  data-th="Chambre single"><label id="single"><span class="p">MONTANT TOTAL À PAYER</span></label></td>
                        <td class="fs-16 font-weight-semibold"  data-th="Chambre double "><label id="double"><span class="p"><label id="totale" for=""></label>{{$reservation->Totale}} /DH</span></label></td>
                      
                      </tr>
                  </tbody>
                 
              </table>
									</li>
									 @endif
								</ul>
							</div>
						</div>
				
						
				
           
                           
						@if($reservation->sejour->departs->count()>0 )
						<div class="card">
							<div class="card mb-0">
								<div class="card-header">
									<h3 class="card-title">Lieux de depart</h3>
								</div>

								<div class="card-body">
									<div class="filter-product-checkboxs">

										<?php foreach ($reservation->sejour->departs as $key => $value): ?>
										<label class="custom-control">
											<input type="radio"  value="{{$value->lieux}}" class="custom-control-input depart" name="lieuxdepart" >
											<span class="custom-control-label">
												{{$value->lieux}} a ({{$value->heurs}})
											</span>
										</label>
										<?php endforeach; ?>
									</div>
								</div>

							</div>
						</div>
@endif

					</div>
				</div>
			</div>
			
		    </form>
		</section>
		<!--/Add posts-section-->


		@include('html.footer',['categories'=>App\Categorie::all()])
		<!--Section-->

		    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.0/axios.min.js" ></script>
		<script >

     function reserve(){
     var r= document.querySelectorAll('.Paymentsr')
     var i=0
     for (let index = 0; index < r.length; index++) {
       if(r[index].checked)
       {
        i++;
       }
       
       
     }
     if(i==0)
     {
       document.getElementById("erreure").innerHTML="sélectionner le mode de paiement"
     }
     else{
		 if(document.querySelector('.accepte').checked)
		 {
           document.getElementById('myform').submit();
		 }
		 else{
			   document.getElementById("erreure").innerHTML="Accepte les Conditions Générales de Vente"

		 }
     }
     }
    </script>
		
    @endsection
