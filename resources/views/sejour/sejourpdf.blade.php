<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
  </head>
  <style>
        table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
  </style>
  <body>
    <section class="sptb">
  <div class="container">
    <div class="section-title center-block text-center">
      <div class="sticky">
        <div class="horizontal-header clearfix ">
          <div class="container">
            <a id="horizontal-navtoggle" class="animated-arrow"><span></span></a>
            <span class="smllogo"><a href="/"><img style="width: 50px" src="https://olevoyages.ma/assets/images/brand/logoolenew.jpeg" alt=""></a></span>

          </div>
        </div>
      </div>
      <h1 style="margin-left:40%">{{$sejour->titre}} </h1>
      <p></p>
    </div>


       <div class="row">

  	{!! $sejour->contenu !!}


    </div>
  </div>
  		<div id="tablepc" class="card details-accordion  product-slider" style="width:170%">


							<div  style="padding:2">

								<table  class=" table-bordered border-top table card-table table mb-0 table-striped text-nowrap table-vcenter text-nowrap b-0">

									<thead  class="bg-primary text-white">
										<tr style="height:20px">
											<th class="border-bottom-0 text-center" style="color:orange">Date</th>

												<th class="border-bottom-0 text-center" style="color:orange" >Form</th>

														<th class="border-bottom-0 text-center" style="color:orange">Prix</th>


										</tr>
									</thead>
									<tbody>
										<?php foreach ($sejour->dates as $key => $value): ?>

										<tr  class="font-weight-semibold "> 
											<td  class="font-weight-semibold text-center">
												<div  20%"  class="col-md-3 col-sm-3 col-xs-3 depart_col text-center">
 <!-- MOURAD EDIT -->
  <div   class="row" class="font-weight-semibold text-center">
<!-- ADD BY MOURAD -->
<!-- FIN MOURAD -->
 <span   style="color:orange" class="orange"><i class="fa fa-plane" aria-hidden="true"></i>

Départ le <b  style="color:#312d65">{{$value->dateDebut}}</b></span>
 </div>
 <!-- EDIT BY MOURAD -->
  <!-- FIN -->
 <div class="row">
 <!-- Hide by Mourad 3 jours/ 2 nuits -->
|
 </div>
 <!-- FIN MOURAD -->

<div class="row">
<span style="color:orange" class="orange"><i class="fa fa-plane" aria-hidden="true"></i>
Retour le <b  style="color:#312d65"> {{$value->dateFin}}</b></span>
 </div>
  </div>
											</td>

												<td class="font-weight-semibold text-center">{{$value->formule}}</td>

														<td class="font-weight-semibold text-center"><b style="color:orange">{{$value->deuble}} DH</b>  par Personne</td>
                            
										<?php endforeach; ?>
									</tbody>
								</table>


							</div>


						</div>

</section>
  </body>
</html>
