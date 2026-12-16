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
				@include('admin.menuleft',['reservations'=>App\Reservation::where('statut','En traitement')->orderBy('id','desc')->get(),'user'=>App\User::where('id',(Auth::user()->id))->first(),'Surmesure'=>App\Surmesure::where('statut',0)->orderBy('id','desc')->get()])

                     <!-- Sidebar menu-->

				<!--app content-->
				<div class="app-content">
                <div class="side-app">
						<div class="page-header">

							<h4 class="page-title">Sejour</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="side-menu__icon fa fa-building"></i> Sejour</a></li>
								<li class="breadcrumb-item active" aria-current="page">Modifer</li>
							</ol>
						</div>
						@include('error.alert')

					</div>
					<form action="{{route('sejour.update',['sejour'=>$sejour->id])}}" method="POST" enctype="multipart/form-data">
						@method('PUT')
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
												<input type="text" class="form-control" name="titre" value="{{$sejour->titre}}"   id="exampleInputname" placeholder="Enter Nom">
											</div>
											<div class="form-group">
												<label class="form-label">Description</label>
												<textarea name="description"  class="form-control" cols="30" rows="4">{{$sejour->description}}</textarea>
											</div>
											<div class="form-group">
												<label class="form-label">Contenu</label>



														
		 <!--osm start-->

         <!DOCTYPE html>
         <html>
             <head>
                 <!-- Global site tag (gtag.js) - Google Analytics -->
          
                 <script>
                     window.dataLayer = window.dataLayer || [];
                     function gtag() {
                         dataLayer.push(arguments);
                     }
                     gtag('js', new Date());
                     gtag('config', 'UA-90418475-8');
                 </script>
                 <link rel="manifest" href="/pwamaker.com.json"/>
                 <script src="/js/pace/pace.min.js"></script>
                 <link href="/js/pace/themes/blue/pace-theme-minimal.css" rel="stylesheet"/>
                 <!-- HEAD -->
                 <meta name="viewport" content="width=device-width, initial-scale=1"/>
                 <meta charset="utf-8"/>
                 <title>HTMEditor - Author</title>
                 <meta name="description" content="The HTMEditor Online.">
                 <meta name="keywords" content="HTMEditor, HTML Editor, Author.">
                 <meta name="author" content="htmeditor.com">
                 <meta name="robots" content="index,follow"/>
                 <meta name="googlebot" content="index,follow"/>
                 <link rel="stylesheet" href="/css/style.css"/>
                 <meta property="og:url" content="htmeditor.com"/>
                 <meta property="og:type" content="website"/>
                 <meta property="og:title" content="HTMEditor - Author"/>
                 <meta property="og:description" content="The HTMEditor Online."/>
                 <meta property="og:image" content="/images/html-editor.png"/>
             </head>
             <body id="main">
                 <div id="app">
                     <main class="py-5">
                         <div class="container">
                             <div class="container" style="height: 100%; overflow: hidden;">
                                 <!-- EDITOR -->
                                 <div class="row">
                                     <div class="col-md-12">
                                         <textarea id="htmeditor" name="contenu">
                                            {{$sejour->contenu}}
                                         </textarea>
                                         <script htmeditor_textarea="htmeditor"  editor_height="480" run_local="no">
                                         
         (function () {
             // Your existing script code goes here...
             // The rest of your script...
         function download(e,t,i){var o=new Blob([e],{type:i});if(window.navigator.msSaveOrOpenBlob)window.navigator.msSaveOrOpenBlob(o,t);else{var n=document.createElement("a"),a=URL.createObjectURL(o);n.href=a,n.download=t,document.body.appendChild(n),n.click(),setTimeout(function(){document.body.removeChild(n),window.URL.revokeObjectURL(a)},0)}}function format(e,t){for(var i,o=new Array(1+t++).join("  "),n=new Array(t-1).join("  "),a=0;a<e.children.length;a++)i=document.createTextNode("\n"+o),e.insertBefore(i,e.children[a]),format(e.children[a],t),e.lastElementChild==e.children[a]&&(i=document.createTextNode("\n"+n),e.appendChild(i));return e}var dialogConfig={title:"About",body:{type:"panel",items:[{type:"htmlpanel",html:'<h2>HTMEditor Version 0.5</h2>Online Free WYSIWYG HTML Editor.<br><a href="https://htmeditor.com" target="_blank"><b>HTM</b>Editor.com</a><br><br>Built on the <a href="https://www.tiny.cloud/docs/" target="_blank">Tinymce Version 5</a> engine.<br><a href="https://www.tiny.cloud/docs/" target="_blank">https://www.tiny.cloud</a>'}]},buttons:[{type:"cancel",name:"closeButton",text:"OK"}],initialData:{},onSubmit:function(e){e.close()}},Init=function(e,t=!1,i=480){"yes"==t&&(window.onresize=function(){tinymce.activeEditor.editorContainer.style.height=window.innerHeight+"px",tinymce.activeEditor.editorContainer.style.width=window.innerWidth+"px"}),tinymce.init({apply_source_formatting:!1,remove_linebreaks:!1,verify_html:!1,quickbars_insert_toolbar:"",branding:!1,selector:"textarea#"+e,plugins:"print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons",imagetools_cors_hosts:["picsum.photos"],toolbar:"preview | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | table | undo redo | bold italic underline strikethrough | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | print | insertfile image media template link anchor codesample | ltr rtl",toolbar_sticky:!0,autosave_ask_before_unload:!0,autosave_interval:"30s",autosave_prefix:"{path}{query}-{id}-",autosave_restore_when_empty:!1,autosave_retention:"2m",image_advtab:!0,content_css:"https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css",content_style:"body {padding: 10px}",menu:{custom_file:{title:"File",items:"newdocument basicitem | openfile saveas  | code preview | print"},custom_tools:{title:"Tools",items:"code wordcount | convert_to_app | recommended_hosting"},custom_help:{title:"Help",items:"help | costum_about"}},menubar:"custom_file edit view insert format custom_tools table, custom_help",importcss_append:!0,mobile:{theme:"silver",plugins:"print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons",toolbar:"preview | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | table | undo redo | bold italic underline strikethrough | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | print | insertfile image media template link anchor codesample | ltr rtl",menubar:"custom_file edit view insert format custom_tools table, custom_help"},file_picker_callback:function(e,t,i){"file"===i.filetype&&e("https://www.google.com/logos/google.jpg",{text:"My text"}),"image"===i.filetype&&e("https://www.google.com/logos/google.jpg",{alt:"My alt text"}),"media"===i.filetype&&e("movie.mp4",{source2:"alt.ogg",poster:"https://www.google.com/logos/google.jpg"})},templates:[{title:"New Table",description:"creates a new table",content:'<div class="mceTmpl"><table width="98%%"  border="0" cellspacing="0" cellpadding="0"><tr><th scope="col"> </th><th scope="col"> </th></tr><tr><td> </td><td> </td></tr></table></div>'},{title:"Starting my story",description:"A cure for writers block",content:"Once upon a time..."},{title:"New list with dates",description:"New List with dates",content:'<div class="mceTmpl"><span class="cdate">cdate</span><br /><span class="mdate">mdate</span><h2>My List</h2><ul><li></li><li></li></ul></div>'}],template_cdate_format:"[Date Created (CDATE): %m/%d/%Y : %H:%M:%S]",template_mdate_format:"[Date Modified (MDATE): %m/%d/%Y : %H:%M:%S]",image_caption:!0,quickbars_selection_toolbar:"bold italic | quicklink h2 h3 blockquote quickimage quicktable",noneditable_noneditable_class:"mceNonEditable",toolbar_mode:"sliding",contextmenu:"link image imagetools table",height:parseInt(i),mode:"none",setup:function(e){e.ui.registry.addMenuItem("basicitem",{text:"New window document",icon:"duplicate",onAction:function(){window.open("/author/","_blank")}}),e.ui.registry.addMenuItem("openfile",{text:"Open File",icon:"browse",onAction:function(){document.getElementById("htmeditor-file-input-open-file").addEventListener("change",e=>{var t=e.target.files[0];if("text/html"==t.type){const e=new FileReader;e.addEventListener("load",e=>{tinymce.activeEditor.setContent(e.target.result)}),e.readAsText(t,"UTF-8")}}),document.getElementById("htmeditor-file-input-open-file").click()}}),e.ui.registry.addMenuItem("saveas",{text:"Save As",icon:"save",onAction:function(){console.log(tinyMCE.activeEditor.getContent());var e=tinyMCE.activeEditor.getContent(),t=document.createElement("div");t.innerHTML=e.trim(),download(format(t,0).innerHTML,"mypage.html","text/html")}}),e.ui.registry.addMenuItem("costum_about",{text:"About",icon:"info",onAction:function(){e.windowManager.open(dialogConfig)}}),e.ui.registry.addMenuItem("convert_to_app",{text:"Convert To Mobile App",icon:"reload",onAction:function(){window.open("https://webintoapp.com?ref=htmeditor","_blank")}}),e.ui.registry.addMenuItem("recommended_hosting",{text:"Recommended Web Hosting Services",icon:"checkmark",onAction:function(){window.open("https://webhosting4me.com?ref=htmeditor","_blank")}}),e.on("init",function(i){"yes"==t&&e.execCommand("mceFullScreen")})}})},loadScript=function(e,t){var i=document.createElement("script");i.type="text/javascript",i.src=e,i.onreadystatechange=t,i.onload=t,document.getElementById(htmeditor_textarea).prepend(i)},load_js_callback=function(){Init(htmeditor_textarea,full_screen,editor_height)},htmeditor_textarea=document.currentScript.getAttribute("htmeditor_textarea"),full_screen=null==document.currentScript.getAttribute("full_screen")?"no":document.currentScript.getAttribute("full_screen"),editor_height=null==document.currentScript.getAttribute("editor_height")?"480":document.currentScript.getAttribute("editor_height"),run_local=null==document.currentScript.getAttribute("run_local")?"no":document.currentScript.getAttribute("run_local"),file=document.createElement("input");file.setAttribute("id","htmeditor-file-input-open-file"),file.setAttribute("type","file"),file.setAttribute("accept",".html, .html"),file.setAttribute("style","display: none;"),document.getElementById(htmeditor_textarea).prepend(file),loadScript("yes"==run_local?"./js/tinymce/tinymce.min.js":"https://htmeditor.com/js/tinymce/tinymce.min.js",load_js_callback);
         
         
         })();
         
         
         
                                         
                                         
                                         </script>
                                     </div>
                                 </div>
                                 <!-- END EDITOR -->
                             </div>
                         </div>
                     </main>
                 </div>
                 <div class=""></div>
             </body>
         </html>
         
          <!-- osm end -->
         
             </div>
													</div>

											<div class="form-group">
												<label class="form-label" for="exampleInputPassword2">Video</label>
												<input  type="text" class="form-control" value="{{$sejour->video}}"    name="video" placeholder=" Enter url">
											</div>
                                            <div class="form-group">
												<label class="form-label" for="exampleInputPassword2">Prix</label>
												<input  type="number" class="form-control" value="{{$sejour->prix}}"    name="prix" placeholder=" Enter url">
											</div>
                                            <div class="form-group">
												<label class="form-label" for="exampleInputPassword2">Promo</label>
												<input  type="number" class="form-control" value="{{$sejour->promosion}}"    name="promo" placeholder=" Enter url">
											</div>
                                            <div class="form-group" data-select2-id="select2-data-40-cy6w">
													<label for="inputState" class="col-form-label">Categorie</label>
													<select id="selectpays"   name="idcat" class="form-control ">
															<option value="" selected>choix categorie</option>

															@foreach($categories as $categorie)
															<option value="{{$categorie->id}}" {{$sejour->categorie_id==$categorie->id ?'selected' : ''}} >{{$categorie->nom}}</option>
														    @endforeach
														</select>
												</div>
                                                <div class="form-row ">
                                                <div class="form-group col-md-4">
												<label class="form-label" for="exampleInputPassword2">max personne</label>
												<input  type="number" class="form-control" value="{{$sejour->maxperssone}}" min="1"   name="maxp" placeholder=" Enter url">
											</div>
                                            <div class="form-group col-md-4">
												<label class="form-label" for="exampleInputPassword2">min personne</label>
												<input  type="number" class="form-control" min="1" value="{{$sejour->minperssone}}"   name="minp" placeholder=" Enter url">
											</div>
                                            </div>

                                            <div class="form-row ">
                                                <div class="form-group col-md-4">
												<label class="form-label" for="exampleInputPassword2">Jour</label>
												<input  type="number" class="form-control" min="1" value="{{$sejour->jour}}"  name="jour" placeholder=" Enter url">
											</div>
                                            <div class="form-group col-md-4">
												<label class="form-label" for="exampleInputPassword2">Nuit</label>
												<input  type="number" class="form-control" min="0"   value="{{$sejour->nuit}}" name="nuit" placeholder=" Enter url">
											</div>
                                            </div>

									</div>
								</div>
							</div>
							<div class="col-lg-5 col-xl-4">
								<div class="card card-profile">
								<div class="col-xl-12" style="padding:20px">
												<input type="file"   class="dropify" data-default-file="{{asset("olevoyage/public/images/$sejour->bannerimage")}}"  name="imagebanner" data-height="180" />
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
                                                    <input type="checkbox" {{$sejour->parcart==1 ?'checked': ''}} class="custom-control-input" name="car" value="1">
                                                    <span class="custom-control-label">Car</span>
                                                </label>
                                    </div>
                                    <div class="media mt-3 pb-2">

                                    <label class="custom-control custom-checkbox">
                                                        <input type="checkbox"  {{$sejour->paravion==1 ?'checked': ''}} class="custom-control-input" name="avion" value="1">
                                                        <span class="custom-control-label">Avion</span>
                                                    </label>
                                        </div>
                                        <div class="media mt-3 pb-2">

                                    <label class="custom-control custom-checkbox">
                                                        <input type="checkbox"  {{$sejour->parbateau==1 ?'checked': ''}} class="custom-control-input" name="bateau" value="1">
                                                        <span class="custom-control-label">Bateau</span>
                                                    </label>
                                        </div>


                                    <!-- media-body -->
                                </div>
                                <!-- media -->

                                <!-- media -->

                            </div>
							

								<div class="card p-5 ">
									<div class="card-title">
								Statut
									</div>
									<div class="media-list">

										<!-- media -->

										<!-- media -->


												<div class="">


												<div class="form-group" data-select2-id="select2-data-40-cy6w">
													<label for="inputState" class="col-form-label">statut</label>
													<select id="selectpays"   name="statut" class="form-control ">


                                                            @if($sejour->statut=='public')
															<option value="public" selected> Public</option>
															<option value="nopublic" >No public</option>
															@else
															<option value="public" > Public</option>
															<option value="nopublic"selected >No public</option>
															@endif

														</select>
												</div>
												</div>
											<!-- media-body -->
										</div>
										<!-- media -->

										<!-- media -->
										<br>
										<br>
										<button type="submit" class="btn btn-primary btn-block">Modifier</button>
									</div>

									<!-- media-list -->

								</div>
                           
                        </div>



							




                            <div class="row" style="margin-left: 250px !important;">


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
															<option value="{{$value->id}}" {{$sejour->pays_id==$value->id ?'selected' : ''}} >{{$value->nom}}</option>
														    @endforeach
														</select>
												
                                  

                                    

                            </div>

                            <div class="form-group" data-select2-id="select2-data-40-cy6w">
													<label for="inputState" class="col-form-label">Ville</label>
													<select id="selectpays"   name="idville" class="form-control ">
															<option value="" selected>choix Ville</option>

															@foreach($villes as $ville)
															<option value="{{$ville->id}}" {{$sejour->ville_id==$ville->id ?'selected' : ''}} >{{$ville->nom}}</option>
														    @endforeach
														</select>
												</div>


                                   


                            </div>
                        </div>
                    </div>
                    



                    <div class="col-xl-12">
								<div class="card m-b-20" style="width: max-content;">
									<div class="card-header">
										<h3 class="card-title">Les Dates</h3>
										<button onClick="add()" style="margin-left:80% !important;"  type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i></button>

									</div>
									<div class="card-body">
									<table id="myTable" class="table card-table table-vcenter text-nowrap table-primary mb-0">
											<thead class="bg-primary text-white">
											<tr>
													<th class="text-white">date debut</th>
                                                    <th class="text-white">date fin </th>
 <th class="text-white">form </th>
												  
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
												@foreach($sejour->dates as $date)
												
                                 <tr>
                                 	<td>{{$date->dateDebut}}</td>
																	<td>{{$date->dateFin}}</td>
                                                                                                                                        <td>...</td>
														         
																	 <td>{{$date->singel}}</td>
																	 <td>{{$date->deuble}}</td>
																	 <td>{{$date->Triple}}</td>
																	 <td>{{$date->quadruple}}</td>
<td>{{$date->quintette}}</td>
																	 <td>{{$date->preenfant}}</td>
																	 <td>{{$date->emeenfant}}</td>
																	 <td>{{$date->bébé}}</td>
                                                                                                                                              <td>...</td>
																	  <td>
																				<Button  data-toggle="modal" data-target="#exampleModaldate"	  type="button" class="btn btn-primary btndate"
																				data-dated="{{$date->dateDebut}}"
																				data-datef="{{$date->dateFin}}"
																				data-form="{{$date->formule}}"
																				data-par="{{$date->par}}"
																				data-prix="{{$date->prix}}"
																				data-id="{{$date->id}}"
																				data-singel="{{$date->singel}}"
																				data-deuble="{{$date->deuble}}"
																				data-triple="{{$date->Triple}}"
																				data-quadruple="{{$date->quadruple}}"
data-quintette="{{$date->quintette}}"
																				data-preenfant="{{$date->preenfant}}"
																				data-emeenfant="{{$date->emeenfant}}"
																				data-bébé="{{$date->bébé}}"
																				><i class="fa fa-pencil"></i></Button>

																			<Button onclick="sup(this,{{$date->id}})" type="button" class="btn btn-danger remove"><i class="fa fa-trash-o"></i>
																			</Button></td>

                                 </tr>
								
												@endforeach
											</tbody>
											</table>
									</div>
								</div>
							</div>

                            <div class="col-xl-8">
								<div class="card m-b-20">
									<div class="card-header">
										<h3 class="card-title">Les images</h3>
										<button onClick="addimage()" style="margin-left:80% !important;"  type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i></button>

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
													@foreach($sejour->images as $image)
													<tr>

													<td><input type="file"  style="width:50px !important"  class="dropify" data-default-file="{{asset("olevoyage/public/images/$image->image")}}"  data-height="100" /></td>
													<td><Button onclick="supimg(this,{{$image->id}})" type="button" class="btn btn-danger remove"><i class="fa fa-trash-o"></i></Button></td>
														</tr>
													@endforeach

											</tbody>
											</table>
									</div>
								</div>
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
												@foreach($sejour->includeds as $value)
													<tr>

													<td>{{$value->nom}}</td>
													<td><Button onclick="supincluded(this,{{$value->id}})" type="button" class="btn btn-danger remove"><i class="fa fa-trash-o"></i></Button></td>
														</tr>
													@endforeach

												</tbody>
												</table>
										</div>
									</div>
								</div>
                            <div class="col-xl-8">
								<div class="card m-b-20">
									<div class="card-header">
										<h3 class="card-title">Les Tarifs</h3>
										<button onClick="addtarif()" style="margin-left:80% !important;"  type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i></button>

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
													@foreach($sejour->tarifs as $tarif)
													<tr>
														<td>{{$tarif->nom}}  </td>
														<td> {{$tarif->prix}}</td>

														<td><Button onclick="suptarif(this,{{$tarif->id}})" type="button" class="btn btn-danger remove"><i class="fa fa-trash-o"></i></Button></td>
													</tr>

													@endforeach

											</tbody>
											</table>
									</div>
								</div>
							</div>
                            <div class="col-xl-8">
								<div class="card m-b-20">
									<div class="card-header">
										<h3 class="card-title">Les excursion</h3>
										<button onClick="addexcursion()" style="margin-left:80% !important;" type="button" class="btn btn-primary"><i class="fe fe-plus mr-2"></i></button>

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
												@foreach($sejour->options as $option)
												<tr>
													<td>{{$option->nom}}</td>
													<td>{{$option->prix}}</td>

													<td><Button onclick="supexcursion(this,{{$option->id}})" type="button" class="btn btn-danger remove"><i class="fa fa-trash-o"></i></Button></td>
												</tr>

												@endforeach
											</tbody>
											</table>
									</div>
								</div>
							</div>

                    <!-- end col -->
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
                                <?php foreach ($sejour->departs as $key => $value): ?>
																	<tr>
																		<td>{{$value->lieux}}</td>
																		<td>{{$value->heurs}}</td>
																		<td><Button onclick="suplieux(this,{{$value->id}})" type="button" class="btn btn-danger remove"><i class="fa fa-trash-o"></i></Button></td>

																	</tr>

                                <?php endforeach; ?>
															</tbody>
															</table>
													</div>
												</div>
											</div>

      </div>

							<!-- end col -->

			  </div>


			</form>

										<!-- model de date -->
			<div class="modal fade" id="exampleModaldate" tabindex="-1" role="dialog"  aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="example-Modal3">Les Dates</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form action="{{route('updatedate')}}" method="POST" >
						  	@csrf
								<input type="hidden" id="iddate" name="iddate" value="">
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">date debut</label>
									<input type="date" required name="dated" class="form-control" id="dated">
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">date fin</label>
									<input type="date" required name="datef" class="form-control" id="datef">
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">formule</label>
									<textarea name="formule"  class="form-control" id="formule" rows="8" cols="80">
									</textarea>
								</div>
								
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">singel</label>
										<input type="number" name="singel" class="form-control" id="singel">
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">double</label>
										<input type="number" name="deuble" class="form-control" id="deuble">
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Triple</label>
										<input type="number" name="Triple" class="form-control" id="Triple">
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">quintuple</label>
										<input type="number" name="quadruple" class="form-control" id="quadruple">
								</div>
                                                            <div class="form-group">
									<label for="recipient-name" class="form-control-label">quintette</label>
										<input type="number" name="quintette" class="form-control" id="quintette">
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">1 er enfant</label>
										<input type="number" name="preenfant" class="form-control" id="preenfant">
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">2 eme enfant</label>
										<input type="number" name="emeenfant" class="form-control" id="emeenfant">
								</div>

								<div class="form-group">
									<label for="recipient-name" class="form-control-label">bébé</label>
										<input type="number" name="bébé" class="form-control" id="bébé">
								</div>

						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary">Modifer</button>
						</div>
						</form>
					</div>
				</div>
			</div>
					@include('admin.footer')
					<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.0/axios.min.js" ></script>


					
					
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
var newCell15 = newRow.insertCell();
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
newCell15.appendChild(input12);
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

								var  inc=0
         function addincluded(){
						var td = document.createElement("td");
						var input = document.createElement("input");
						var input2 = document.createElement("input");

						var button = document.createElement("button");
						var i = document.createElement("i");

												inc++
						input.setAttribute("name", "includeds["+inc+"]");
						input.className ="dropify";
						input.type="text"
						input.className="form-control";

						input2.setAttribute("name", "prixincludeds["+inc+"]");
						input2.className ="dropify";
						input2.type="text"
						input2.className="form-control";

						i.className="fa fa-trash-o"
						button.setAttribute("onClick", "supincluded(this)");

						button.className ="btn btn-danger remove";

						button.appendChild(i);

						var tbodyRef = document.getElementById('myTableincluded').getElementsByTagName('tbody')[0];

																				 // Insert a row at the end of table
																				var newRow = tbodyRef.insertRow();

																				 // Insert a cell at the end of the row
																			var newCell = newRow.insertCell();
																			var newCell1 = newRow.insertCell();
																					var newCell2 = newRow.insertCell();



												// Append a text node to the cell
												var newText = document.createTextNode('new row');
												newCell.appendChild(input);
												newCell1.appendChild(input2)
											
										

												newCell2.appendChild(button);


					}

					function supincluded(row,id){

						axios.get("/deleteincludesejour/"+id).then(res=>{
					console.log(res.data)

										 })
             var p = row.parentNode.parentNode.rowIndex;
							var table = document.getElementById('myTableincluded');
									table.deleteRow(p);
               }

							 function suplieux(row){
									var p = row.parentNode.parentNode.rowIndex;
									var table = document.getElementById('myTablieux');
											table.deleteRow(p);
										}

		function sup(row,id){
			console.log(id);
			axios.get("/deletedates/"+id).then(res=>{
					console.log(res.data)

										 })
			var p = row.parentNode.parentNode.rowIndex;
                        var table = document.getElementById('myTable');
                            table.deleteRow(p);
					 }


                     function supimg(row,id){
											 console.log(id);
											 axios.get("/deleteimagess/"+id).then(res=>{
													 console.log(res.data)

																			})
			var p = row.parentNode.parentNode.rowIndex;
                        var table = document.getElementById('myTableimg');
                            table.deleteRow(p);
					 }
                     function suptarif(row,id){
											 console.log(id);
											 axios.get("/deletetarifs/"+id).then(res=>{
													 console.log(res.data)

																			})
			var p = row.parentNode.parentNode.rowIndex;
                        var table = document.getElementById('myTabletarif');
                            table.deleteRow(p);
					 }
                     function supexcursion(row,id){
											 console.log(id);
											 axios.get("/deleteoptions/"+id).then(res=>{
													 console.log(res.data)

																			})
			var p = row.parentNode.parentNode.rowIndex;
                        var table = document.getElementById('myTableexcursion');
                            table.deleteRow(p);
					 }

					 function suplieux(row,id){
						 console.log(id);

						 axios.get("/deletelieux/"+id).then(res=>{
									console.log(res.data)

														 })

							 var p = row.parentNode.parentNode.rowIndex;
							 var table = document.getElementById('myTablieux');
									 table.deleteRow(p);
								 }




					</script>

					<script>
					    $(document).ready(function(){
					$(".btndate").on('click',function(e){
						e.preventDefault();
           var iddate = $(this).data("id");
					var dated = $(this).data("dated");
					var datef = $(this).data("datef");
					var form = $(this).data("form");
					var par = $(this).data("par");
					var prix = $(this).data("prix");
var quintette=$(this).data("quintette");
					$('#dated').val(dated);
					$('#datef').val(datef);
					$('#formule').val(form);
					$('#par').val(par);
					$('#prix').val(prix);
					$('#iddate').val(iddate);
$('#quintette').val(quintette);
 

					 });

					 $(".btndate").on('click',function(e){
 						e.preventDefault();
                  
                    var iddate = $(this).data("id");
 					var dated = $(this).data("dated");
 					var datef = $(this).data("datef");
 					var form = $(this).data("form");
 					var par = $(this).data("par");
 					var prix = $(this).data("prix");
					 var singel = $(this).data("singel");
					 var deuble = $(this).data("deuble");
					 var triple = $(this).data("triple");
					 var quadruple = $(this).data("quadruple");
					 var preenfant = $(this).data("preenfant");
					 var emeenfant = $(this).data("emeenfant");
					 var bébé = $(this).data("bébé");

					

 					$('#dated').val(dated);
 					$('#datef').val(datef);
 					$('#formule').val(form);
 					
 					$('#iddate').val(iddate);

					 $('#singel').val(singel);
					 $('#deuble').val(deuble);
					 $('#Triple').val(triple);
					 $('#quadruple').val(quadruple);
					 $('#preenfant').val(preenfant);
					 $('#emeenfant').val(emeenfant);
					 $('#bébé').val(bébé);

                      


 					 });



					});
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
<style>


</style>
                    @endsection
