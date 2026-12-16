@extends('html.html')
@section('content')

@include('html.header',['nom'=>"Profil",'urlnom'=>'profil','pays'=>App\Pays::all()])

<!--User Dashboard-->
  <section class="sptb">
    <form action="{{route('updatepassword',['id'=>$user->id])}}" method="get">
                                  @method('PUT')
                                           @csrf
    <div class="container">

      <div class="row">

        <div class="col-xl-3 col-lg-3 col-md-12">
          <div class="card">

            <div class="card-header">
              <h3 class="card-title">Mon tableau de bord</h3>
            </div>
            <div class="card-body text-center item-user">
              <div class="profile-pic">
                <div class="profile-pic-img">
                  <span class="bg-success dots" data-toggle="tooltip" data-placement="top" title="" data-original-title="online"></span>
                  <img src="../../assets/images/faces/male/22.jpg" class="brround" alt="user">
                </div>
                <a href="userprofile.html" class="text-dark"><h4 class="mt-3 mb-0 font-weight-semibold2">{{$user->name}}</h4></a>
              </div>
            </div>
            <aside class="app-sidebar doc-sidebar my-dash">
              <div class="app-sidebar__user clearfix">
                <ul class="side-menu">
                  <li>
                    <a class="side-menu__item " href="/profil"><i class="side-menu__icon fe fe-user"></i><span class="side-menu__label">Edit Profile</span></a>
                  </li>
                  <li>
                    <a class="side-menu__item active " href="/changepassword"><i class="side-menu__icon fe fe-user"></i><span class="side-menu__label">Change mot de passe</span></a>
                  </li>
                  <li>
                    <a class="side-menu__item" href="/logout"><i class="side-menu__icon fe fe-power"></i><span class="side-menu__label">Logout</span></a>
                  </li>
                </ul>
              </div>
            </aside>
          </div>
        </div>
        <div class="col-xl-9 col-lg-9 col-md-12">
          <div class="card mb-0 overflow-hidden">
            <div class="card-header">
              <h3 class="card-title">Mon tableau de bord</h3>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-sm-12 col-md-12">
                  <div class="form-group">
                		<label class="form-label">Mot de passe</label>
                  <input id="password" type="password"   class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                  @error('password')
                                                  <span class="invalid-feedback" role="alert">
                                                               <strong>{{ $message }}</strong>
                                                                </span>
                                                         @enderror
                </div>
                <div class="col-sm-12  col-md-12">
                  <div class="form-group">
                    <label class="form-label">Confirmer le mot de passe</label>
                    <input id="password-confirm"  type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                    @error('checkpassword')
                                              <span class="invalid-feedback" role="alert">
                                                     <strong>{{ $message }}</strong>
                                               </span>
                                             @enderror
                  </div>
                  </div>
                </div>





              </div>
            </div>
            <div class="card-footer">
              <button type="submit" class="btn btn-secondary">Mettre à jour le profil</button>
            </div>
          </div>
        </div>

    </div>


  </div>
    </form>
  </section>
  <!--/User Dashboard-->

  <!--Section-->
  <section class="about-1 cover-image sptb patter-image bg-background-pattern" data-image-src="../../assets/images/pattern/9.png">
    <div class="container content-text">
      <div class="section-title center-block text-center">
        <span class="heading-style text-secondary">Pourquoi </span>
        <h2> choisir Olé Voyages?</h2>

      </div>
      <div class="row">
                                                    <div class="col-md-6 col-lg-4">
                    <div class="item has-matchHeight">
                        <div class="author">
                            <img class="w-8 h-8 mb-4 text-center mx-auto" src="../../assets/images/brand/percentage1.png" alt="Meilleur Prix Garanti">
                            <div class="author-meta">
                                <h4>Meilleur Prix Garanti</h4>
                                                                        <div class="star">
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                </div>
                                                                </div>
                        </div>
                    </div>
                </div>
                                                    <div class="col-md-6 col-lg-4">
                    <div class="item has-matchHeight">
                        <div class="author">
                            <img class="w-8 h-8 mb-4 text-center mx-auto" src="../../assets/images/brand/woman-with-headset.png"  alt="Service client à votre écoute">
                            <div class="author-meta">
                                <h4>Service client à votre écoute</h4>
                                                                        <div class="star">
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                </div>
                                                                </div>
                        </div>
                    </div>
                </div>
                                                    <div class="col-md-6 col-lg-4">
                    <div class="item has-matchHeight">
                        <div class="author">
                            <img class="w-8 h-8 mb-4 text-center mx-auto" src="../../assets/images/brand/football-medal-with-number-1.png"  alt="Pionnier du voyage organisé">
                            <div class="author-meta">
                                <h4>Pionnier du voyage organisé</h4>
                                                                        <div class="star">
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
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
