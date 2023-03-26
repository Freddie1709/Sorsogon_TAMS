<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', [App\Http\Controllers\LandingController::class, 'index'])->name('landing');
Route::get('/events', [App\Http\Controllers\LandingController::class, 'events'])->name('landing.events');
Route::get('/spots', [App\Http\Controllers\LandingController::class, 'spots'])->name('spots');
Route::get('/about', [App\Http\Controllers\LandingController::class, 'about'])->name('about');
Route::get('/establishments', [App\Http\Controllers\LandingController::class, 'establishments'])->name('landing.establishments');

Auth::routes();

Route::get('/portal', function () {

    if(Auth::check()) {
        return redirect()->route('overview');
    } else {
        return view('auth.login');
    }
    
})->name('portal');

Route::get('logout', function ()
{
    auth()->logout();
    Session()->flush();

    return Redirect::to('/login');

})->name('logout');

// Dashboard
Route::get('/tams/overview', [App\Http\Controllers\DashboardController::class, 'dashboard'])->name('overview')->middleware('auth');

// Establishments
Route::get('/tams/establishments', [App\Http\Controllers\EstablishmentController::class, 'establishments'])->name('establishments')->middleware('auth');
Route::get('/tams/establishments/get-tourists/{id}', [App\Http\Controllers\EstablishmentController::class, 'getTourists'])->name('establishments.getTourists')->middleware('auth');
Route::get('/tams/establishments/get-info/{id}', [App\Http\Controllers\EstablishmentController::class, 'getInfo'])->name('establishments.getInfo')->middleware('auth');

Route::get('/tams/establishments/verify/{id}', [App\Http\Controllers\EstablishmentController::class, 'verify'])->name('verify.establishment')->middleware('auth');

Route::get('/tams/my-hotel', [App\Http\Controllers\EstablishmentController::class, 'myHotel'])->name('my-hotel')->middleware('auth');
Route::post('/tams/my-hotel/add', [App\Http\Controllers\EstablishmentController::class, 'add'])->name('add.my-hotel')->middleware('auth');
Route::post('/tams/my-hotel/add', [App\Http\Controllers\EstablishmentController::class, 'add'])->name('add.my-hotel')->middleware('auth');

// Tourist
Route::get('/tams/tourists', [App\Http\Controllers\TouristController::class, 'tourists'])->name('tourists')->middleware('auth');
Route::get('/tams/arrived-tourists', [App\Http\Controllers\TouristController::class, 'arrived'])->name('arrived-tourists')->middleware('auth');
Route::post('/tams/tourists/add', [App\Http\Controllers\TouristController::class, 'add'])->name('add.tourists')->middleware('auth');

Route::get('/get-tourist-data/{id}', [App\Http\Controllers\TouristController::class, 'getData'])->middleware('auth');
Route::post('/tams/tourists/checkout', [App\Http\Controllers\TouristController::class, 'checkout'])->name('checkout.tourists')->middleware('auth');

// Events
Route::get('/tams/events', [App\Http\Controllers\EventController::class, 'index'])->name('events')->middleware('auth');
Route::post('/tams/events/add', [App\Http\Controllers\EventController::class, 'add'])->name('add.events')->middleware('auth');

// Hotspots
Route::get('/tams/hotspots', [App\Http\Controllers\HotspotController::class, 'index'])->name('hotspots')->middleware('auth');
Route::post('/tams/hotspots/add', [App\Http\Controllers\HotspotController::class, 'add'])->name('add.hotspots')->middleware('auth');

// Officers
Route::get('/tams/officers', [App\Http\Controllers\OfficerController::class, 'index'])->name('officers')->middleware('auth');
Route::post('/tams/officers/add', [App\Http\Controllers\OfficerController::class, 'add'])->name('add.officers')->middleware('auth');

// Reports
Route::get('/tams/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports')->middleware('auth');
Route::get('/tams/reports/region', [App\Http\Controllers\ReportController::class, 'region'])->name('region')->middleware('auth');
Route::get('/tams/reports/type', [App\Http\Controllers\ReportController::class, 'type'])->name('type')->middleware('auth');
Route::get('/tams/reports/age', [App\Http\Controllers\ReportController::class, 'age'])->name('age')->middleware('auth');
Route::get('/tams/reports/monthly', [App\Http\Controllers\ReportController::class, 'monthly'])->name('monthly')->middleware('auth');
Route::get('/tams/reports/monthly/region', [App\Http\Controllers\ReportController::class, 'monthly_region'])->name('monthly.region')->middleware('auth');
Route::get('/tams/reports/municipality', [App\Http\Controllers\ReportController::class, 'municipality'])->name('municipality.reports')->middleware('auth');


Route::get('/tams/reports/filter', [App\Http\Controllers\ReportController::class, 'filter_reports'])->name('filter.reports')->middleware('auth');
Route::get('/tams/reports/age/filter', [App\Http\Controllers\ReportController::class, 'filter_age'])->name('filter.age')->middleware('auth');
Route::get('/tams/reports/region/filter', [App\Http\Controllers\ReportController::class, 'filter_region'])->name('filter.region')->middleware('auth');
Route::get('/tams/reports/type/filter', [App\Http\Controllers\ReportController::class, 'filter_type'])->name('filter.type')->middleware('auth');
Route::get('/tams/reports/municipality/filter', [App\Http\Controllers\ReportController::class, 'filter_municipality'])->name('filter.municipality')->middleware('auth');

// Owner Reports
Route::get('/tams/owner-reports', [App\Http\Controllers\ReportController::class, 'ownerReport'])->name('owner.reports')->middleware('auth');
Route::get('/tams/owner-reports/region', [App\Http\Controllers\ReportController::class, 'ownerReportRegion'])->name('owner.reports.region')->middleware('auth');
Route::get('/tams/owner-reports/type', [App\Http\Controllers\ReportController::class, 'ownerReportType'])->name('owner.reports.type')->middleware('auth');
Route::get('/tams/owner-reports/age', [App\Http\Controllers\ReportController::class, 'ownerReportAge'])->name('owner.reports.age')->middleware('auth');


Route::get('/tams/owner-reports/filter', [App\Http\Controllers\ReportController::class, 'filter_ownerReport'])->name('filter.owner.reports')->middleware('auth');
Route::get('/tams/owner-reports/region/filter', [App\Http\Controllers\ReportController::class, 'filter_ownerReportRegion'])->name('filter.owner.reports.region')->middleware('auth');
Route::get('/tams/owner-reports/type/filter', [App\Http\Controllers\ReportController::class, 'filter_ownerReportType'])->name('filter.owner.reports.age')->middleware('auth');
Route::get('/tams/owner-reports/age/filter', [App\Http\Controllers\ReportController::class, 'filter_ownerReportAge'])->name('filter.owner.reports.type')->middleware('auth');

// Municipalities
Route::get('/sorsogon-city', [App\Http\Controllers\MunicipalityController::class, 'sorsogon_city'])->name('sorsogon_city');
Route::get('/donsol', [App\Http\Controllers\MunicipalityController::class, 'donsol'])->name('donsol');
Route::get('/pilar', [App\Http\Controllers\MunicipalityController::class, 'pilar'])->name('pilar');
Route::get('/castilla', [App\Http\Controllers\MunicipalityController::class, 'castilla'])->name('castilla');
Route::get('/prieto-diaz', [App\Http\Controllers\MunicipalityController::class, 'prieto_diaz'])->name('prieto_diaz');
Route::get('/gubat', [App\Http\Controllers\MunicipalityController::class, 'gubat'])->name('gubat');
Route::get('/barcelona', [App\Http\Controllers\MunicipalityController::class, 'barcelona'])->name('barcelona');
Route::get('/bulusan', [App\Http\Controllers\MunicipalityController::class, 'bulusan'])->name('bulusan');
Route::get('/sta-magdalena', [App\Http\Controllers\MunicipalityController::class, 'sta_magdalena'])->name('sta_magdalena');
Route::get('/matnog', [App\Http\Controllers\MunicipalityController::class, 'matnog'])->name('matnog');
Route::get('/bulan', [App\Http\Controllers\MunicipalityController::class, 'bulan'])->name('bulan');
Route::get('/irosn', [App\Http\Controllers\MunicipalityController::class, 'irosin'])->name('irosin');
Route::get('/casiguran', [App\Http\Controllers\MunicipalityController::class, 'casiguran'])->name('casiguran');
Route::get('/juban', [App\Http\Controllers\MunicipalityController::class, 'juban'])->name('juban');
Route::get('/magallanes', [App\Http\Controllers\MunicipalityController::class, 'magallanes'])->name('magallanes');


