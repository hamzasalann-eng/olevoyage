<style>
  h2{color:white}
  .itable, .th, .td {
  border: 1px solid black;
  border-collapse: collapse;
}
</style>
<div style="margin-top:-30px" class="container">
<div class="section-title center-block text-center">
      <div class="sticky">
        
          <div class="container">
            <a id="horizontal-navtoggle" class="animated-arrow"><span></span></a>
            <span class="smllogo"><a href="/"><img src="images/logo.png" alt=""></a></span>
          </div>
        
      </div>
      <h1  style="margin-left:40% ;color:orange">VOUCHER </h1>
      <p></p>
    </div>
  <div style="margin-top:-50px"  class="row ">
    <div class="col-lg-12 col-md-12">
      <div class="card">
        <div style="background-color:grey" class="card-header">
        <h2 >Information de la Réservation / Booking</h2>
        </div>
        <div class="card-body">
            <div class="card-body leading-normal-2">
              <div class="table-responsive">
                <table class="table mb-0 table-bordered border-top table-striped text-nowrap">
                  <thead>
                  </thead>
                  <tbody>
                    <tr>
                      <td class="font-weight-semibold">Date de confirmation Réservation /Booking date:</td>
                      <td class="font-weight-semibold">{{$reservation->created_at->format('d/m/Y')}}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Nom Client /Pax Name :</td>
                      <td class="font-weight-semibold">{{$reservation->user->name}}</td>
                    </tr>
                    <tr>
                      <td class="font-weight-semibold">Telephone :</td>
                      <td class="font-weight-semibold">{{$reservation->user->telephone}}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
          </div>
        </div>
      </div>
      </div>

      <div class="col-lg-12 col-md-12">

<div class="card">

  <div style="background-color:grey" class="card-header">
  <h2 >Prestataire</h2>
  </div>
  <div class="card-body">
      <div class="card-body leading-normal-2">
        <div class="table-responsive">
          <table class="table mb-0 table-bordered border-top table-striped text-nowrap">
            <thead>
            </thead>
            <tbody>
              <tr>
                <td class="font-weight-semibold">Prestataire: </td>
                <td class="font-weight-semibold">Olé Voyages</td>
              </tr>
              <tr>
                <td class="font-weight-semibold">Type Prestation: </td>
                <td class="font-weight-semibold">{{$reservation->sejour->ville->nom}}</td>
              </tr>
              <tr>
                <td class="font-weight-semibold">Telephone: </td>
                <td class="font-weight-semibold">+212 0520 220 422</td>
              </tr>


            </tbody>
          </table>
        </div>

    </div>
  </div>
</div>
</div>
<div class="col-lg-12 col-md-12">

<div  style="margin-top:-20px" class="card">
  <div style="background-color:grey" class="card-header">
  <h2 >Information de la réservation/ Booking information</h2>
  </div>
  <div class="card-body">
      <div class="card-body leading-normal-2">
        <div class="table-responsive ">
          <table class="itable" >
            <thead >
              <th class="td"   >  De/Form  </th>
              <th class="td" style="width:100px" >  A/To</th>
              <th class="td" > Type de chamber</th>
              <th class="td" >Adultes /<br>Chamber/<br>Adults/Room</th>
              <th class="td" >Enfants /<br>Chamber/<br>Adults/Room</th>
              <th class="td" >Bébé/<br>Chamber/<br>Baby/<br>Room</th>
              <th class="td" >Ville de d'epart /<br>departure city</th>
            </thead>
              <tr >
              </tr>
              <tr class="tr">
                <td  class="td " style=" text-align: center;"  >{{$reservation->date->dateDebut}} </td>
                <td class="td" style=" text-align: center;" >{{$reservation->date->dateFin}} </td>
                <td class="td " style=" text-align: center;" >Double </td>
                <td class="td text-cente" style=" text-align: center;" > 0{{$reservation->nb_adulte}} </td>
                <td class="td text-cente" style=" text-align: center;" > 0{{$reservation->nb_enfant}} </td>
                <td class="td text-cente"  style=" text-align: center;"> 0</td>
                <td class="td text-cente" style=" text-align: center;" > {{$reservation->lieuxdepart}} </td>
               
              </tr>
            
             
          </table>
        </div>

    </div>
  </div>
</div>
</div>

<div class="col-lg-12 col-md-12">

<div class="card">

  <div style="background-color:grey" class="card-header">
  <h2 >Réglement</h2>
  </div>

  <div style="margin-top:-20px" class="card-body">

      <div class="card-body leading-normal-2">
        <div class="table-responsive ">
          <table class="itable" style="width:100%" >
        
           
              <tr class="tr">
                <td  class="td text-center" >
                  <table>
                  <tr>
                    <td>Total : </td>
                    <td>{{$reservation->Totale}} DH</td>
                  </tr>
                  <tr>
                    <td>Avance :</td>
                    <td>{{$reservation->Avance}} DH</td>
                  </tr>
                  <tr>
                    <td>Reste :</td>
                    <td>{{$reservation->Totale-$reservation->Avance}} DH</td>
                  </tr>
                 
                  </table>
                </td>
                <td class="td" >Mode de Paiement
                <table>
                  <tr>
                    <td><input style="padding: 0px 20px" type="checkbox">    </td>
                    <td>Espéce</td>
                  </tr>
                  <tr>
                    <td><input style="padding: 0px 20px" type="checkbox"></td>
                    <td>  Chéque</td>
                  </tr>
                  <tr>
                    <td><input style="padding: 0px 20px" type="checkbox"></td>
                    <td> Virsement </td>
                  </tr>
                  <tr>
                    <td><input  style="padding: 0px 20px" type="checkbox" checked></td>
                    <td> Virement </td>
                  </tr>
                 
                  </table>
                </td>
                
              </tr>
    
          </table>
        </div>

    </div>
  </div>
</div>
</div>


<div class="col-lg-12 col-md-12">

<div class="card">

  <div style="background-color:grey" class="card-header">
  <h2 >Information / Fournisseur</h2>
  </div>

  <div class="card-body">

      <div class="card-body leading-normal-2">
        <div class="table-responsive ">
          <table  style="width:100%" >
           
              <tbody>
              <tr>
                <td class="font-weight-semibold">Nom Fournisseur: </td>
                <td class="font-weight-semibold">{{Auth::user()->name}}</td>
              </tr>
              </tbody>

          </table>
        </div>

    </div>
  </div>
</div>
</div>
<div style="margin-top:-20px" class="col-lg-12 col-md-12">

<div class="card">

  <div style="background-color:grey" class="card-header">
  <h2 >Observation / Remarks</h2>
  </div>

  <div style="margin-top:-30px" class="card-body">
   
         <p>-Toute personne d'etentrice de ce Voucher doit présenter une piéce d'indentité<br>
         Les couple doivent présenter leur acte de mariage<br>
        -priére de respercter les heures de départ indiquées . Aucun retard ne sera permis pour le bon 
        déroulement du programme .<br>
        - NB Cher client(s), nous vous informons que le siége que vous occuperez en début de
         voyage sera le votre durant toute la durée de l'excursion et aucun changement de place ne 
        peut se faire sans l'accord péalable de l'accompagnateur .Merci</p>
     
  </div>
</div>
</div>
      </div>
        </div>
       
       
       

               