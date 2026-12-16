
@extends('html.html')
@section('content')

@include('html.header',['nom'=>"List",'urlnom'=>'list','pays'=>App\Pays::all()])
<br>


<div class="container">

  <div class="row ">
    <div class="col-lg-12 col-md-12">

      <div class="card">

        <div class="card-header">

              <h1>Informations de Reservation</h1>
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
                      <td class="font-weight-semibold">Nom de l'hotel</td>
                      <td class="font-weight-semibold">{{$reservation->hotel->nom}}</td>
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
                      <td class="font-weight-semibold">Date de réservation / Booking date	</td>
                      <td class="font-weight-semibold">{{$reservation->created_at}}</td>
                    </tr>
                    
                    <tr>
                      <td class="font-weight-semibold">Personnes:	</td>
                      <td class="font-weight-semibold">{{$reservation->nb_adulte}}</td>
                    </tr>
                    @if($reservation->nb_enfant !=0)
                    <tr>
                      <td class="font-weight-semibold">Enfant: </td>
                      <td class="font-weight-semibold">{{$reservation->nb_enfant}}</td>
                    </tr>
                    @endif
                    
                    <tr>
                      <td class="font-weight-semibold">Payment:	</td>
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
                              <td class="font-weight-semibold">{{$reservation->user->name}}</td>
                            </tr>
                            <tr>
                              <td class="font-weight-semibold">Email</td>
                              <td class="font-weight-semibold">{{$reservation->user->email}}</td>
                            </tr>
                            <tr>
                              <td class="font-weight-semibold">Numéro de téléphone</td>
                              <td class="font-weight-semibold">{{$reservation->user->telephone}}</td>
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

                <div class="container" >
                  <div class="row ">
                    <div class="col-md-12 offset-md-2">
                <div class="b-footer" style="margin-top: 0px;">
      <div class="b-container">
          <div class="gmail_signature" data-smartmail="gmail_signature">
  <div dir="ltr">
  <div>
  <div dir="ltr">
  <div>
  <div dir="ltr">
  <table style="width: 480px; font-size: 9pt; font-family: Arial,sans-serif; line-height: 14px;" cellspacing="0" cellpadding="0">
  <tbody>
  <tr>
  <td style="width: 480px; padding-bottom: 5px; color: #3c3c3b;" colspan="2">&nbsp;</td>
  </tr>
  <tr>
  <td style="width: 480px; color: #1793d2; padding-bottom: 5px;" colspan="2">&nbsp;</td>
  </tr>
  <tr>
  <td style="width: 480px; padding-bottom: 2px; border-top: 1px dotted #131313;" colspan="2">&nbsp;</td>
  </tr>
  <tr>
  <td style="width: 120px; vertical-align: middle;" valign="middle"><a href="/" target="_blank" rel="noopener"><img style="width: 88px; height: 88px; border: 0px none;" src="https://lh3.googleusercontent.com/UbRaqwHKn1lHEZN2htXzHjQSBhWblqpYQocbv_7WxxDArHkRTH0e-h6txGnm9u7khjZFmY5nLLUTgIcr3MX9N7mY-GxrczvxmlT1ysDUdXsKIHSQ597N-fy0zbdvH2Nn8A0XJsIjC-08GofhJCKxdKvdbu2t-YNH4ytX7x3C3yoEb-EVC7BQm3cn4Kc5gF8mGG87H-S7G0lLxfG2SHgK8qdQmhBL4wuNyM8FbNYWj-7aUyhXbeFAn-BDiDl2Sblm08NmzQ9NYP3y8LgLE0PGpRjbaFD5gssT6UfYOhwrjyDZUjwAY_UT6PMSu-dl-y3PQ3joiLCZv-YdOjaMQ8HRDGHfZGOrYmUgVJzVFaF1g-vInD9A-prFQv8SGKSy7SWr5DOhGWmuFGytHoYL4KUiSjkkjsJZt8XbVD9JiQMShxVMBwVFOhB_GtBkdIH_Hypi9XDbNSX2R0UCJFV9CGmv-kZeXmj3NEsWh3D6LMJypY5bjgg0evm4lghRaT1_eHg2IDXBz0LTGW0BPO3PS4uflys18s4nJLNWALzhPSvWqOE6FAYZXb0D9ZwuyYxl-l6kO5PQ8_0webZxq5M9uWTbrHLcotLidg96DU1lDBCrF8hif0-Z1BBWiNfyYIloHjbtl03XYILCCGyt2Nj_XTe3GqHvcI2vqkNxI-eWhGeW8JpDZaqm0TJHsWCoSyU=s328-no" alt="Logo" width="88" height="88" border="0"></a></td>
  <td style="width: 360px; color: #131313; font-family: Arial,sans-serif; vertical-align: middle;" valign="middle">
  <table cellspacing="0" cellpadding="0">
  <tbody>
  <tr>
  <td style="padding: 1px;"><span style="font-family: Arial,sans-serif; font-size: 9pt; color: #131313;">Téléphone: <strong>+212 522 236 465/0522 991 372<br></strong></span></td>
  </tr>
  <tr>
  <td style="padding: 1px;"><span style="font-family: Arial,sans-serif; font-size: 9pt; color: #131313;">Mobile: <strong>+212 661 577 450/0608 161 617<br></strong></span></td>
  </tr>
  <tr>
  <td style="font-family: Arial,sans-serif; font-size: 9pt; color: #131313; padding: 1px;"><strong><span style="font-family: Arial,sans-serif; font-size: 9pt; color: #131313;"><a href="mailto:contact@olevoyages.ma" target="_blank" rel="noopener">contact@olevoyages.ma</a></span></strong> <br> <strong><a style="font-family: Arial,sans-serif; font-size: 9pt; text-decoration: none;" href="http://www.olevoyages.ma" target="_blank" rel="noopener"><span style="font-family: Arial,sans-serif; font-size: 9pt; color: #131313;">www.olevoyages.ma</span></a></strong></td>
  </tr>
  <tr>
  <td style="color: #131313; padding: 1px;"><strong><span style="font-family: Arial,sans-serif; font-size: 9pt; color: #131313;">Olé Voyages, 30 Rue Bnou Zarara Maarif, Casablanca </span></strong></td>
  </tr>
  <tr>
  <td style="padding-top: 2px; padding-left: 1px;"><span style="display: inline-block; height: 23px;"><a href="https://www.facebook.com/Olevoyages.ma" target="_blank" rel="noopener"><img style="border: 0px none; height: 23px; width: 23px;" src="https://codetwocdn.azureedge.net/images/mail-signatures/generator/compact-logo/fb.png" alt="Facebook icon" width="23" height="23" border="0"></a>&nbsp;&nbsp;<a href="https://www.instagram.com/olevoyagesma/" target="_blank" rel="noopener"><img style="border: 0px none; height: 23px; width: 23px;" src="https://codetwocdn.azureedge.net/images/mail-signatures/generator/compact-logo/it.png" alt="Instagram icon" width="23" height="23" border="0"></a></span></td>
  </tr>
  </tbody>
  </table>
  </td>
  </tr>
  <tr>
  <td style="width: 480px; padding-top: 2px; border-bottom: 1px dotted #131313;" colspan="2">&nbsp;</td>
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
</div>
    </div>
</div>
@endsection
