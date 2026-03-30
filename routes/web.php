<?php
use App\Http\Controllers\AuthentificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TableauDeBordController;
use App\Http\Controllers\AssuranceController;
//use App\Http\Model\PaysQuery ;
//
//$collectionDePays = PaysQuery::create()->find();
//dd($collectionDePays);
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})-> name('r-accueil');

Route::post('/authentification', [AuthentificationController::class, 'authentificationCompteUtilisateur'])
        ->name('r-authentification');

Route::get('/deconnexion', [AuthentificationController::class, 'deconnexion'])
        ->name('r-deconnexion');



Route::group(['prefix' => 'reservation','middleware'=>['verify.propel.authentification']], function () {
    Route::get('saisirReservation', [ReservationController::class, 'saisirReservation'])
            ->name('r-saisirReservation');
    Route::post('ajouterReservation', [ReservationController::class, 'ajouterReservation'])
            ->name('r-ajouterReservation');
    Route::post('ajouterLigneReservation', [ReservationController::class, 'ajouterLigneDeReservation'])
            ->name('r-ajouterLigneReservation');
    Route::post('finaliserLaReservation', [ReservationController::class, 'finaliserLaReservation'])
            ->name('r-finaliserLaReservation');   
    Route::get('consulterLesReservations', [ReservationController::class, 'consulterLesReservations'])
            ->name('r-consulterLesReservations');
    Route::get('rechercherUneReservation', [ReservationController::class, 'rechercherUneReservation'])
            ->name('r-rechercherUneReservation');
    Route::post('resultatRechercheReservation', [ReservationController::class, 'resultatRechercheReservation'])
            ->name('r-resultatRechercheReservation');
});

Route::group(['prefix' => 'tableauDeBord'], function () {
    Route::get('nombreDeReservationParMois', [TableauDeBordController::class, 'nombreDeReservationParMois'])
            ->name('r-nombreDeReservationParMois');
});

Route::group(['prefix' => 'assurance'], function () {
    Route::get('consultationTypeAssurance', [AssuranceController::class, 'consultationTypeAssurance'])
            ->name('r-consultationAssurance');
    Route::get('saisirTypeAssurance', [AssuranceController::class, 'saisirTypeAssurance'])
            ->name('r-saisirAssurance');
    Route::post('ajouterTypeAssurance', [AssuranceController::class, 'ajouterTypeAssurance'])
            ->name('r-ajouterTypeAssurance');
    Route::get('consulterSouscriptionAssurance', [AssuranceController::class, 'consulterSouscriptionAssurance'])
            ->name('r-consulterSouscriptionAssurance');
    
});

/*route pour accéder au formulaire de saisie du code à usage unique*/
Route::get('/verificationTfa', function(){
    return view('tfa.verificationTfa');
})->name('r-verificationTfa');

/*route pour vérifier si le code à usage unique saisi est correct*/
Route::post('/verificationTfa', [AuthentificationController::class, 'verificationTfa'])
        ->name('r-verificationTfa');

/*route pour accéder au QrCode permettant de configurer son TOTP*/
Route::get('/configurationTfa', [AuthentificationController::class, 'configurationTfa'])
        ->name('r-configurationTfa');

/*route pour accéder au QrCode permettant de reconfigurer son TOTP*/
Route::post('/reConfigurationTfa', [AuthentificationController::class, 'reConfigurationTfa'])
        ->name('r-reConfigurationTfa');

Route::post('/deconnexion', [AuthentificationController::class, 'deconnexion'])
        ->name('r-deconnexion');

