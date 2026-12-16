@extends('html.html')
@section('content')

@include('html.header',['nom'=>"Réservation ",'urlnom'=>'Réservation','pays'=>App\Pays::all()])
<!--Section-->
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
		height: 1px;
		
		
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
				<form id="myform" action="{{route('resarvation.store')}}" method="post">
					@csrf
			<div class="container">
				<div class="row ">
					<div class="col-lg-12 col-md-12">

						<div class="card">
							<div class="card-header">
								<h3 class="card-title">Renseignements personnels</h3>
							</div>
							<div class="card-body">
								<div class="row">

									<div class="col-sm-12 col-md-12">
										<div class="form-group">
											<label class="form-label border-bottom-0">NOM COMPLETE</label>
											<input type="text" required  name="name"  class="form-control" placeholder="Name">
										</div>
									</div>
									<div class="col-sm-12 col-md-12">
										<div class="form-group">
											<label class="form-label">EMAIL</label>
											<input type="email" required  name="email"   class="form-control" placeholder="Email Address">
										</div>
									</div>
									<div class="col-sm-12 col-md-12">
										<div class="form-group">
											<label class="form-label">TELEPHONE</label>
											<input type="number"  required name="telephone"  class="form-control" placeholder="Number">
										</div>
									</div>
									<div class="col-sm-12 col-md-12">
										<div class="form-group">
											<label class="form-label">ADRESSE</label>
											<input type="text"  class="form-control"    name="adresse" value="" placeholder="Address" >
										</div>
									</div>
								</div>
							</div>
						</div>

					

						<div class="card">
							<div class="card-header">
								<h3 class="card-title">Disponibilités</h3>
							</div>
							<div class="card-body">
							
						
			
				
				
							
							
									<div class="form row">
										<div class="form-group col-xl-6 col-lg-6 col-md-6">
											<label for="">Date debut :</label>
											<input id="datedebut" name="datedebut" required class="form-control fc-datepicker border-right border-left" placeholder="Date debut" type="text">
										</div>
										<div class="form-group col-xl-6 col-lg-6 col-md-6">
										<label for="">Date Fin :</label>
											<input id="datefin"  name="datefin" required class="form-control fc-datepicker border-right border-left" placeholder="Date fin" type="text">
										</div>
									
										<div class="form-group col-xl-6 col-lg-6 col-md-6">
										<label for="">Adulte :</label>
											<select required name="nb_adulte" required class="form-control select2-show-search border-bottom-0 w-100" data-placeholder="Adulte">
													<option value="1">1</option>
													<option value="2">2</option>
													<option value="3">3</option>
													<option value="4">4</option>
													<option value="5">5</option>
													<option value="6">6</option>
													<option value="7">7</option>
													<option value="8">8</option>
													<option value="9">9</option>
													<option value="10">10</option>
													<option value="11">11</option>
													<option value="12">12</option>
												</optgroup>
											</select>
										</div>
										<div class="form-group col-xl-6 col-lg-6 col-md-6">
										<label for="">Anfant :</label>
											<select name="nb_enfant" class="form-control select2-show-search border-bottom-0 w-100" data-placeholder="Enfant">
													<option value="0">0</option>
													<option value="1">1</option>
													<option value="2">2</option>
													<option value="3">3</option>
													<option value="4">4</option>
													<option value="5">5</option>
													<option value="6">6</option>
													<option value="7">7</option>
													<option value="8">8</option>
													<option value="9">9</option>
													<option value="10">10</option>
													<option value="11">11</option>
													<option value="12">12</option>
												</optgroup>
											</select>
										</div>
										<div class="form-group col-xl-6 col-lg-6 col-md-6">
										<label for="">Chamber :</label>
											<select name="nb_chamber" class="form-control select2-show-search border-bottom-0 w-100" data-placeholder="Select">
											
												<optgroup label="Chamber">
												
													<option value="1">1</option>
													<option value="2">2</option>
													<option value="3">3</option>
													<option value="4">4</option>
													<option value="5">5</option>
													<option value="6">6</option>
													<option value="7">7</option>
													<option value="8">8</option>
													<option value="9">9</option>
													<option value="10">10</option>
													<option value="11">11</option>
													<option value="12">12</option>
												</optgroup>
											</select>
										</div>
										
									
								
						
					
				<!-- /header-text -->
	
						</div>

                         
						
						
							</div>
						</div>		
						
						
						<div class="float-right mb-5 mb-lg-0">
							<button type="submit" id="btn" style="background: #27398f;color:white"  class="btn btn-lg ">VALIDER</button>
						</div>
						

					</div>
					
				</div>
			</div>
			<input type="hidden" name="idsejour" value="{{$sejour->id}}">
			

			<input type="hidden" id="totalev" name="totalev" value="">
		    </form>
		</section>
		<!--/Add posts-section-->


		@include('html.footer',['categories'=>App\Categorie::all()])
		<!--Section-->

		    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.0/axios.min.js" ></script>
		<script >
	
			

		</script>
    @endsection
