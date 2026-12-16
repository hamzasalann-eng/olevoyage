<!doctype html>
<html lang="en" dir="ltr">
	<head>
		<!-- META DATA -->
		<meta charset="UTF-8">
		<meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="description" content="Ole-voyages">
		<meta name="author" content="Spruko™ Technologies Private Limited">
		<meta name="keywords" content="travel html template,html code for travel and tourism website,travel agency website templates,template hotel booking,travel web template,trip travel,themeforest html templates,travel website templates,travel template,travel itinerary template,travel booking template,travel agency website templates html5,travel website templates bootstrap,tourism website templates html,travel agency html template,travel theme html,html travel website templates,travel html theme,travel website templates html,template html travel,tour operator website templates">
		<link rel="icon" href="favicon.ico" type="image/x-icon"/>
		<link rel="shortcut icon" type="image/x-icon" href="/assets/images/brand/unnamed.png" />

		<!-- Title -->
		<title>Ole-voyages</title>

		<!-- Bootstrap Css -->
		<link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" />

		<!-- Style Css -->
		<link href="assets/css/style.css" rel="stylesheet" />

		<!-- Icons Css -->
		<link href="assets/css/icons.css" rel="stylesheet"/>

		<!-- Jquery-bar-rating css-->
		<link rel="stylesheet" href="assets/plugins/jquery-bar-rating/dist/themes/fontawesome-stars.css">

		<!-- Auto Complete css -->
		<link href="assets/plugins/autocomplete/jquery.autocomplete.css" rel="stylesheet">

		<!-- Color-Skins -->
		<link id="theme" href="assets/color-skins/color.css"  rel="stylesheet"/>

  <style>
  tr{
      padding:50px;
  }
  
  </style>
	<!--Add listing detailsssssssssssssssssssssssssssssssssssssss-->
    <body >
		<section class="sptb">
			<div class="container">
				<div class="row">
					<div class="col-xl-8 col-lg-8 col-md-12">

						<!--Tours And Travels Overview-->
						<div class="card overflow-hidden">

							<div class="card-body">
								<div class="item-det mb-4">
									<a href="#" class="text-dark"><h1>{{$sejour->titre}}</h1></a>
									
								</div>
								<div class="product-slider">
									<div id="carousel2" class="carousel slide" data-ride="carousel">
										<div class="carousel-inner">
											<div class="carousel-item active"><img style="width: 825px;height:486.997px;left: 0px;top: 0.00154799px;margin-left:5%" src="https://olevoyages.ma/olevoyage/public/images/{{$sejour->bannerimage}}" alt="img"> </div>
									
										</div>
										
									</div>
					
								</div>
							</div>
						</div>

						<div class="card details-accordion">
							<div class="card-body">
								<div class="accordion" id="accordionExample">
									<div class="card">
										<a href="#" class="fs-16 font-weight-semibold2 card-header bg-transparent" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
										 Programme
										</a>
										<div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
											<div class="card-body leading-normal-2">
												<div class="mb-0">
											{!! $sejour->contenu !!}

												</div>

												
											</div>
										</div>
									</div>

								</div>
								<div class="card-footer">
								<div class="icons">
								<a style="color:white " href="{{route('sejourpdf',['id'=>$sejour->id])}}" class="btn btn-primary px-5 facebook"><i class="fe fe-printer fs-16 leading-normal"></i>  Imprimer</a>

								</div>
							</div>
							</div>

						</div>
						<!--/Tours And Travels Overview-->
                        <div id="tablepc" class="card details-accordion  product-slider" style="width:150%" >


<div class=" " style="padding:2%"  >
<h1 class="text-center h1" style="color:orange">Table de Réservation</h1>

    <table id="table" style="width:150%"  class=" table-bordered border-top table card-table table mb-0 table-striped text-nowrap table-vcenter text-nowrap b-0">

        <thead  class="bg-primary text-white">
            <tr style="height:20px">
                <th class="border-bottom-0 text-center" style="color:orange">Date</th>

                    <th class="border-bottom-0 text-center" style="color:orange" >Form</th>

                            <th class="border-bottom-0 text-center" style="color:orange">Prix</th>


                                <th class="border-bottom-0 text-center" style="color:orange">SÉLECTIONNER</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sejour->dates as $key => $value):  ?>
            

            <tr class="font-weight-semibold text-center"> 
                <td class="font-weight-semibold">
                    <div class="col-md-3 col-sm-3 col-xs-3 depart_col">
<!-- MOURAD EDIT -->
<div class="row" class="font-weight-semibold text-center">
<!-- ADD BY MOURAD -->
<!-- FIN MOURAD -->
<span  style="color:orange" class="orange"><i class="fa fa-plane" aria-hidden="true"></i>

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

                    <td class="font-weight-semibold text-center">Hébergement {{$sejour->nuit}} Nuit en chambre double</td>

                            <td class="font-weight-semibold text-center"><b style="color:orange">{{$value->deuble}} DH</b>  par personne</td>
      @if($value->reservation->sum('nb_adulte') <= $sejour->maxperssone)
                                <td class="font-weight-semibold text-center">
                                    <a href="/reservation/{{$sejour->titre}}/{{$value->dateDebut}}/{{$value->dateFin}}" class="btn btn-primary ">
Je Réserve</a>
                                </td>
                            @else
                            <td class="font-weight-semibold text-center">
                                <a  class="btn btn-primary ">Épuisé</a>
                            </td>
                            @endif



            </tr>
        
            <?php endforeach; ?>
        </tbody>
    </table>


</div>


</div>

						<!--/date-->
					

 <!-- pour mobil -->

						<!--Related Posts-->
						
						<!--/Related Posts-->
							<!--Comments-->
						
					</div>
					
					<!--Side Content-->
					
					<!--/Side Content-->
				</div>
			</div>

		      
		</section>

</body>
</html>

