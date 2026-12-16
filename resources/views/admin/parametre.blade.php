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
                 @include('admin.menuleft',['user'=>App\User::where('id',(Auth::user()->id))->first()])

                     <!-- Sidebar menu-->

				<!--app content-->
				<div class="app-content">
                <div class="side-app">
						<div class="page-header">
							<h4 class="page-title">Edit Profile</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="fe   fe-layout mr-1"></i> Pages</a></li>
								<li class="breadcrumb-item active" aria-current="page">Edit Profile</li>
							</ol>
						</div>
						@include('error.alert')
						<div class="row ">

							<div class="col-lg-12">
								<form class="card"  method="POST" enctype="multipart/form-data">
								@method('PUT')
                                    @csrf
									<div class="card-header">
										<div class="d-flex mb-3">
											<div class="">
														<label for="test">
												<img id="img" class="avatar brround avatar-xl"  alt="Avatar-img">
													</label>
													<input id="test"  name="image" type="file"  style="display: none" onchange="previewFile()">

											</div>
											<div class="mt-3 ml-3">
												<h3 class="mb-1 fs-16 font-weight-bold"></h3>
												<p class="mb-4 fs-12 text-muted"></p>
											</div>
										</div>
									</div>
									<div class="card-body">
										<div class="row">
											<div class="col-md-5">
												<div class="form-group">
													<label class="form-label">Email 1</label>
													<input type="text" name="nomcomplet" class="form-control" required>
												</div>
											</div>
											<div class="col-md-5">
												<div class="form-group">
													<label class="form-label">Email 2</label>
													<input type="text"  name="tele" class="form-control" required>
												</div>
											</div>
											<div class="col-md-5">
												<div class="form-group">
													<label class="form-label">Telephone 1 </label>
													<input type="email"  name="email" class="form-control" required>
												</div>
											</div>
                      <div class="col-md-5">
                        <div class="form-group">
                          <label class="form-label">Telephone 2 </label>
                          <input type="email"  name="email" class="form-control" required>
                        </div>
                      </div>


											<div class="col-md-12">
												<div class="form-group">
													<label class="form-label">Address</label>
													<input type="text"  name="adresse" class="form-control" required>
												</div>
											</div>

										</div>
									</div>

									<div class="card-footer text-right">
										<button type="submit" class="btn btn-primary">modifer</button>
									</div>
								</form>
							</div>
						</div>
					</div>


                    </div>
					@include('admin.footer')
					<script>
    function previewFile() {
        var preview = document.querySelector('#img');
        var file    = document.querySelector('input[type=file]').files[0];
        var reader  = new FileReader();


        reader.onloadend = function () {

            preview.src = reader.result;
        }

        if (file) {
            reader.readAsDataURL(file);
        } else {
            preview.src = "";
        }
    }
</script>
                    @endsection
