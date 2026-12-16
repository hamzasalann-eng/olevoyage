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
<input type="hidden"  name="utmsource"    id='utmsource'>
								<div class="row">

									<div class="col-sm-12 col-md-12">
										<div class="form-group">
											<label class="form-label border-bottom-0">NOM COMPLETE</label>
											<input type="text" value="" name="name" required  class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Nom complete">
                                        </div>
                                        
									</div>
									<div class="col-sm-12 col-md-12">
										<div class="form-group">
											<label class="form-label">EMAIL</label>
                                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Email">
										
                                        </div>
                                        @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>Ces informations d'identification ne correspondent pas à nos enregistrements.</strong>
                                    </span>
                                     @enderror
                                    </div>
                                    
									<div class="col-sm-12 col-md-12">
										<div class="form-group">
											<label class="form-label">TELEPHONE</label>
											<input type="number"  value=""  class="form-control @error('telephone') is-invalid @enderror" name="telephone" value="{{ old('telephone') }}" placeholder="Téléphone">
										</div>
									</div>
									<div class="col-sm-12 col-md-12">
										<div class="form-group">
											<label class="form-label">ADRESSE</label>
											<input type="text"  class="form-control @error('email') is-invalid @enderror" name="adresse" value="{{ old('adresse') }}" required autocomplete="adresse" placeholder="Adresse" >
										</div>
                                    </div>
                                  <!--   <div class="col-sm-12 col-md-12">
										<div class="form-group">
											<label class="form-label">Mot de passe</label>
                                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Mot de passe">
                                            @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
										</div>
									</div> -->
								</div>
							</div>
						</div>

						<div class="card">
							<div class="card-header">
								<h3 class="card-title">Tarif</h3>
							</div>
							<div class="card-body">
								<div class="tab-content card-body border mb-0 b-0">
									<div class="row">
									<div class="col-md-12 col-sm-12 col-xs-12 table-responsive">
									<table id="pb-table" class="table mb-0 table-bordered border-top table-striped text-nowrap">
                  <thead>
                      <tr>
                        <th class="border-bottom-0">Chambre single</th>
                        <th class="border-bottom-0">Chambre double </th>
                        <th class="border-bottom-0">Supplément Triple </th>
                        <th class="border-bottom-0">Supplément Quadruple </th>
                        <th class="border-bottom-0">Supplément Quintuple</th>
                        <th class="border-bottom-0">1er Enfant(3-12ANS)</th>
                        <th class="border-bottom-0">2ème Enfant</th>
                        <th class="border-bottom-0">Bébé (-3ANS)</th>
                      </tr>
                  </thead>
                  <tbody>
                      <tr>
                        <td  class="fs-16 font-weight-semibold"  data-th="Chambre single"><label id="single"><span class="p">{{$date->singel}} /pers</span></label></td>
                        <td class="fs-16 font-weight-semibold"  data-th="Chambre double "><label id="double"><span class="p">{{$date->deuble}}  /pers</span></label></td>
                        <td  class="fs-16 font-weight-semibold" data-th="Supplément Triple "><label id="onelitsupp"><span class="p">{{$date->Triple}} /pers</span></label></td>
							
                        <td class="fs-16 font-weight-semibold"  data-th="Supplément Quadruple "><label id="twolitsupp"><span class="p">{{$date->quadruple !== null ? $date->quadruple :'Contactez-nous' }}     </span></label></td>
<td class="fs-16 font-weight-semibold"  data-th="Supplément Quadruple "><label id="twolitsupp"><span class="p">{{$date->quintette!== null ? $date->quintette  :'Contactez-nous' }}     </span></label></td>
						@if($date->preenfant !== null)
						@if($date->preenfant==0)
                        <td  class="fs-16 font-weight-semibold" data-th="Bébé"><label id="bebe"><span class="p">Gratuit</span></label></td>
						@else
                        <td  class="fs-16 font-weight-semibold" data-th="Bébé"><label id="bebe"><span class="p">{{$date->preenfant}} DH</span></label></td>
                   
						@endif
						@else
                        <td  class="fs-16 font-weight-semibold text-center" data-th="Bébé"><label id="bebe"><span class="p">-</span></label></td>
						@endif
						@if($date->emeenfant !== null)
						@if($date->emeenfant==0)
                        <td  class="fs-16 font-weight-semibold" data-th="Bébé"><label id="bebe"><span class="p">Gratuit</span></label></td>
						@else
                        <td  class="fs-16 font-weight-semibold" data-th="Bébé"><label id="bebe"><span class="p">{{$date->emeenfant}} DH</span></label></td>
                   
						@endif
						@else
                        <td  class="fs-16 font-weight-semibold text-center" data-th="Bébé"><label id="bebe"><span class="p">-</span></label></td>
						@endif
						@if($date->bébé !== null)
						@if($date->bébé==0)
                        <td  class="fs-16 font-weight-semibold" data-th="Bébé"><label id="bebe"><span class="p">Gratuit</span></label></td>
						@else
                        <td  class="fs-16 font-weight-semibold" data-th="Bébé"><label id="bebe"><span class="p">{{$date->bébé}} DH</span></label></td>
                   
						@endif
						@else
                        <td  class="fs-16 font-weight-semibold text-center" data-th="Bébé"><label id="bebe"><span class="p">-</span></label></td>
						@endif

                       
                      </tr>
                  </tbody>
              </table>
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
								<div class="tab-content card-body border mb-0 b-0">
									<div class="row">
									                     <div class="col-sm-8">
																<div class="form-group mb-sm-0">
																	<label class="form-label">NOMBRE DE CHAMBRE :</label>
																	
																	<div class="d-flex">
																		<div class="input-group mr-4">
																			<select name="nbchamber" onChange="chamber(this)" class="form-control " >

																				<option select="" value="1">1 chambre</option>
																				<option value="2">2 chambres</option>
																				<option value="3">3 chambres</option>
																				<option value="4">4 chambres</option>
																			</select>
																		</div>

																	</div>
																</div>

									                      </div>
														  <br>
														  <br>

												<div  class=" table-responsive pdd" style="padding:7px"  >
												<table id="myTable"  class=" table mb-0 table-bordered border-top table-striped text-nowrap">
											<thead class="bg-primary text-white">
												<tr>
													<th class="text-white text-center ">ADULTE(S)</th>
                                                    <th class="text-white text-center">1ER ENFANT (3-12ANS) </th>
												    <th class="text-white text-center">2ÈME ENFANT</th>
												    <th class="text-white text-center">BÉBÉ (-3ANS)</th>
													<th class="text-white text-center">VUE</th>
													@if(count($sejour->includeds)>0)
													<th class="text-white text-center">Option</th>
													@endif
													

												</tr>
											</thead>
											<tbody>
                                                <tr>
												  <td>
												     <select name="nbadulte[0]" onchange="calculeadulte(this)" class="form-control nbadulte" >
                                                     @if($date->singel)
                                                        <option  value="1">1 Adulte(SINGLE)</option>
                                                        @endif
														<option selected value="2">2 Adulte(DOUBLE)</option>
														@if($date->Triple)
														<option value="3">3 Adulte(TRIPLE)</option>
														@endif
												  </select>
												  </td>
												  <td>
												     <select name="nberenfant[0]" onchange="calculeadulte(this)" class="form-control nberenfant" >

														<option select="" value="0">0</option>
														@if($date->preenfant!== null)
														<option value="1">1</option>
													
														@endif
												  </select>
												  </td>
												  <td>
												     <select name="nbemeenfant[0]" onchange="calculeadulte(this)" class="form-control nbemeenfant" >

														<option select="" value="0">0</option>
														@if($date->emeenfant !== null)
														<option value="1">1</option>
														<option value="2">2</option>
														@endif
												     </select>
												  </td>
												  <td>
												     <select name="nbbebe[0]" onchange="calculeadulte(this)" class="form-control nbbebe" >

														<option select="" value="0">0</option>
														@if($date->bébé !== null)
														<option value="1">1</option>
														<option value="2">2</option>
														@endif
												  </select>
												  </td>

												  <td>
												     <select name="vu[0]" onchange="calculeadulte(this)" class="form-control  vu" >

														<option selectd value="0">Standard </option>
														@foreach($sejour->tarifs as $val)
														@if($sejour->tarifs!== null)
														<option value="{{$val->prix}}">{{$val->nom}} ({{$val->prix}} DH)</option>
														
														@endif
														@endforeach
												  </select>
												  </td>
												  @if(count($sejour->includeds)>0)
												  <td>
												     <select name="option[0]" onchange="calculeadulte(this)" class="form-control  option" >

													
														@foreach($sejour->includeds as $val)
														@if($sejour->includeds!== null)
														<option value="{{$val->prix}}">{{$val->nom}} ({{$val->prix}} DH)</option>
														
														@endif
														@endforeach
														
														
												  </select>
												  </td>
												  @endif
												 
												</tr>
												
											</tbody>
											</table>
											     </div>
												 <div id="totalee"  class="col-md-12 col-sm-12 col-xs-12 ">
									<table  id="pb-table" class="" style="width:100%;height: 43px;" >
                
                  <tbody  >
                      <tr style="background: #f59531">
                        <td  class="fs-16 font-weight-semibold text-center "  >MONTANT TOTAL À PAYER</td>
                        <td class="fs-16 font-weight-semibold text-center" ><label id="totale" for=""></label> /DH</td>
                      
                      </tr>
                  </tbody>
              </table>
			  </div>
														
									</div>
								</div>	
							</div>
						</div>		
						
						
						<div class="float-right mb-5 mb-lg-0">
							<button type="submit" id="btnreservation1" style="background: #27398f;color:white"  class="btn btn-lg ">VALIDER</button>
						</div>
						

					</div>
					
				</div>
			</div>
			<input type="hidden" name="idsejour" value="{{$sejour->id}}">
			<input type="hidden" name="iddate" value="{{$date->id}}">

			<input type="hidden" id="totalev" name="totalev" value="">
		    </form>
		</section>
		<!--/Add posts-section-->


		@include('html.footer',['categories'=>App\Categorie::all()])
		<!--Section-->

		    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.0/axios.min.js" ></script>
		<script >
$( document ).ready(function() {
if(sessionStorage.getItem("utmsource"))
    document.getElementById('utmsource').value=sessionStorage.getItem("utmsource")
else
document.getElementById('utmsource').value=''

  var form = document.getElementById('myform');

  form.addEventListener('submit', function() {
    // Code à exécuter lorsque le formulaire est soumis
    sessionStorage.setItem('utmsource', '');
  });
});
	
			calculeadulte()
		 function vidertable()
		 {
			var nbr = document.getElementById('myTable').rows;
			var table = document.getElementById('myTable');
		
			
											for(i=1;i<nbr.length;i+2)
											{
												table.deleteRow(i);
											}
		 }

		 function chargertable(nb)
		 {


			for(i=0;i<nb;i++)
			{
				var td = document.createElement("td");
				var select = document.createElement("select");
                var select1 = document.createElement("select");
				var select2 = document.createElement("select");
				var select3 = document.createElement("select");
				var select4 = document.createElement("select");
				var select5 = document.createElement("select");
				select.setAttribute("name", "nbadulte["+i+"]");
				select.setAttribute("onChange", "calculeadulte(this)");
			    select.className ="dropify";
			    select.type="text"
			    select.className="form-control nbadulte"


				select1.setAttribute("name", "nberenfant["+i+"]");
				select1.setAttribute("onChange", "calculeadulte(this)");
			    select1.className ="dropify";
			    select1.type="text"
			    select1.className="form-control nberenfant"

				select2.setAttribute("name", "nbemeenfant["+i+"]");
				select2.setAttribute("onChange", "calculeadulte(this)");
			    select2.className ="dropify";
			    select2.type="text"
			    select2.className="form-control nbemeenfant "

				select3.setAttribute("name", "nbbebe["+i+"]");
				select3.setAttribute("onChange", "calculeadulte(this)");
			    select3.className ="dropify";
			    select3.type="text"
			    select3.className="form-control nbbebe"


				select4.setAttribute("name", "vu["+i+"]");
				select4.setAttribute("onChange", "calculeadulte(this)");
			    select4.className ="dropify";
			    select4.type="text"
			    select4.className="form-control vu"


				select5.setAttribute("name", "option["+i+"]");
				select5.setAttribute("onChange", "calculeadulte(this)");
			    select5.className ="dropify";
			    select5.type="text"
			    select5.className="form-control option"

			
                        // -------------------------select
				var option = document.createElement("option");
				option.text="1 ADULTE(SINGLE)"
				option.value="1"
                var option1 = document.createElement("option");
				option1.text="2 DOUBLE(DOUBLE)"
				option1.value="2"
		        option1.setAttribute("selected","true")
				var option2 = document.createElement("option");
				option2.text="3 TRIPLE(TRIPLE)"
				option2.value="3"
				

				         // -------------------------select1
						 var option4 = document.createElement("option");
				option4.text="0"
				option4.value="0"
                var option5 = document.createElement("option");
				option5.text="1"
				option5.value="1"
				var option6 = document.createElement("option");
				option6.text="2"
				option6.value="2"
				var option7 = document.createElement("option");
				option7.text="3"
				option7.value="3"


  						// -------------------------select2
  				var option8 = document.createElement("option");
				option8.text="0"
				option8.value="0"
                var option9 = document.createElement("option");
				option9.text="1"
				option9.value="1"
				var option10 = document.createElement("option");
				option10.text="2"
				option10.value="2"
				var option11 = document.createElement("option");
				option11.text="3"
				option11.value="3"
                 

				 		// -------------------------select3
						 var option12 = document.createElement("option");
				option12.text="0"
				option12.value="0"
                var option13 = document.createElement("option");
				option13.text="1"
				option13.value="1"
				var option14 = document.createElement("option");
				option14.text="2"
				option14.value="2"
				var option15 = document.createElement("option");
				option15.text="3"
				option15.value="3"
				// -------------------------select4
				var variableRecuperee = <?php echo json_encode($sejour->tarifs); ?>;
				var variableoption = <?php echo json_encode($sejour->includeds); ?>;
				console.log(variableoption);

				var opt = document.createElement("option");
					opt.text="standard";
					opt.value="0";
					select4.appendChild(opt);

				for(var j=0;j<variableRecuperee.length;j++)
				{
					var op = document.createElement("option");
					op.text=variableRecuperee[j].nom+'('+variableRecuperee[j].prix+'DH)';
					op.value=variableRecuperee[j].prix;

					select4.appendChild(op);
				}
                 
				for(var j=0;j<variableoption.length;j++)
				{
					var op = document.createElement("option");
					op.text=variableoption[j].nom+'('+variableoption[j].prix+'DH)';
					op.value=variableoption[j].prix;

					select5.appendChild(op);
				}
				
                    
if({{json_encode($date->singel)}})
				select.appendChild(option);
				select.appendChild(option1);
				if({{json_encode($date->Triple)}})
				select.appendChild(option2);
			          
				

				select1.appendChild(option4);
				if({{json_encode($date->preenfant)}}!== null)
				{
				
				select1.appendChild(option5);
			
				}
                 
				
				select2.appendChild(option8);
				
				if({{json_encode($date->emeenfant)}}!== null)
				{
				select2.appendChild(option9);
				select2.appendChild(option10);
				
				}

				select3.appendChild(option12);
				if({{json_encode($date->bébé)}} !== null)
				{
				select3.appendChild(option13);
				select3.appendChild(option14);
				
				}

				

				var tbodyRef = document.getElementById('myTable').getElementsByTagName('tbody')[0];

				var newRow = tbodyRef.insertRow();

                                   // Insert a cell at the end of the row
                                    var newCell = newRow.insertCell();
							        var newCell2 = newRow.insertCell();
									var newCell3 = newRow.insertCell();
									var newCell4 = newRow.insertCell();
									var newCell5 = newRow.insertCell();
									if(variableoption.length>0)
									var newCell6 = newRow.insertCell();

									newCell.appendChild(select);
                                    newCell2.appendChild(select1);
									newCell3.appendChild(select2);
									newCell4.appendChild(select3);
									newCell5.appendChild(select4);
									if(variableoption.length>0)
									newCell6.appendChild(select5);

			}
		 }

		function chamber(nb)
		{
			const expr = nb.value;
          switch (expr) {
         case '1':
			vidertable();
			chargertable(1);

			calculeadulte()
			
            break;
         case '2':
			
			vidertable();
			chargertable(2);
			calculeadulte()
			
        break;

		case '3':
			vidertable();
			chargertable(3);	
			calculeadulte()
			
		 break;

		 case '4':
			vidertable();
		 chargertable(4);	
		 calculeadulte()
			
	    break;
			
		}

		}
		 

		function calculeadulte(nbadulte)
		{
			var somme=0;
			var nbadulte = document.querySelectorAll('.nbadulte')
			var nberenfant = document.querySelectorAll('.nberenfant')
			var nbemeenfant=document.querySelectorAll('.nbemeenfant')
			var nbbebe=document.querySelectorAll('.nbbebe')
			var vu=document.querySelectorAll('.vu')
			var option=document.querySelectorAll('.option')

		

		 for(i=0;i<nbadulte.length;i++)
		 {
			 
			if({{json_encode($date->singel)}})
			{
			if(nbadulte[i].options[nbadulte[i].selectedIndex].value==1)
			{
              somme=somme+{{json_encode($date->singel)}}+{{json_encode($date->deuble)}}
			}
		 }
			if(nbadulte[i].options[nbadulte[i].selectedIndex].value==2)
			{
              if({{json_encode($sejour->categorie_id)}}==1 &&{{json_encode($sejour->pays_id)}}==1 )

                           somme=somme+({{$date->deuble}})
else
somme=somme+({{$date->deuble}})*2
			}
			if({{json_encode($date->Triple)}})
				{
			if(nbadulte[i].options[nbadulte[i].selectedIndex].value==3)
			{
				
              somme=somme+({{json_encode($date->Triple)}}*3)
				
			}
		}
			
	

		 }
		 if({{json_encode($date->preenfant)}})
				{
		 for(i=0;i<nberenfant.length;i++)
		 {
			somme=somme+(nberenfant[i].options[nberenfant[i].selectedIndex].value*{{json_encode($date->preenfant)}});
		 }
				}
         
				if({{json_encode($date->emeenfant)}})
				{
		 for(i=0;i<nbemeenfant.length;i++)
		 {

			somme=somme+(nbemeenfant[i].options[nbemeenfant[i].selectedIndex].value*{{json_encode($date->emeenfant)}});

		 }
				}

		 

				if({{json_encode($date->bébé)}})
		    {
		     for(i=0;i<nbbebe.length;i++)
		    {

			somme=somme+(nbbebe[i].options[nbbebe[i].selectedIndex].value*{{json_encode($date->bébé)}});

		    }

			
				
		   }



		   for(i=0;i<vu.length;i++)
		    {

			somme=somme+parseInt(vu[i].options[vu[i].selectedIndex].value)*{{json_encode($sejour->nuit)}};

		    }

			for(i=0;i<option.length;i++)
		    {

			somme=somme+parseInt(option[i].options[option[i].selectedIndex].value)

		    }

        
		 document.getElementById('totale').innerHTML=somme;
		 document.getElementById('totalev').value=somme;
		console.log(document.getElementById('totalev').value)

		}
				
		function myFunction(x) {
			var table = document.getElementById('myTable');

  if (x.matches) { // If media query matches
	table.classList.remove('table');
	table.classList.remove('table-bordered');
	table.classList.remove('border-top');
	table.classList.remove('table-striped');
	table.classList.remove('mb-0');

table.classList.remove('text-nowrap');

	
	
  } else {
	table.classList.add('table');
	table.classList.add('table-bordered');
	table.classList.add('border-top');
	table.classList.add('table-striped');
	table.classList.add('mb-0');
table.classList.add('text-nowrap');

	
	
  }
}

var x = window.matchMedia("(max-width: 700px)")
myFunction(x) // Call listener function at run time
x.addListener(myFunction) // Attach listener function on state changes

	

		</script>
    @endsection
