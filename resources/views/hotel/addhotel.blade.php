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
		<div class="page">
			<div class="page-main h-100">
				 <!-- Sidebar menu-->
				@include('admin.menuleft',['reservations'=>App\Reservation::where('statut','En traitement')->orderBy('id','desc')->get(),'user'=>App\User::where('id',(Auth::user()->id))->first(),'Surmesure'=>App\Surmesure::where('statut',0)->orderBy('id','desc')->get()])
                     <!-- Sidebar menu-->
                     <!-- Sidebar menu-->

				<!--app content-->
				<div style="padding: 10px" class="app-content">
                <div class="side-app">
						<div class="page-header">

							<h4 class="page-title">Ajoute Hôtel</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="side-menu__icon fa fa-building"></i> Hôtel</a></li>
								<li class="breadcrumb-item active" aria-current="page">Ajoute</li>
							</ol>
						</div>
						@include('error.alert')

					</div>
					<form action="{{route('hotel.store')}}" method="POST" enctype="multipart/form-data">
					@csrf
					<div class="row">


							<div class="col-xl-8">
								<div class="card m-b-20">
									<div class="card-header">
										<h3 class="card-title">Les information</h3>
									</div>
									<div class="card-body">

											<div class="form-group">
												<label class="form-label" for="exampleInputname">Nom</label>
												<input type="text" required class="form-control" name="nom"   id="exampleInputname" placeholder="Enter Nom">
											</div>
											<div class="form-group">
												<label class="form-label">Description</label>
												<textarea name="description" required  class="form-control" cols="30" rows="4"></textarea>
											</div>

											<div class="form-group">
												<label class="form-label">Contenu</label>
												<textarea required id="a11ychecker" name="contenu">

												</textarea>
																	</div>
											<div class="form-group">
												<label class="form-label" for="exampleInputname">Telephone</label>
												<input type="text" class="form-control"   name="telephone" id="exampleInputname" placeholder="Enter telephone">
											</div>
											<div class="form-group">
												<label class="form-label" for="exampleInputPassword2">Video</label>
												<input  type="text" class="form-control"  name="video" placeholder=" Enter url">
											</div>
											<div class="form-group">
												<label class="form-label">Classment </label>
												<input  type="Number" class="form-control"  required  name="classment" min="1" max="5" placeholder="classment">
											</div>
											<div class="form-group">
												<label class="form-label">Prix </label>
												<input  type="text" class="form-control" required   name="prix"  placeholder="Prix">
											</div>
											<div class="form-group">
												<label class="form-label">Par </label>
												<input  type="etxt" class="form-control" required  name="par" placeholder="par">
											</div>
											  <div class="form-row ">
                                                <div class="form-group col-md-4">
												<label class="form-label" for="exampleInputPassword2">Jour</label>
												<input  type="number"  class="form-control" min="1"  name="jour" placeholder=" Enter url">
											</div>
                                            <div class="form-group col-md-4">
												<label class="form-label" for="exampleInputPassword2">Nuit</label>
												<input  type="number" class="form-control" min="0"   name="nuit" placeholder=" Enter url">
											</div>
                                            </div>
                                             <div class="form-row ">
                                                <div class="form-group col-md-4">
												<label class="form-label" for="exampleInputPassword2">Jusqu'a</label>
												<input  type="date"  class="form-control"    name="jusqua" placeholder=" Enter url">
											</div>
											</div>




									</div>
								</div>
							</div>
							<div class="col-lg-5 col-xl-4">
								<div class="card card-profile">
								<div class="col-xl-12" style="padding:20px">
												<input type="file"   class="dropify"  required name="imagebanner" data-height="180" />
											</div>
								</div>
								<div class="card p-5 ">
									<div class="card-title">
									Les options
									</div>
									<div class="media-list">

										<!-- media -->

										<!-- media -->
										<div class="media mt-3 pb-2">

										<label class="custom-control custom-checkbox">
															<input type="checkbox" class="custom-control-input" name="boit" value="1">
															<span class="custom-control-label">Boit</span>
														</label>
											</div>
											<div class="media mt-3 pb-2">

											<label class="custom-control custom-checkbox">
																<input type="checkbox" class="custom-control-input" name="wifi" value="1">
																<span class="custom-control-label">Wifi</span>
															</label>
												</div>
												<div class="media mt-3 pb-2">

											<label class="custom-control custom-checkbox">
																<input type="checkbox" class="custom-control-input" name="salle" value="1">
																<span class="custom-control-label">Salle de sport</span>
															</label>
												</div>
												<div class="media mt-3 pb-2">

											<label class="custom-control custom-checkbox">
																<input type="checkbox" class="custom-control-input" name="piscine" value="1">
																<span class="custom-control-label">Piscine</span>
															</label>
												</div>
												<div class="media mt-3 pb-2">

											<label class="custom-control custom-checkbox">
																<input type="checkbox" class="custom-control-input" name="jardin" value="1">
																<span class="custom-control-label">Jardin</span>
															</label>
												</div>
											<!-- media-body -->
										</div>
										<!-- media -->

										<!-- media -->

									</div>
									<!-- media-list -->
									<button type="submit"  class="btn btn-primary btn-block">Ajoute Hôtel</button>
								</div>



							</div>

							<div style="margin-top:-3%" class="col-xl-8">
								<div class="card m-b-20">
									<div class="card-header">
										<h3 class="card-title">Localisation</h3>
									</div>
									<div class="card-body">

											<div class="form-group">
												<label class="form-label" for="exampleInputname">Adresse</label>
												<input type="text" class="form-control" name="adresse" id="exampleInputname" placeholder="Enter Adresse">
											</div>
											<div class="form-row">

												<div class="form-group col-md-4" data-select2-id="select2-data-40-cy6w">
													<label for="inputState" class="col-form-label">pays</label>
													<select id="selectpays" required   name="idpays" class="form-control ">
															<option value="" selected>choix pays</option>

															@foreach($pays as $pay)
															<option value="{{$pay->id}}" >{{$pay->nom}}</option>
														    @endforeach
														</select>
												</div>
												<div class="form-group col-md-4" data-select2-id="select2-data-40-cy6w">
													<label for="inputState" class="col-form-label">ville</label>
													<select id="selectpays"  required name="idville" class="form-control ">
															<option value=""   selected>choix Ville</option>

															@foreach($villes as $ville)
															<option value="{{$ville->id}}" >{{$ville->nom}}</option>
														    @endforeach

														</select>
												</div>
											</div>







									</div>
								</div>
							</div>
							<div class="col-xl-8">
								<div class="card m-b-20">
									<div class="card-header">
										<h3 class="card-title">Social Media</h3>
									</div>
									<div class="card-body">

										<div class="form-group">
												<label class="form-label" for="exampleInputname">Email</label>
												<input type="email" class="form-control" name="email" id="exampleInputname" placeholder="Enter email">
											</div>
											<div class="form-group">
												<label class="form-label" for="exampleInputname">facbook</label>
												<input type="text" class="form-control" name="facbook" id="exampleInputname" placeholder="Enter facbook">
											</div>
											<div class="form-group">
												<label class="form-label" for="exampleInputname">Instagram</label>
												<input type="text" class="form-control" name="Instagram" id="exampleInputname" placeholder="Enter Instagram">
											</div>


									</div>
								</div>
							</div>

							<div class="col-xl-8">
								<div class="card m-b-20">
									<div class="card-header">
										<h3 class="card-title">images</h3>
										<button onClick="add()" style="margin-left:80% !important;" data-toggle="modal" data-target="#exampleModal3" type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i></button>

									</div>
									<div class="card-body">
									<table id="myTable" class="table card-table table-vcenter text-nowrap table-primary mb-0">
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
											<h3 class="card-title">L'offre comprend :</h3>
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

						


							<!-- end col -->
							<script src="https://cdn.tiny.cloud/1/bga4s5jak974zjrt73cq88hmqkf54hjvyku8zna17kg0ioj0/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>


			  </div>
			</form>
					@include('admin.footer')
					<script>

					var v=0;
					function add(){

			var td = document.createElement("td");
			var input = document.createElement("input");
			var button = document.createElement("button");
			var i = document.createElement("i");

                  v++
			input.setAttribute("name", "image["+v+"]");
			input.className ="dropify";
			input.type="file"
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


									// Append a text node to the cell
									var newText = document.createTextNode('new row');
									newCell.appendChild(input);
									newCell2.appendChild(button);


		}

		function sup(row){
			var p = row.parentNode.parentNode.rowIndex;
                        var table = document.getElementById('myTable');
                            table.deleteRow(p);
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
function supincluded(row){
	var p = row.parentNode.parentNode.rowIndex;
	 var table = document.getElementById('myTableincluded');
			 table.deleteRow(p);
		}


		 function supd(row){
			 var p = row.parentNode.parentNode.rowIndex;
													var table = document.getElementById('myTabled');
															table.deleteRow(p);
						}

					</script>
					<script type="text/javascript">


				tinymce.init({
				selector: 'textarea#a11ychecker',
				plugins: 'a11ychecker advcode table advlist lists image media anchor hr link autoresize',
				toolbar: 'a11ycheck | formatselect bold forecolor backcolor | bullist numlist | link image media anchor | table | code',
				a11y_advanced_options: true,
				a11ychecker_html_version: 'html5',
				a11ychecker_level: 'aaa',
				content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
				});
				tinymce.init({
				selector: '',
				plugins: 'a11ychecker',
				toolbar: 'a11ycheck'
				});



					</script>




                    @endsection
