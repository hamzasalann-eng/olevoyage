@extends('html.html')
@section('content')

@include('html.header',['nom'=>"Nous somme",'urlnom'=>'nous somme','pays'=>App\Pays::all()])
<style>
	 .sp{
		 font-size:50px !important;
	 }
 </style>
<section class="sptb bg-white">
			<div class="container">
				<div class="section-title center-block text-center">
					<span class="heading-style text-secondary sp">Qui</span>
					<h2>Sommes nous ?</h2>

				</div>
			     <p><span style="font-size:14pt;">Olé Voyages se veut d’être votre partenaire d’organisation de vos voyages de loisirs, d’a&shy;aires ainsi que de vos événements au Maroc comme à l’étranger, et vous propose le plus grand choix d'activités et de lieux adaptés à vos événements. Pour tous vos projets professionnels, que ça soit l’organisation des séminaires, congrès, formations, déplacements au Maroc et à l’étranger de vos employés, notre équipe jeune, dynamique et professionnelle vous accompagne de A à Z a‑n de mener à bien chacune de vos opérations. Conscients de l’importance de tels événements pour une entreprise, Ole voyages organise vos manifestations professionnelles en vous garantissant le meilleur rapport Qualité/Prix, et cela en collaborant avec les meilleurs partenaires de services au Maroc comme à l’étranger choisis avec soin pour votre meilleure satisfaction. Nos di&shy;érents départements de Tourisme, Corporate (MICE) ou encore de billetterie se feront un plaisir de vous proposer les meilleures o&shy;res qui s’adaptent à vos demandes. Que ce soit pour une simple réservation d’hôtel ici au Maroc ou à l’étranger (+200 000 hôtels partenaires), un billet d’avion dans un vol régulier ou charter, tickets de train, ou excursions et spectacles dans le monde, n’hésitez pas à nous contacter !</span></p>
			</div>
		</section>
    <section class="sptb">
			<div class="container">
				<div class="section-title center-block text-center">
					<span class="heading-style text-secondary sp">Comment</span>
					<h2>Ça marche?</h2>

				</div>
				<div class="item-all-cat center-block text-center">
					<div class="row">
						<div class="col-lg-4 col-md-12">
							<div class="status-border mb-4 mb-lg-0 p-5 pt-5 card">
								<div>
									<div class="status-info text-center">
										<div class="cat-img category-svg d-block bg-primary-transparent">
											<i class="fa fa-thumbs-o-up fs-30 text-primary icon-lineheight"></i>
										</div>
										<h4 class="mt-5 mb-2 fs-20 font-weight-semibold2">Meilleurs services de qualité</h4>

									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-12">
							<div class="status-border mb-4 mb-lg-0 p-5 pt-5 card">
								<div>
									<div class="status-info text-center">
										<div class="cat-img category-svg d-block bg-success-transparent">
											<i class="fa fa-shield fs-30 text-success icon-lineheight"></i>
										</div>
										<h4 class="mt-5 mb-2 fs-20 font-weight-semibold2">Sécurité des voyageurs</h4>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-12">
							<div class="status-border p-5 pt-5 card mb-0">
								<div>
									<div class="status-info text-center">
										<div class="cat-img category-svg d-block  bg-warning-transparent">
											<i class="fa fa-headphones fs-30 text-warning icon-lineheight"></i>
										</div>
										<h4 class="mt-5 mb-2 fs-20 font-weight-semibold2">24/7 Support</h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>





@include('html.footer',['categories'=>App\Categorie::all()])
@endsection
