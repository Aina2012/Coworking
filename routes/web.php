<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\AuthAdmin;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\auth\AuthEtudiant;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\Mes_ReserveController;
use App\Http\Controllers\PayementController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\import\UploadOptionsController;
use App\Http\Controllers\import\UploadEspaceController;
use App\Http\Controllers\import\UploadReservationsController;
use App\Http\Controllers\import\UploadPaiementController;
use App\Http\Controllers\Chiffre_affaire;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/




Route::get('/',[AuthAdmin::class,'admin' ])->name('admin');
Route::get('/doLogin',[AuthAdmin::class, 'doLogin'])->name('login.admin');
Route::prefix('/admin')->group(function(){
    Route::get('/insertAd',[AuthAdmin::class, 'insertionAd']);
    Route::get('/list_paye',[AdminController::class, 'getPayement'])->name('list.payement');
    Route::get('valide_payement/{id_reservation}',[AdminController::class, 'valide_payement'])->name('valide.payement');
    Route::get('/import',[AdminController::class, 'import'])->name('import');
    Route::get('/stat',[AdminController::class, 'stat'])->name('view.stat');
    Route::get('/test',[AdminController::class, 'statistique'])->name('staty');
    Route::get('details',[AdminController::class, 'details_montant'])->name('details.chiffre');
    Route::get('top',[AdminController::class, 'top_chrono'])->name('top');

    Route::get('/reinsialise',[ResetController::class, 'reset_database'])->name('reset_base');
});


Route::prefix('/import')->group(function(){
    Route::post('/option',[UploadOptionsController::class, 'uploadOption'])->name('import.option');
    Route::post('espace',[UploadEspaceController::class, 'uploadEspace'])->name('import.espace');
    Route::post('/reservation',[UploadReservationsController::class, 'uploadReservation'])->name('import.reservation');
    Route::post('payement',[UploadPaiementController::class, 'uploadPaiement'])->name('import.payement');
});



Route::prefix('/client')->group(function(){
    Route::get('/',[AuthEtudiant::class, 'login']);
    Route::post('/doLogin',[AuthEtudiant::class, 'doLogin'])->name('doLogin');
    Route::get('/seReserver/{id_espace?}/{date?}',[ClientController::class, 'reservation'])->name('seReserver');
    Route::post('insert_reservation/{id_espace}/{date}',[ClientController::class, 'insert_reservation'])->name('insert_reservation');
    Route::get('/reservation',[ReservationController::class, 'allReservation'])->name('reservation');
    Route::get('/mes/reservation',[Mes_ReserveController::class, 'mes_reservation'])->name('mes.reservation');
    Route::get('/anulle/{id_reservation}',[Mes_ReserveController::class, 'anullation'])->name('annul.reservation');
    Route::get('/payement/{id_reservation}',[PayementController::class, 'payement'])->name('payement');
    Route::get('/insert/{id_reservation}',[PayementController::class, 'insert_payement'])->name('insert.payement');
});
