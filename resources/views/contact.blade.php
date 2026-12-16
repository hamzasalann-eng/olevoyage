@extends('html.html')
@section('content')

@include('html.header',['nom'=>"Contact",'urlnom'=>'contact','pays'=>App\Pays::all()])

    <!--Sectiontop-->
    <div class="sptb">
    
			<div class="container">
				<div class="">
					<div class="row">
						<div class="col-lg-8 col-xl-8 col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Contactez-Nous</div>
								</div>
                @include('error.alert')
								<div class="card-body">
									<label class="font-weight-semibold">Reason For Contact <sup class="text-danger">*</sup></label>
                 <form action="{{Route('replymail')}}"  class="contact-form-style"   >
                              @csrf 

										<div class="row">

										<div class="form-group col-lg-6">
											<input type="text" name="nomcomplet" class="form-control" id="name1" placeholder="Votre nom" required>
										</div>
										<div class="form-group col-lg-6">
											<input type="text"  name="telephone" class="form-control" id="name2" placeholder="Téléphone" required>
										</div>
										<div class="form-group col-lg-12">
											<input type="email" name="email" class="form-control" id="email" placeholder="Email " required>
										</div>

										<div class="form-group col-lg-12">
											<textarea class="form-control" name="mss" name="example-textarea-input" rows="6" placeholder="Message" required></textarea>
										</div>
										<button type="submit" class="btn btn-primary btn-block">Envoyer le message</button>
                    </div>
									</form>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-xl-4 col-md-12">
							<div class="">
								<div class="px-4">


                       <p>
                         <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3323.7734467021664!2d-7.6376321853137155!3d33.58523104964403!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda7d2eaf0cf5559%3A0xdf52351e287b21eb!2sOle%20Voyages!5e0!3m2!1sfr!2sma!4v1620254309371!5m2!1sfr!2sma" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                       </p>


									<div class="item-user mt-5">
										<div class="d-flex">
											<span><i class="fa fa-map mr-3 mb-0 bg-primary text-white"></i></span>
											<h6 class="leading-normal"><span class="font-weight-semibold"></span><a href="#" class="text-body">30 Rue Bnou Zarara Maarif, Casablanca</a></h6>
										</div>
									</div>
									<div class="item-user mt-4">
										<div class="d-flex">
											<span><i class="fa fa-envelope mr-3 mb-0 bg-secondary text-white"></i></span>
											<h6 class="leading-normal mt-1"><span class="font-weight-semibold"></span><a href="mailto:contact@olevoyages.ma" class="text-body">contact@olevoyages.ma</a></h6>
										</div>
									</div>
									<div class="item-user mt-4">
										<div class="d-flex">
											<span><i class="fa fa-phone mr-3 mb-0 bg-success text-white"></i></span>
											<h6 class="leading-normal mt-1"><span class="font-weight-semibold"></span><a href="tel:0664065333" class="text-body">+212 0522 236 465 , +212 0661 683 641 </a></h6>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--/Sectiontop-->




@include('html.footer',['categories'=>App\Categorie::all()])
@endsection
