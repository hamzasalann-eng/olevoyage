 
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaysController;
use App\Http\Controllers\VilleController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\SejourController;
use App\Http\Controllers\ParentcategorieController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReservationhoteleController;
use App\Http\Controllers\NewslettersController;
use App\Http\Controllers\SurmesurController;

// ---------------------------------------
// Accueil et pages générales
// ---------------------------------------

Route::get('/', [HomeController::class, 'welcome']);

Route::get('send-mail', [MailController::class, 'sendMail'])
    ->name('replymail');

Route::get('/profil', [HomeController::class, 'profil'])
    ->name('profil')
    ->middleware('auth');

Route::get('edite', function () {
    return view('Reservation.facture');
});

Route::get('contact', function () {
    return view('contact');
})->name('contact');

Route::get('qui-sommes-nous', function () {
    return view('sommesnous');
})->name('quisommesnous');

Route::get('conditions-generales-de-vente', function () {
    return view('Conditionsgeneralesdevente')
        ;
})->name('Conditions_générales_de_vente');

Route::get('changepassword', function () {
    $user = User::findOrFail(Auth::id());

    return view('changepassword', compact('user'));
})->middleware('auth')->name('changepassword');

// ---------------------------------------
// Authentification
// ---------------------------------------

// Si tu utilises Laravel Breeze, ses routes login/register/logout
// sont déjà définies. Ne pas ajouter Auth::routes() ici.

// ---------------------------------------
// Home et voyages
// ---------------------------------------

Route::get('/home', [HomeController::class, 'index'])
    ->name('home')
    ->middleware('auth');

Route::get('tour/{nom}', [HomeController::class, 'detail'])
    ->name('detail');

Route::get('voyagesengroupe/{nom}', [HomeController::class, 'listsejour'])
    ->name('listsejour');

Route::get('voyagesalacarte/{nom}', [
    HomeController::class,
    'listsejourvoyagesalacarte'
])->name('voyagesalacarte');

Route::get('voyagespromo/{nom}', [HomeController::class, 'Voyagespromo'])
    ->name('Voyagespromo');

Route::get('Categorie/{nom}', [
    HomeController::class,
    'listsejourparcategorie'
])->name('listsejourparcategorie');

Route::get('Hotels', [HomeController::class, 'listHotel'])
    ->name('listhotel');

Route::get('Hotels/{nom}', [
    HomeController::class,
    'listsejourparhotel'
])->name('listsejourparhotel');

Route::get('sejour/pdf/{id}', [HomeController::class, 'sejourpdf'])
    ->name('sejourpdf');

Route::get('reservation/{nom}/{datedebut}/{datefin}', [
    HomeController::class,
    'reservation'
]);

Route::get('reservationpack/{nom}', [
    HomeController::class,
    'reservationpack'
]);

Route::get('rehcerchetour', [HomeController::class, 'rehcerchetour'])
    ->name('rehcerchetour');

Route::get('multerecherch', [HomeController::class, 'multerecherch'])
    ->name('multerecherch');

Route::get('SurMesure', [HomeController::class, 'SurMesure'])
    ->name('SurMesure');

// ---------------------------------------
// Clients
// ---------------------------------------

Route::resource('client', UserController::class);

Route::get('deleteuser/{id}', [UserController::class, 'destroy'])
    ->name('deleteuser');

Route::get('editeclient/{id}', [UserController::class, 'editeclient'])
    ->name('editeclient');

Route::get('Searchnom', [UserController::class, 'Searchnom'])
    ->name('Searchnom');

// ---------------------------------------
// Managers
// ---------------------------------------

Route::resource('Manager', ManagerController::class);

Route::get('editemanager/{id}', [
    UserController::class,
    'editeclient'
])->name('editemanager');

// ---------------------------------------
// Administration
// ---------------------------------------

Route::resource('admin', AdminController::class);

Route::get('Monprofil', [AdminController::class, 'profiladmin'])
    ->name('profiladmin');

Route::get('miseajourprofil', [AdminController::class, 'editeadmin'])
    ->name('editeadmin');

Route::get('updatepassword/{id}', [
    AdminController::class,
    'updatepassword'
])->name('updatepassword');

Route::get('Parametre', [AdminController::class, 'Parametre'])
    ->name('Parametre');

Route::get('Loguser', [AdminController::class, 'Loguser'])
    ->name('Loguser');

// ---------------------------------------
// Pays
// ---------------------------------------

Route::resource('pays', PaysController::class);

Route::get('deletepays/{id}', [PaysController::class, 'destroy'])
    ->name('deletepays');

// ---------------------------------------
// Villes
// ---------------------------------------

Route::resource('ville', VilleController::class);

Route::get('deleteville/{id}', [VilleController::class, 'destroy'])
    ->name('deleteville');

// ---------------------------------------
// Hôtels
// ---------------------------------------

Route::resource('hotel', HotelController::class);

Route::get('Hotel/ajoute', [HotelController::class, 'create'])
    ->name('addhotel');

Route::get('Hotel/list', [HotelController::class, 'index'])
    ->name('hotelist');

Route::get('deletehotel/{id}', [HotelController::class, 'destroy'])
    ->name('deletehotel');

Route::get('deleteimages/{id}', [HotelController::class, 'deleteimages'])
    ->name('deleteimages');

Route::get('Searchhotel', [HotelController::class, 'Searchhotel'])
    ->name('Searchhotel');

Route::get('deleteincludehotels/{id}', [
    HotelController::class,
    'deleteincludehotels'
])->name('deleteincludehotels');

// ---------------------------------------
// Séjours
// ---------------------------------------

Route::resource('sejour', SejourController::class);

Route::get('Sejout/ajoute', [SejourController::class, 'create'])
    ->name('addsejour');

Route::get('Sejout/listes', [SejourController::class, 'index'])
    ->name('sejourlist');

Route::get('deletesejour/{id}', [SejourController::class, 'destroy'])
    ->name('deletesejour');

Route::get('deletedates/{id}', [SejourController::class, 'deletedates'])
    ->name('deletedates');

Route::get('deleteimagess/{id}', [
    SejourController::class,
    'deleteimagess'
])->name('deleteimagess');

Route::get('deletetarifs/{id}', [SejourController::class, 'deletetarifs'])
    ->name('deletetarifs');

Route::get('deleteoptions/{id}', [SejourController::class, 'deleteoptions'])
    ->name('deleteoptions');

Route::get('deleteincludesejour/{id}', [
    SejourController::class,
    'deleteincludesejour'
])->name('deleteincludesejour');

Route::get('deletelieux/{id}', [SejourController::class, 'deletelieux'])
    ->name('deletelieux');

Route::get('Searchcategorie', [SejourController::class, 'Searchcategorie'])
    ->name('Searchcategorie');

Route::get('Searchtitre', [SejourController::class, 'Searchtitre'])
    ->name('Searchtitre');

Route::get('Searchville', [SejourController::class, 'Searchville'])
    ->name('Searchville');

Route::post('addcommentaire/{id}', [
    SejourController::class,
    'addcommentaire'
])->name('addcommentaire');

Route::get('deletecommentaire/{id}', [
    SejourController::class,
    'deletecommentaire'
])->name('deletecommentaire');

Route::post('addsouscommentaire', [
    SejourController::class,
    'addsouscommentaire'
])->name('addsouscommentaire');

Route::get('stautsouscommentaire', [
    SejourController::class,
    'stautsouscommentaire'
])->name('stautsouscommentaire');

Route::post('updatedate', [SejourController::class, 'updatedate'])
    ->name('updatedate');

Route::post('top', [SejourController::class, 'top'])
    ->name('top');

Route::post('sansvisa', [SejourController::class, 'sansvisa'])
    ->name('sans_visa');

Route::post('Croisiere', [SejourController::class, 'Croisiere'])
    ->name('Croisiere');

Route::post('hotel', [SejourController::class, 'hotel'])
    ->name('hotel');

Route::get('sejourletranger', [
    SejourController::class,
    'sejourletranger'
])->name('sejourletranger');

Route::post('en_groupe', [
    SejourController::class,
    'change_sejour_en_groupe'
])->name('change_sejour_en_groupe');

Route::post('sejour_la_carte', [
    SejourController::class,
    'change_sejour_a_la_carte'
])->name('change_sejour_a_la_carte');

Route::post('sendwhatsapp', [
    SejourController::class,
    'sendwhatsapp'
])->name('sendwhatsapp');

// ---------------------------------------
// Catégories
// ---------------------------------------

Route::resource('ParentCategorie', ParentcategorieController::class);

Route::get('deleteParentCategorie/{id}', [
    ParentcategorieController::class,
    'destroy'
])->name('deleteParentCategorie');

Route::resource('categories', CategorieController::class);

Route::get('deletecategories/{id}', [
    CategorieController::class,
    'destroy'
])->name('deletecategories');

// ---------------------------------------
// Paiements
// ---------------------------------------

Route::resource('payment', PaymentController::class);

Route::get('deletepayment/{id}', [
    PaymentController::class,
    'destroy'
])->name('deletepayment');

// ---------------------------------------
// Réservations
// ---------------------------------------

Route::get('Searchsejour', [
    ReservationController::class,
    'Searchsejour'
])->name('Searchsejour');

Route::get('deletereservation/{id}', [
    ReservationController::class,
    'destroy'
])->name('deletereservation');

Route::get('Searchnumero', [
    ReservationController::class,
    'Searchnumero'
])->name('Searchnumero');

Route::get('Searchnomclient', [
    ReservationController::class,
    'Searchnomclient'
])->name('Searchnomclient');

Route::resource('resarvation', ReservationController::class);

Route::get('reservation/voucher/{id}', [
    ReservationController::class,
    'facture'
])->name('reservationfacture');

Route::get('reservation/refuser/{id}', [
    ReservationController::class,
    'reservationrefuser'
])->name('reservationrefuser');

Route::get('reservation/accepter/{id}', [
    ReservationController::class,
    'reservationaccepter'
])->name('reservationaccepter');

Route::get('ReservationExcel/{id}', [
    ReservationController::class,
    'ReservationExcel'
])->name('ReservationExcel');

Route::get('Reservationdate/{id}', [
    ReservationController::class,
    'Reservationdate'
])->name('Reservationdate');

Route::get('resevation/payment/{id}', [
    ReservationController::class,
    'payment'
])->name('reservationpayment');

Route::get('confirm_reservation', [
    ReservationController::class,
    'updatepayment'
])->name('updatepayment');

// ---------------------------------------
// Réservations d'hôtels
// ---------------------------------------

Route::resource('reservationhotel', ReservationhoteleController::class);

Route::get('deletereservationhotel/{id}', [
    ReservationhoteleController::class,
    'destroy'
])->name('deletereservationhotel');

Route::get('reservationhotel/accepter/{id}', [
    ReservationhoteleController::class,
    'reservationaccepter'
])->name('reservationhotelaccepter');

Route::get('reservationhotel/refuser/{id}', [
    ReservationhoteleController::class,
    'reservationrefuser'
])->name('reservationhotelrefuser');

// ---------------------------------------
// Newsletter
// ---------------------------------------

Route::resource('newslettre', NewslettersController::class);

Route::post('newslettre', [NewslettersController::class, 'store'])
    ->name('add');

// ---------------------------------------
// Réservations sur mesure
// ---------------------------------------

Route::resource('Surmesur', SurmesurController::class);

// URLs distinctes pour éviter les conflits avec reservationhotel
Route::get('surmesur/refuser/{id}', [
    SurmesurController::class,
    'Surmesurrefuser'
])->name('Surmesurrefuser');

Route::get('surmesur/accepter/{id}', [
    SurmesurController::class,
    'Surmesuraccepter'
])->name('Surmesuraccepter');

// ---------------------------------------
// CAN
// ---------------------------------------

Route::get('can2025Match', function () {
    return view('can');
});
require __DIR__.'/auth.php';
require __DIR__.'/catalogue.php';
