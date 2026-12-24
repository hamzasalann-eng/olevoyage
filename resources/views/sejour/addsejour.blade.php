@extends('admin.htmladmin')
@section('content')

<!--Loader-->
		<div id="global-loader" class="bg-primary">
			<div class="loader-svg-img">
				<img src="../../assets/images/brand/2.png" class="" alt="">
				<div class="flight-icon"><i class="fa fa-plane"></i></div>
			</div>
		</div>
		<!--/Loader-->

		<!-- Section -->
		<div style="padding: 10px" class="page">
			<div class="page-main h-100">
				 <!-- Sidebar menu-->
			@include('admin.menuleft',['reservations'=>App\Reservation::where('statut','En traitement')->limit(10)->orderBy('id','desc')->get(),'user'=>App\User::where('id',(Auth::user()->id))->first(),'Surmesure'=>App\Surmesure::where('statut',0)->orderBy('id','desc')->get()])

                     <!-- Sidebar menu-->

				<!--app content-->
				<div class="app-content">
                <div class="side-app">
						<div class="page-header">

							<h4 class="page-title">Ajoute Sejour</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="side-menu__icon fa fa-building"></i> Séjour</a></li>
								<li class="breadcrumb-item active" aria-current="page">Ajoute</li>
							</ol>
						</div>
						@include('error.alert')

					</div>
					<form action="{{route('sejour.store')}}" method="POST" enctype="multipart/form-data">
					@csrf
					<div class="row">


							<div class="col-xl-8">
								<div class="card m-b-20">
									<div class="card-header">
										<h3 class="card-title">Les information</h3>
									</div>
									<div class="card-body">

											<div class="form-group">
												<label class="form-label" for="exampleInputname">Titre</label>
												<input type="text" required class="form-control" name="titre"   id="exampleInputname" placeholder="Enter Nom">
											</div>
											<div class="form-group">
												<label class="form-label">Description</label>
												<div class="">
                                <input name="description" required class="form-control" >
                        </div>

											</div>

											<div class="form-group">
												<label class="form-label">Contenu</label>

					<div class="">	

		 <!--osm start-->
<!DOCTYPE html>
<html>
  <head>
 <!-- Place the first <script> tag in your HTML's <head> -->
<script src="https://cdn.tiny.cloud/1/u6dctb8cyiiqlanjfegd0rafygbp0h786gj3lpsp9157mvy4/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
<script>
  tinymce.init({
    selector: 'textarea',
    plugins: [
      // Core editing features
      'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'image', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
      // Your account includes a free trial of TinyMCE premium features
      // Try the most popular premium features until Jun 13, 2025:
      'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'editimage', 'advtemplate', 'ai', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown','importword', 'exportword', 'exportpdf'
    ],
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
    tinycomments_mode: 'embedded',
    tinycomments_author: 'Author name',
    mergetags_list: [
      { value: 'First.Name', title: 'First Name' },
      { value: 'Email', title: 'Email' },
    ],
    ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
  });
</script>
  <textarea name="contenu">
      By hamza
    </textarea>



 <!-- osm end -->

	</div>



											</div>

											<div class="form-group">
												<label class="form-label" for="exampleInputPassword2">Video</label>
												<input  type="text" class="form-control"  name="video" placeholder=" Enter url">
											</div>
                                            <div class="form-group">
												<label class="form-label" required for="exampleInputPassword2">Prix</label>
												<input  type="number" class="form-control"  name="prix" placeholder=" Enter url">
<label class="mt-2">Acompte par personne (DH)
<input type="number" min="0" name="acompte" class="form-control" value="{{ old('acompte',$sejour->acompte ?? '') }}"></label>
											</div>
                                            <div class="form-group">
												<label class="form-label" for="exampleInputPassword2">Promo</label>
												<input  type="number" class="form-control"  name="promo" placeholder=" Enter url">
											</div>


                                            <div class="form-group" data-select2-id="select2-data-40-cy6w">
													<label for="inputState" class="col-form-label">Categorie</label>
													<select id="selectpays" required   name="idcat" class="form-control ">
															<option value="" selected>choix categorie</option>

															@foreach($categories as $categorie)
															<option value="{{$categorie->id}}" >{{$categorie->nom}}</option>
														    @endforeach
														</select>
												</div>
                                                <div class="form-row ">
                                                <div class="form-group col-md-4">
												<label class="form-label" for="exampleInputPassword2">max personne</label>
												<input  type="number" class="form-control" min="1"  name="maxp" placeholder=" Enter url">
											</div>
                                            <div class="form-group col-md-4">
												<label class="form-label" for="exampleInputPassword2">min personne</label>
												<input  type="number" class="form-control" min="1"   name="minp" placeholder=" Enter url">
											</div>
                                            </div>

                                            <div class="form-row ">
                                                <div class="form-group col-md-4">
												<label class="form-label" for="exampleInputPassword2">Jour</label>
												<input  type="number" required class="form-control" min="1"  name="jour" placeholder=" Enter url">
											</div>
                                            <div class="form-group col-md-4">
												<label class="form-label" for="exampleInputPassword2">Nuit</label>
												<input  type="number" class="form-control" min="0"   name="nuit" placeholder=" Enter url">
											</div>
                                            </div>

									</div>
								</div>
							</div>
							<div class="col-lg-5 col-xl-4">
								<div class="card card-profile">
								<div class="col-xl-12" style="padding:20px">
												<input type="file"  required  class="dropify"  name="imagebanner" data-height="180" />
											</div>
								</div>
								<div class="card p-5 ">
                            <div class="card-title">
                            Transport
                            </div>
                            <div class="media-list">

                                <!-- media -->

                                <!-- media -->
                                <div class="media mt-3 pb-2">

                                <label class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" name="car" value="1">
                                                    <span class="custom-control-label">Car</span>
                                                </label>
                                    </div>
                                    <div class="media mt-3 pb-2">

                                    <label class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" name="avion" value="1">
                                                        <span class="custom-control-label">Avion</span>
                                                    </label>
                                        </div>
                                        <div class="media mt-3 pb-2">

                                    <label class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" name="bateau" value="1">
                                                        <span class="custom-control-label">Bateau</span>
                                                    </label>
                                        </div>


                                    <!-- media-body -->
                                </div>
                                <!-- media -->

                                <!-- media -->

                            </div>
                            <!-- media-list -->
                            <div class="form-group col-md-4">
												<label class="form-label" for="code_sejour">Code Sejour</label>
												<input  type="text" class="form-control"    name="code_sejour" placeholder=" code sejour">
											</div>
                            <button type="submit"  class="btn btn-primary btn-block">Ajoute Séjour</button>
                        </div>
                            <!-- media-list -->
                       



							</div>




                            <div class="row">


                    <div class="col-xl-8">
                        <div class="card m-b-20">
                            <div class="card-header">
                                <h3 class="card-title">Localisation</h3>
                            </div>
                            <div class="card-body">

							<div class="form-group" data-select2-id="select2-data-40-cy6w">
													<label for="inputState" class="col-form-label">Pays</label>
													<select required id="selectpays"   name="idpays" class="form-control ">
															<option value="" selected>choix Pays</option>

															@foreach($pays as $value)
															<option value="{{$value->id}}" >{{$value->nom}}</option>
														    @endforeach
														</select>
												
                                  

                                    

                            </div>

                            <div class="form-group" data-select2-id="select2-data-40-cy6w">
													<label for="inputState" class="col-form-label">Ville</label>
													<select required id="selectpays"   name="idville" class="form-control ">
															<option value="" selected>choix Ville</option>

															@foreach($villes as $ville)
															<option value="{{$ville->id}}" >{{$ville->nom}}</option>
														    @endforeach
														</select>
												</div>
                                  

                                    

                            </div>
                        </div>
                    </div>
                   



                   <div class="col-xl-12">
								<div class="card m-b-20">
									<div class="card-header">
										<h3 class="card-title">Les Dates</h3>
										<button onClick="add()" style="margin-left:80% !important;" data-toggle="modal" data-target="#exampleModal3" type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i></button>
									</div>
									<div class="card-body">
									<table id="myTable" class="table card-table table-vcenter text-nowrap table-primary mb-0">
											<thead class="bg-primary text-white">
												<tr>
													<th class="text-white">date debut</th>
                                                    <th class="text-white">date fin </th>
												   <th class="text-white">FORM</th>
												    <th class="text-white">SINGLE</th>
												    <th class="text-white"> DOUBLE</th>
													<th class="text-white"> TRIPLE</th>
													<th class="text-white"> QUADRUPLE</th>
<th class="text-white"> QUINTUPLE</th>
													<th class="text-white">1ER ENFANT</th>
													<th class="text-white">2ÈME ENFANT</th>
													<th class="text-white">BÉBÉ</th>
													<th class="text-white">companie</th>
													<th class="text-white">Action</th>

												</tr>
											</thead>
											<tbody>

											</tbody>
											</table>
									</div>
								</div>
							</div>

                            <div class="col-xl-8">
								<div class="card m-b-20">
									<div class="card-header">
										<h3 class="card-title">Les images</h3>
										<button onClick="addimage()" style="margin-left:80% !important;" data-toggle="modal" data-target="#exampleModal3" type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i></button>

									</div>
									<div class="card-body">
									<table id="myTableimg" class="table card-table table-vcenter text-nowrap table-primary mb-0">
											<thead class="bg-primary text-white">
												<tr>
													<th class="text-white">image</th>
													<th class="text-white">action</th>

												</tr>
											</thead>
											<tbody>

											</tbody>
											</table>
									</div>
								</div>
							</div>
                            <div class="col-xl-8">
								<div class="card m-b-20">
									<div class="card-header">
										<h3 class="card-title">Les Tarifs</h3>
										<button onClick="addtarif()" style="margin-left:80% !important;" data-toggle="modal" data-target="#exampleModal3" type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i></button>

									</div>
									<div class="card-body">
									<table id="myTabletarif" class="table card-table table-vcenter text-nowrap table-primary mb-0">
											<thead class="bg-primary text-white">
												<tr>
													<th class="text-white">name</th>
													<th class="text-white">prix</th>
                                                    <th class="text-white">Action</th>

												</tr>
											</thead>
											<tbody>

											</tbody>
											</table>
									</div>
								</div>
							</div>
							<div class="col-xl-8">

</div>
							<div class="col-xl-8">
									<div class="card m-b-20">
										<div class="card-header">
											<h3 class="card-title">Les included</h3>
											<button onClick="addincluded()" style="margin-left:80% !important;" data-toggle="modal" data-target="#exampleModal3" type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i></button>
										</div>
										<div class="card-body">
										<table id="myTableincluded" class="table card-table table-vcenter text-nowrap table-primary mb-0">
												<thead class="bg-primary text-white">
													<tr>
														<th class="text-white">name</th>

	                          <th class="text-white">Action</th>

													</tr>
												</thead>
												<tbody>

												</tbody>
												</table>
										</div>
									</div>
								</div>

            <div class="col-xl-8">
								<div class="card m-b-20">
									<div class="card-header">
										<h3 class="card-title">Les excursion</h3>
										<button onClick="addexcursion()" style="margin-left:80% !important;" data-toggle="modal" data-target="#exampleModal3" type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i></button>

									</div>
									<div class="card-body">
									<table id="myTableexcursion" class="table card-table table-vcenter text-nowrap table-primary mb-0">
											<thead class="bg-primary text-white">
												<tr>
													<th class="text-white">name</th>
													<th class="text-white">prix</th>
                                                    <th class="text-white">Action</th>

												</tr>
											</thead>
											<tbody>

											</tbody>
											</table>
									</div>
								</div>
							</div>


							<div class="col-xl-8">
									<div class="card m-b-20">
										<div class="card-header">
											<h3 class="card-title">Les lieux de Depart</h3>
											<button onClick="addlieux()" style="margin-left:80% !important;" data-toggle="modal" data-target="#exampleModal3" type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i></button>
										</div>
										<div class="card-body">
										<table id="myTablieux" class="table card-table table-vcenter text-nowrap table-primary mb-0">
												<thead class="bg-primary text-white">
													<tr>
														<th class="text-white">Lienx</th>
														<th class="text-white">Heurs</th>
															<th class="text-white">Action</th>

													</tr>
												</thead>
												<tbody>

												</tbody>
												</table>
										</div>
									</div>
								</div>


                    <!-- end col -->

      </div>






							<!-- end col -->

			  </div>


			</form>
					@include('admin.footer')
					

	<script>

					var v=0;

					function add(){

			var td = document.createElement("td");
			var input = document.createElement("input");
            var input2 = document.createElement("input");
						var input3 = document.createElement("textarea");
						var input4 = document.createElement("input");
							var input5 = document.createElement("input");
							var input6 = document.createElement("input");
							var input7 = document.createElement("input");
							var input8 = document.createElement("input");
							var input9 = document.createElement("input");
							var input10 = document.createElement("input");
var input11 = document.createElement("input");
var input12 = document.createElement("input");


			var button = document.createElement("button");
			var i = document.createElement("i");
                  v++
			input3.setAttribute("name", "form["+v+"]");
			input3.className ="dropify";
			input3.type="text"
			input3.className="form-control ";

			input4.setAttribute("name", "singel["+v+"]");
			input4.className ="dropify";
			input4.type="text"
			input4.className="form-control ";

			input5.setAttribute("name", "double["+v+"]");
			input5.className ="dropify";
			input5.type="text"
			input5.className="form-control ";

			input6.setAttribute("name", "TRIPLE["+v+"]");
			input6.className ="dropify";
			input6.type="text"
			input6.className="form-control ";

			input7.setAttribute("name", "QUADRUPLE["+v+"]");
			input7.className ="dropify";
			input7.type="text"
			input7.className="form-control ";

                        input12.setAttribute("name", "QUINTETTE["+v+"]");
			input12.className ="dropify";
			input12.type="text"
			input12.className="form-control ";

			input8.setAttribute("name", "preENFANT["+v+"]");
			input8.className ="dropify";
			input8.type="text"
			input8.className="form-control ";

			input9.setAttribute("name", "emeENFANT["+v+"]");
			input9.className ="dropify";
			input9.type="text"
			input9.className="form-control ";

			input10.setAttribute("name", "bebe["+v+"]");
			input10.className ="dropify";
			input10.type="text"
			input10.className="form-control ";

	        input11.setAttribute("name", "companie["+v+"]");
			input11.className ="dropify";
			input11.type="file";
                      input11.className="form-control ";
		

			

			input.setAttribute("name", "datesd["+v+"]");
			input.className ="dropify";
			input.type="date"
			input.className="form-control fc-datepicker hasDatepicker";

            input2.setAttribute("name", "datesf["+v+"]");
			input2.className ="dropify";
			input2.type="date"
            input2.className="form-control fc-datepicker hasDatepicker";
			i.className="fa fa-trash-o"
			button.setAttribute("onClick", "sup(this)");

			button.className ="btn btn-danger remove";

			button.appendChild(i);

			var tbodyRef = document.getElementById('myTable').getElementsByTagName('tbody')[0];

                                   // Insert a row at the end of table
                                  var newRow = tbodyRef.insertRow();

                                   // Insert a cell at the end of the row
                                var newCell = newRow.insertCell();
							                    	var newCell2 = newRow.insertCell();
                                var newCell3 = newRow.insertCell();
																var newCell4 = newRow.insertCell();
																var newCell5 = newRow.insertCell();
																var newCell6 = newRow.insertCell();
																var newCell7 = newRow.insertCell();
                                                                                                                             var newCell14 = newRow.insertCell();
																var newCell8 = newRow.insertCell();
																var newCell9 = newRow.insertCell();
																var newCell10 = newRow.insertCell();
																var newCell11 = newRow.insertCell();
																var newCell12 = newRow.insertCell();
									// Append a text node to the cell
									var newText = document.createTextNode('new row');
									newCell.appendChild(input);
                                                                        newCell2.appendChild(input2);
									newCell3.appendChild(input3);
										newCell4.appendChild(input4);
											newCell5.appendChild(input5);
											newCell6.appendChild(input6);
											newCell7.appendChild(input7);
newCell14.appendChild(input12);
											newCell8.appendChild(input8);
											newCell9.appendChild(input9);
											newCell10.appendChild(input10);
													newCell11.appendChild(input11);
												newCell12.appendChild(button);

		}


		var im=0;
        function addimage(){

                    var td = document.createElement("td");
                    var input = document.createElement("input");
                    var button = document.createElement("button");
                    var i = document.createElement("i");
                          im++
                    input.setAttribute("name", "images["+im+"]");
                    input.className ="dropify";
                    input.type="file"
                    input.className="form-control";
                    i.className="fa fa-trash-o"
                    button.setAttribute("onClick", "supimg(this)");

                    button.className ="btn btn-danger remove";

                    button.appendChild(i);

                    var tbodyRef = document.getElementById('myTableimg').getElementsByTagName('tbody')[0];

                                           // Insert a row at the end of table
                                          var newRow = tbodyRef.insertRow();

                                           // Insert a cell at the end of the row
                                        var newCell = newRow.insertCell();
                                        var newCell2 = newRow.insertCell();


                                            // Append a text node to the cell
                                            var newText = document.createTextNode('new row');
                                            newCell.appendChild(input);
                                            newCell2.appendChild(button);


                }

														var t=0
                function addtarif(){

                    var td = document.createElement("td");
                    var input1 = document.createElement("input");
                    var input2 = document.createElement("input");
                    var button = document.createElement("button");
                    var i = document.createElement("i");

                          t++
                    input1.setAttribute("name", "nomt["+t+"]");
                    input1.className ="dropify";
                    input1.type="text"
                    input1.className="form-control";

                    input2.setAttribute("name", "prixt["+t+"]");
                    input2.className ="dropify";
                    input2.type="text"
                    input2.className="form-control";
                    i.className="fa fa-trash-o"
                    button.setAttribute("onClick", "suptarif(this)");

                    button.className ="btn btn-danger remove";

                    button.appendChild(i);

                    var tbodyRef = document.getElementById('myTabletarif').getElementsByTagName('tbody')[0];

                                           // Insert a row at the end of table
                                          var newRow = tbodyRef.insertRow();

                                           // Insert a cell at the end of the row
                                        var newCell = newRow.insertCell();
                                        var newCell2 = newRow.insertCell();
                                        var newCell3 = newRow.insertCell();


                                            // Append a text node to the cell
                                            var newText = document.createTextNode('new row');
                                            newCell.appendChild(input1);
                                            newCell2.appendChild(input2);
                                            newCell3.appendChild(button);


                }
								var e=0;
                function addexcursion(){

                    var td = document.createElement("td");
                    var input1 = document.createElement("input");
                    var input2 = document.createElement("input");
                    var button = document.createElement("button");
                    var i = document.createElement("i");

                          e++
                    input1.setAttribute("name", "excursionnom["+e+"]");
                    input1.className ="dropify";
                    input1.type="text"
                    input1.className="form-control";

                    input2.setAttribute("name", "excursionprix["+e+"]");
                    input2.className ="dropify";
                    input2.type="text"
                    input2.className="form-control";
                    i.className="fa fa-trash-o"
                    button.setAttribute("onClick", "supexcursion(this)");

                    button.className ="btn btn-danger remove";

                    button.appendChild(i);

                    var tbodyRef = document.getElementById('myTableexcursion').getElementsByTagName('tbody')[0];

                                           // Insert a row at the end of table
                                          var newRow = tbodyRef.insertRow();

                                           // Insert a cell at the end of the row
                                        var newCell = newRow.insertCell();
                                        var newCell2 = newRow.insertCell();
                                        var newCell3 = newRow.insertCell();


                                            // Append a text node to the cell
                                            var newText = document.createTextNode('new row');
                                            newCell.appendChild(input1);
                                            newCell2.appendChild(input2);
                                            newCell3.appendChild(button);


                }






                    var  inc=0
         function addincluded(){
						var td = document.createElement("td");
						var input = document.createElement("input");

						var button = document.createElement("button");
						var i = document.createElement("i");

												inc++
						input.setAttribute("name", "includeds["+inc+"]");
						input.className ="dropify";
						input.type="text"
						input.className="form-control";

						i.className="fa fa-trash-o"
						button.setAttribute("onClick", "supincluded(this)");

						button.className ="btn btn-danger remove";

						button.appendChild(i);

						var tbodyRef = document.getElementById('myTableincluded').getElementsByTagName('tbody')[0];

																				 // Insert a row at the end of table
																				var newRow = tbodyRef.insertRow();

																				 // Insert a cell at the end of the row
																			var newCell = newRow.insertCell();
																					var newCell2 = newRow.insertCell();



												// Append a text node to the cell
												var newText = document.createTextNode('new row');
												newCell.appendChild(input);

												newCell2.appendChild(button);


					}


					var l=0;
					function addlieux(){

							var td = document.createElement("td");
							var input1 = document.createElement("input");
							var input2 = document.createElement("input");
							var button = document.createElement("button");
							var i = document.createElement("i");

										l++
							input1.setAttribute("name", "lieuxs["+l+"]");
							input1.className ="dropify";
							input1.type="text"
							input1.className="form-control";

							input2.setAttribute("name", "heur["+l+"]");
							input2.className ="dropify";
							input2.type="text"
							input2.className="form-control";
							i.className="fa fa-trash-o"
							button.setAttribute("onClick", "suplieux(this)");

							button.className ="btn btn-danger remove";

							button.appendChild(i);

							var tbodyRef = document.getElementById('myTablieux').getElementsByTagName('tbody')[0];

																		 // Insert a row at the end of table
																		var newRow = tbodyRef.insertRow();

																		 // Insert a cell at the end of the row
																	var newCell = newRow.insertCell();
																	var newCell2 = newRow.insertCell();
																	var newCell3 = newRow.insertCell();


																			// Append a text node to the cell
																			var newText = document.createTextNode('new row');
																			newCell.appendChild(input1);
																			newCell2.appendChild(input2);
																			newCell3.appendChild(button);


					}



		function sup(row){
			var p = row.parentNode.parentNode.rowIndex;
                        var table = document.getElementById('myTable');
                            table.deleteRow(p);
					 }
                     function supimg(row){
			var p = row.parentNode.parentNode.rowIndex;
                        var table = document.getElementById('myTableimg');
                            table.deleteRow(p);
					 }
                     function suptarif(row){
			var p = row.parentNode.parentNode.rowIndex;
                        var table = document.getElementById('myTabletarif');
                            table.deleteRow(p);
					 }
                     function supexcursion(row){
			var p = row.parentNode.parentNode.rowIndex;
                        var table = document.getElementById('myTableexcursion');
                            table.deleteRow(p);
					 }



					 function supincluded(row){
             var p = row.parentNode.parentNode.rowIndex;
							var table = document.getElementById('myTableincluded');
									table.deleteRow(p);
               }

							 function suplieux(row){
									var p = row.parentNode.parentNode.rowIndex;
									var table = document.getElementById('myTablieux');
											table.deleteRow(p);
										}
					</script>

					



                    @endsection
	