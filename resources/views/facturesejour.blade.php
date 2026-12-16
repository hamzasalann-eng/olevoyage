@extends('html.html')
@section('content')

@include('html.header',['nom'=>"Réservation",'urlnom'=>'Détail','pays'=>App\Pays::all()])
<style>
.card-header{
		background: #27398f;
       color:#f59531;
   
	}
	.card-title{
		text-align: center;
	}
	.form-label{
		color:#27398f;
		font-size:15px
  }
</style>
<br>
<br>


<div class="container">

  <div class="row ">

    <div class="col-lg-12 col-md-12">
    <div class="alert alert-success">
													
                          <strong>Olé, Votre pré-réservation a bien été prise en compte! </strong>
                         <hr class="message-inner-separator">
                         <p> Nous vous contacterons le plutôt possible</p>
      </div>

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
 @if($reservation->nb_chamber)
                          <li>{{$reservation->datedebut}}</li>
                          <li>{{$reservation->datefin}}</li>
@else
 <li>{{$reservation->date->dateDebut}}</li>
                          <li>{{$reservation->date->dateFin}}</li>
@endif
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
                      <td class="font-weight-semibold">{{$reservation->chambers->count()}}</td>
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

                   

                    <tr>
                      <td class="font-weight-semibold">Totale: </td>
                      <td class="font-weight-semibold">{{$reservation->Totale}}</td>
                    </tr>
                    @endif
                     <tr>
                      <td class="font-weight-semibold">Payment: </td>
                      <td class="font-weight-semibold">{{$reservation->Payments}}</td>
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
@endsection
