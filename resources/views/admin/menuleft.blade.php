    <!--Header Section-->
    <div class="app-header1 header-search-icon">
            <div class="header-style1">
                <!-- Logo -->
                <a class="header-brand" href="/">
                    <img src="../../assets/images/brand/logo.png" class="header-brand-img desktop-logo" alt="logo">
                    <img src="../../assets/images/brand/favicon.png" class="header-brand-img mobile-logo" alt="logo">
                </a>
                <!-- Logo -->
            </div>

            <!-- app-sidebar-toggle -->
            <div class="app-sidebar__toggle" data-toggle="sidebar">
                <a class="open-toggle" href="#"><i class="fe fe-menu"></i></a>
                <a class="close-toggle" href="#"><i class="fe fe-x"></i></a>
            </div>
            <!-- app-sidebar-toggle -->

            <!-- Country Dropdown -->

            <!-- Country Dropdown -->

            <!-- Header Right -->
            <div class="d-flex ml-auto header-right-icons">
                <!-- Header Search -->
                <div class="header-navsearch">
                    <a href="#" class=" "></a>
                    <form class="form-inline mr-auto">
                        <div class="nav-search">
                            <input type="search" class="form-control header-search" placeholder="Search…" aria-label="Search" >
                            <a class="absolute-header-button" href="#"><i class="fa fa-search"></i></a>
                        </div>
                    </form>
                </div>
                <!-- /Header Search -->

                <!-- Full Screen -->
                <div class="dropdown d-none d-md-flex" >
                    <a class="nav-link icon full-screen-link">
                        <i class="fe fe-maximize-2"  id="fullscreen-button"></i>
                    </a>
                </div>
                <!-- /Full Screen -->

                <!-- Notifications -->
                <div class="dropdown d-none d-md-flex">
                    <a href="{{route('stautsouscommentaire')}}" class="nav-link icon" data-toggle="dropdown" >
                        <i class="fa fa-bell-o"></i>
                        <span id="badge-pill" class="nav-unread badge badge-danger  badge-pill">{{$reservations->count()}}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                        <a href="#" class="dropdown-item text-center">Vous avez <strong>notifications</strong></a>
                        <div class="dropdown-divider"></div>
                        <div class="dropdown-height">
                        <?php foreach ($reservations as $key => $value): ?>
                            <a href="{{route('detail',['nom'=>$value->sejour->titre])}}" data-toggle="modal" data-target="#exampleModal3edite{{$value->id}} "
                              class="dropdown-item d-flex ">
                                <div class="notifyimg  text-primary">
                                    <img class="fe" src="public/images/{{$value->sejour->bannerimage}}" alt="">
                                </div>
                                <div>
                                    <strong>{{$value->sejour->titre}}</strong>
                                    <div class="small text-muted">{{$value->created_at}} MC</div>
                                </div>
                            </a>
                            <!-- Sidebar menu-->
                              <?php endforeach; ?>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="{{route('resarvation.index')}}" class="dropdown-item text-center">s'aVoir toutes les notifications</a>
                    </div>
                </div>
                <!-- Notifications -->

                <!-- Multi Notifications -->
                <div class="dropdown d-none d-md-flex">
                    <a href="{{route('stautsouscommentaire')}}" class="nav-link icon" data-toggle="dropdown" >
                        <i class="side-menu__icon fa fa-building"></i>
                        <span id="badge-pill" class="nav-unread badge badge-danger  badge-pill">{{$Surmesure->count()}}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                        <a href="#" class="dropdown-item text-center">Vous avez <strong>notifications</strong> Sur mesure </a>
                        <div class="dropdown-divider"></div>
                        <div class="dropdown-height">
                        <?php foreach ($Surmesure as $key => $value): ?>
                            <a href="" data-toggle="modal" data-target="#exampleModelhotel{{$value->id}} "
                              class="dropdown-item d-flex ">
                                <div>
                                    <strong>{{$value->nom}}</strong>
                                    <div class="small text-muted">{{$value->created_at}} MC</div>
                                </div>
                            </a>
                             <?php endforeach; ?>
                            <!-- Sidebar menu-->
                             
                        </div>
                        <div class="dropdown-divider"></div>
                      <!--   <a href="{{route('reservationhotel.index')}}" class="dropdown-item text-center">s'aVoir toutes les notifications</a> -->
                    </div>
                </div>
                <!-- Multi Notifications -->

                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <a href="#" class="nav-link pr-0 leading-none user-img" data-toggle="dropdown">
                        <img src="{{asset("olevoyage/public/images/$user->image")}}" alt="profile-img" class="avatar avatar-md brround">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow ">
                        <a class="dropdown-item" href="{{route('profiladmin')}}">
                            <i class="dropdown-icon fe fe-user text-primary"></i> My Profile
                        </a>
                       
                      
                          <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="dropdown-item">
                          <i class="dropdown-icon icon icon-power"></i>
                          Déconnecter
                        </button>
                      </form>
                    </div>
                </div>
                <!-- Profile Dropdown -->
            </div>
            <!-- Header Right -->
        </div>
        <!-- Header Section -->

  <!-- Sidebar menu-->
  <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
        <aside class="app-sidebar doc-sidebar">
            <a class="header-brand sidemenu-header-brand" href="/">
                <img src="../../assets/images/brand/logo1.png" class="header-brand-img brand-logo-main" alt="Gowell logo">
                <img src="../../assets/images/brand/favicon-white.png" class="header-brand-img brand-logo-toggled" alt="Gowell logo">
            </a>
            <!--User Section-->
            <div class="app-sidebar__user">
                <div class="dropdown user-pro-body text-center">
                    <div class="user-pic">
                        <img  src="{{asset("olevoyage/public/images/$user->image")}}" alt="user-img" class="rounded-circle mb-1">
                    </div>
                    <div class="user-info">
                        <h5 class="mb-0 font-weight-bold fs-16">Bonjour</h5>
                        <span class="app-sidebar__user-name text-sm text-white-80">{{$user->name}}</span>
                    </div>
                </div>
            </div>
            <!--/User Section-->
            <!-- Sidemenu Navigation Section-->
            <ul class="side-menu">
                <li class="slide">
                    <a class="side-menu__item" href="/home"><i class="side-menu__icon fe fe-home"></i><span class="side-menu__label">Dashboard</span></a>
                </li>

                <li class="slide">
                    <a class="side-menu__item slide-show" href="#"><i class="side-menu__icon fe fe-layers"></i><span class="side-menu__label">Reservation</span><i class="angle fa fa-angle-right"></i></a>
                    <ul class="slide-menu">
                        <li>
                            <a href="{{route('resarvation.index')}}" class="slide-item">Tous les Reservation</a>
                        </li>

                           <li>
                            <a href="{{route('reservationhotel.index')}}" class="slide-item">Tous les Reservation de l'hotel</a>
                        </li>


                    </ul>
                </li>
                <li class="slide">
                    <a class="side-menu__item slide-show" href="#"><i class="side-menu__icon fa fa-building"></i><span class="side-menu__label">Hôtel</span><i class="angle fa fa-angle-right"></i></a>
                    <ul class="slide-menu">
                        <li>
                            <a href="{{route('hotelist')}}" class="slide-item">Tous les hôtels</a>
                        </li>
                        <li>
                            <a href="{{route('addhotel')}}" class="slide-item"> Ajouter un Hôtel</a>
                        </li>

                    </ul>
                </li>
                <li class="slide">
                    <a class="side-menu__item slide-show" href="#"><i class="side-menu__icon fa fa-wpforms"></i><span class="side-menu__label">Séjour</span><i class="angle fa fa-angle-right"></i></a>
                    <ul class="slide-menu">
                        <li>
                            <a href="{{route('addsejour')}}" class="slide-item">Ajoute Séjour</a>
                        </li>
                        <li>
                            <a href="{{route('sejourlist')}}" class="slide-item">Les Séjours</a>
                        </li>
                        <li>
                            <a href="{{route('sejourletranger')}}" class="slide-item">Sejour À l'étranger </a>
                            <a href="{{route('categories.index')}}" class="slide-item">Les Categories</a>
                        </li>

                    </ul>
                </li>
                <li class="slide">
                    <a class="side-menu__item slide-show" href="#"><i class="side-menu__icon fa fa-flag"></i><span class="side-menu__label">Pays</span><i class="angle fa fa-angle-right"></i></a>
                    <ul class="slide-menu">

                        <li>
                            <a href="{{route('pays.index')}}" class="slide-item">Les Pays</a>
                        </li>


                    </ul>
                </li>
                <li class="slide">
                    <a class="side-menu__item slide-show" href="#"><i class="side-menu__icon fa fa-home"></i><span class="side-menu__label">Villes</span><i class="angle fa fa-angle-right"></i></a>
                    <ul class="slide-menu">
                        <li>
                            <a href="{{route('ville.index')}}" class="slide-item">Les Villes</a>
                        </li>
                    </ul>
                </li>

                @if($user->role=='admin')
                <li class="slide">
                    <a class="side-menu__item slide-show" href="#"><i class="side-menu__icon fa fa-paypal"></i><span class="side-menu__label">Payment</span><i class="angle fa fa-angle-right"></i></a>
                    <ul class="slide-menu">
                        <li>
                            <a href="{{route('payment.index')}}" class="slide-item"> Tous les Payment</a>
                        </li>
                    </ul>
                </li>
                @endif
                <li class="slide">
                    <a class="side-menu__item slide-show" href="#"><i class="side-menu__icon fa fa-user"></i><span class="side-menu__label">Utilisateurs</span><i class="angle fa fa-angle-right"></i></a>
                    <ul class="slide-menu">

                        <li>
                            <a href="{{route('client.index')}}" class="slide-item"> Tous les utilisateurs</a>
                        </li>



                    </ul>
                </li>
                @if($user->role=='admin')
                <li class="slide">
                    <a class="side-menu__item slide-show" href="#"><i class="side-menu__icon fa fa-user"></i><span class="side-menu__label">Manages</span><i class="angle fa fa-angle-right"></i></a>
                    <ul class="slide-menu">

                        <li>
                            <a href="{{route('Manager.index')}}" class="slide-item"> Tous les mangers</a>
                        </li>

                    </ul>
                </li>
                @endif

  @if($user->role=='admin')
                <li class="slide">
                    <a class="side-menu__item slide-show" href="#"><i class="side-menu__icon fa fa-user"></i><span class="side-menu__label">Log Users</span><i class="angle fa fa-angle-right"></i></a>
                    <ul class="slide-menu">

                        <li>
                            <a href="{{route('Loguser')}}" class="slide-item"> Log Users</a>
                        </li>

                    </ul>
                </li>
                @endif



                <li>
                    <a class="side-menu__item" href="{{route('newslettre.index')}}"><i class="side-menu__icon fe fe-calendar"></i><span class="side-menu__label">Newslettre</span></a>
                </li>

            </ul>
            <!-- Sidemenu Navigation Section-->
        </aside>
         <?php foreach ($reservations as $reservation): ?>
        <div class="modal fade bd-example-modal-lg" id="exampleModal3edite{{$reservation->id}}" tabindex="-1" role="dialog"  aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="example-Modal3">Détails sejour </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <br>
                <br>
                <div class="container">
                  <div class="row ">
                    <div class="col-lg-12 col-md-12">
                      <div class="card">
                        <div class="card-header">
                              <h1>Informations de Séjour</h1>
                        </div>
                        <div class="card-body">
                            <div class="card-body leading-normal-2">
                              <div class="table-responsive">
                              <table class="table mb-0 table-bordered border-top table-striped text-nowrap">
                  <thead>

                  </thead>
                  <tbody>

                    <tr>
                      <td class="font-weight-semibold">Numéro de réservation</td>
                      <td class="font-weight-semibold">#{{$reservation->id}}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Etat de réservation</td>
                      <td class="font-weight-semibold">En traitment</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Nom de séjour</td>
                      <td class="font-weight-semibold">{{$reservation->sejour->titre}}</td>
                    </tr>
                  
                    <td class="font-weight-semibold">Date de  voyages</td>
                      <td class="font-weight-semibold">
                        <ul>
                          <li>{{$reservation->datedebut}}</li>
                          <li>{{$reservation->datefin}}</li>
                        </ul>
                      </td>
                 
                    <tr>
                      <td class="font-weight-semibold">Date de réservation / Booking date	</td>
                      <td class="font-weight-semibold">{{$reservation->created_at}}</td>
                    </tr>
                       @if($reservation->nb_chamber)

                    <tr>
                      <td class="font-weight-semibold">chamber: </td>
                      <td class="font-weight-semibold">{{$reservation->nb_chamber}}</td>
                    </tr>
                     <tr>
                      <td class="font-weight-semibold">Adultes: </td>
                      <td class="font-weight-semibold">{{$reservation->nb_adulte}}</td>
                    </tr>
                    
                     <tr>
                      <td class="font-weight-semibold">Enfant (3-12): </td>
                      <td class="font-weight-semibold">{{$reservation->nb_enfant}}</td>
                    </tr>
                    @else

                    <tr>
                      <td class="font-weight-semibold">Durée:	</td>
                      <td class="font-weight-semibold">{{$reservation->sejour->jour}} Jour/{{$reservation->sejour->nuit}} Nuit</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">chamber:	</td>
                      <td class="font-weight-semibold">
                      <?php $i=1 ?>
										@foreach($reservation->chambers as $chamber)
										

                                         @if($chamber->vu)
										<li><b >Chambre vu {{$chamber->vu}} {{$chamber->options}} {{$i++}}:</b>{{$chamber->nbadulte}} Adulte(s)<br>
										@else
										<li><b >Chambre Standard {{$chamber->options}} {{$i++}}:</b>{{$chamber->nbadulte}} Adulte(s)<br>
										@endif
										@if($chamber->nbenfant)
										{{$chamber->nbenfant }}- Enfant(s) 2-6 ans 	<br>
										@endif
										@if($chamber->nbenfanteme)
										{{$chamber->nbenfanteme }}- Enfant(s) 6-12 ans 	<br>
										@endif
										@if($chamber->nbbebe)
										{{$chamber->nbbebe }}- Enfant(s) 0-2 ans 	<br>
										@endif

										

										
										
										</li>
									   
										@endforeach
                    </td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Adultes:	</td>
                      <td class="font-weight-semibold">{{$reservation->chambers->sum('nbadulte')}}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Enfant (3-12):	</td>
                      <td class="font-weight-semibold">{{$reservation->chambers->sum('nbenfant')+$reservation->chambers->sum('nbenfanteme')}}</td>
                    </tr>

                    <tr>
                      <td class="font-weight-semibold">bébé	</td>
                      <td class="font-weight-semibold">{{$reservation->chambers->sum('nbbebe')}}</td>
                    </tr>

                    
                    
                   
                   
                    @if($reservation->lieuxdepart)
                    <tr>
                      <td class="font-weight-semibold">lieux de depart: </td>
                      <td class="font-weight-semibold">{{$reservation->lieuxdepart}}</td>
                    </tr>
                    @endif

                    <tr>
                      <td class="font-weight-semibold">Totalet: </td>
                      <td class="font-weight-semibold">{{$reservation->Totale}} DH</td>
                    </tr>
                  
                    <tr>
                      <td class="font-weight-semibold">Payment: </td>
                      <td class="font-weight-semibold">{{$reservation->Payments}}</td>
                    </tr>
 <tr>
                      <td class="font-weight-semibold">Utm source: </td>
                      <td class="font-weight-semibold">{{$reservation->utmsource}}</td>
                    </tr>
                     @endif
                  
                  </tbody>
                </table>
                              </div>

                          </div>
                        </div>
                      </div>
                      </div>
                      </div>
                        </div>
                        <br>

                            @if($reservation->excursions->count()!=0)
                        <div class="container">


                          <div class="row ">
                            <div class="col-lg-12 col-md-12">
                              <div class="card">
                                <div class="card-header">

                                 <h1>reservation__excursions</h1>

                                </div>
                                <div class="card-body">

                                    <div class="card-body leading-normal-2">
                                      <div class="table-responsive">
                                        <table class="table mb-0 table-bordered border-top table-striped text-nowrap">
                                          <thead>

                                          </thead>
                                          <tbody>
                                            <?php foreach ($reservation->excursions as $key => $excursions): ?>

                                            <tr>
                                            
                                              <td class="font-weight-semibold">{{$excursions->nom}}</td>
                                            </tr>
                                            <?php endforeach; ?>


                                          </tbody>
                                        </table>
                                      </div>
                                  </div>
                                </div>
                              </div>
                              </div>
                              </div>

                                </div>
                                @endif
                                <br>
                        <br>
                        <div class="container">
                          <div class="row ">
                            <div class="col-lg-12 col-md-12">
                              <div class="card">
                                <div class="card-header">

                                 <h1>Informations client</h1>

                                </div>
                                <div class="card-body">

                                    <div class="card-body leading-normal-2">
                                      <div class="table-responsive">
                                        <table class="table mb-0 table-bordered border-top table-striped text-nowrap">
                                          <thead>

                                          </thead>
                                          <tbody>
                                            <tr>
                                              <td class="font-weight-semibold">Prénom</td>
                                              <td class="font-weight-semibold">{{$reservation->name}}</td>
                                            </tr>
                                            <tr>
                                              <td class="font-weight-semibold">Email</td>
                                              <td class="font-weight-semibold">{{$reservation->email}}</td>
                                            </tr>
                                            <tr>
                                              <td class="font-weight-semibold">Numéro de téléphone</td>
                                              <td class="font-weight-semibold">{{$reservation->telephone}}</td>
                                            </tr>

                                          </tbody>
                                        </table>
                                      </div>
                                  </div>
                                </div>
                              </div>
                              </div>
                              </div>
                                </div>
              </div>
              <div class="modal-footer">
                  <a href="{{route('reservationrefuser',['id'=>$reservation->id])}}" class="btn btn-danger">Refuser</a>
                <a href="{{route('reservationaccepter',['id'=>$reservation->id])}}" class="btn btn-success" >Accepter</a>
              </div>
              </form>
            </div>
          </div>
        </div>
        @endforeach


        <?php foreach ($Surmesure as $reservation): ?>
        <div class="modal fade bd-example-modal-lg" id="exampleModelhotel{{$reservation->id}}" tabindex="-1" role="dialog"  aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="example-Modal3">Détails sejour</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <br>
                <br>
                <div class="container">
                  <div class="row ">
                    <div class="col-lg-12 col-md-12">
                      <div class="card">
                        <div class="card-header">
                              <h1>Informations de Séjour</h1>
                        </div>
                        <div class="card-body">
                            <div class="card-body leading-normal-2">
                              <div class="table-responsive">
                                <table class="table mb-0 table-bordered border-top table-striped text-nowrap">
                                  <thead>

                                  </thead>
                           <tbody>

                    <tr>
                      <td class="font-weight-semibold">Numéro de réservation</td>
                      <td class="font-weight-semibold">#{{$reservation->id}}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Etat de réservation</td>
                      <td class="font-weight-semibold">En traitment</td>
                    </tr>

                     <tr>
                      <td class="font-weight-semibold">Ville réservation</td>
                      <td class="font-weight-semibold">{{$reservation->ville->nom }}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">type l'hotel</td>
                      <td class="font-weight-semibold">{{$reservation->type_hotel }}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Date de  voyages</td>
                      <td class="font-weight-semibold">
                        <ul>
                          <li>{{$reservation->datedebut}}</li>
                          <li>{{$reservation->datefin}}</li>
                        </ul>
                      </td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Date de réservation / Booking date   </td>
                      <td class="font-weight-semibold">{{$reservation->created_at}}</td>
                    </tr>
                     <tr>
                      <td class="font-weight-semibold">description    </td>
                      <td class="font-weight-semibold">{{$reservation->description }}</td>
                    </tr>
                    
                     
                    
                     
                    

                  </tbody>
                                </table>
                              </div>

                          </div>
                        </div>
                      </div>
                      </div>
                      </div>
                        </div>
                        <br>

                           
                                <br>
                        <br>
                        <div class="container">
                          <div class="row ">
                            <div class="col-lg-12 col-md-12">
                              <div class="card">
                                <div class="card-header">

                                 <h1>Informations client</h1>

                                </div>
                                <div class="card-body">

                                    <div class="card-body leading-normal-2">
                                      <div class="table-responsive">
                                        <table class="table mb-0 table-bordered border-top table-striped text-nowrap">
                                          <thead>

                                          </thead>
                                          <tbody>
                                            <tr>
                                              <td class="font-weight-semibold">Prénom</td>
                                              <td class="font-weight-semibold">{{$reservation->nom}}</td>
                                            </tr>
                                            <tr>
                                              <td class="font-weight-semibold">Email</td>
                                              <td class="font-weight-semibold">{{$reservation->email}}</td>
                                            </tr>
                                            <tr>
                                              <td class="font-weight-semibold">Numéro de téléphone</td>
                                              <td class="font-weight-semibold">{{$reservation->téléphone }}</td>
                                            </tr>

                                          </tbody>
                                        </table>
                                      </div>
                                  </div>
                                </div>
                              </div>
                              </div>
                              </div>
                                </div>
              </div>
              <div class="modal-footer">
                  <a href="{{route('Surmesurrefuser',['id'=>$reservation->id])}}" class="btn btn-danger">Refuser</a>
                <a href="{{route('Surmesuraccepter',['id'=>$reservation->id])}}" class="btn btn-success" >Accepter</a>
              </div>
              </form>
            </div>
          </div>
        </div>
        @endforeach

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.0/axios.min.js" ></script>
