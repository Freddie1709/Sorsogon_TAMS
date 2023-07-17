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

Auth::routes();

Route::get('/', function () {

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
Route::get('/overview', [App\Http\Controllers\DashboardController::class, 'dashboard'])->name('overview')->middleware('auth');

// Establishments
Route::get('/establishments/accredited', [App\Http\Controllers\EstablishmentController::class, 'establishments_acc'])->name('establishments.accredited')->middleware('auth');
Route::get('/establishments/non-accredited', [App\Http\Controllers\EstablishmentController::class, 'establishments_n_acc'])->name('establishments.nonaccredited')->middleware('auth');
Route::get('/establishments/get-tourists/{id}', [App\Http\Controllers\EstablishmentController::class, 'getTourists'])->name('establishments.getTourists')->middleware('auth');
Route::get('/establishments/get-info/{id}', [App\Http\Controllers\EstablishmentController::class, 'getInfo'])->name('establishments.getInfo')->middleware('auth');

Route::get('/establishments/verify/{id}', [App\Http\Controllers\EstablishmentController::class, 'verify'])->name('verify.establishment')->middleware('auth');

Route::get('/my-hotel', [App\Http\Controllers\EstablishmentController::class, 'myHotel'])->name('my-hotel')->middleware('auth');
Route::post('/my-hotel/add', [App\Http\Controllers\EstablishmentController::class, 'add'])->name('add.my-hotel')->middleware('auth');

Route::get('/managers', [App\Http\Controllers\EstablishmentController::class, 'managers'])->name('managers')->middleware('auth');
Route::post('/managers/add', [App\Http\Controllers\EstablishmentController::class, 'managers_add'])->name('managers.add')->middleware('auth');

// Tourist
Route::get('/tourists', [App\Http\Controllers\TouristController::class, 'tourists'])->name('tourists')->middleware('auth');
Route::get('/arrived-tourists', [App\Http\Controllers\TouristController::class, 'arrived'])->name('arrived-tourists')->middleware('auth');
Route::post('/tourists/add', [App\Http\Controllers\TouristController::class, 'add'])->name('add.tourists')->middleware('auth');

Route::get('/get-tourist-data/{id}', [App\Http\Controllers\TouristController::class, 'getData'])->middleware('auth');
Route::post('/tourists/checkout', [App\Http\Controllers\TouristController::class, 'checkout'])->name('checkout.tourists')->middleware('auth');

// Events
Route::get('/events', [App\Http\Controllers\EventController::class, 'index'])->name('events')->middleware('auth');
Route::post('/events/add', [App\Http\Controllers\EventController::class, 'add'])->name('add.events')->middleware('auth');

Route::get('/hotel/events', [App\Http\Controllers\EventController::class, 'hotel_event_index'])->name('hotel.events')->middleware('auth');
Route::post('/hotel/events/add', [App\Http\Controllers\EventController::class, 'hotel_event_add'])->name('hotel.add.events')->middleware('auth');

// Hotspots
Route::get('/hotspots', [App\Http\Controllers\HotspotController::class, 'index'])->name('hotspots')->middleware('auth');
Route::post('/hotspots/add', [App\Http\Controllers\HotspotController::class, 'add'])->name('add.hotspots')->middleware('auth');

// Officers
Route::get('/officers', [App\Http\Controllers\OfficerController::class, 'index'])->name('officers')->middleware('auth');
Route::post('/officers/add', [App\Http\Controllers\OfficerController::class, 'add'])->name('add.officers')->middleware('auth');

// Reports
Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports')->middleware('auth');
Route::get('/reports/region', [App\Http\Controllers\ReportController::class, 'region'])->name('region')->middleware('auth');
Route::get('/reports/type', [App\Http\Controllers\ReportController::class, 'type'])->name('type')->middleware('auth');
Route::get('/reports/age', [App\Http\Controllers\ReportController::class, 'age'])->name('age')->middleware('auth');
Route::get('/reports/monthly', [App\Http\Controllers\ReportController::class, 'monthly'])->name('monthly')->middleware('auth');
Route::get('/reports/monthly/region', [App\Http\Controllers\ReportController::class, 'monthly_region'])->name('monthly.region')->middleware('auth');
Route::get('/reports/municipality', [App\Http\Controllers\ReportController::class, 'municipality'])->name('municipality.reports')->middleware('auth');


Route::get('/reports/filter', [App\Http\Controllers\ReportController::class, 'filter_reports'])->name('filter.reports')->middleware('auth');
Route::get('/reports/age/filter', [App\Http\Controllers\ReportController::class, 'filter_age'])->name('filter.age')->middleware('auth');
Route::get('/reports/region/filter', [App\Http\Controllers\ReportController::class, 'filter_region'])->name('filter.region')->middleware('auth');
Route::get('/reports/type/filter', [App\Http\Controllers\ReportController::class, 'filter_type'])->name('filter.type')->middleware('auth');
Route::get('/reports/municipality/filter', [App\Http\Controllers\ReportController::class, 'filter_municipality'])->name('filter.municipality')->middleware('auth');

// Owner Reports
Route::get('/owner-reports', [App\Http\Controllers\ReportController::class, 'ownerReport'])->name('owner.reports')->middleware('auth');
Route::get('/owner-reports/region', [App\Http\Controllers\ReportController::class, 'ownerReportRegion'])->name('owner.reports.region')->middleware('auth');
Route::get('/owner-reports/type', [App\Http\Controllers\ReportController::class, 'ownerReportType'])->name('owner.reports.type')->middleware('auth');
Route::get('/owner-reports/age', [App\Http\Controllers\ReportController::class, 'ownerReportAge'])->name('owner.reports.age')->middleware('auth');


Route::get('/owner-reports/filter', [App\Http\Controllers\ReportController::class, 'filter_ownerReport'])->name('filter.owner.reports')->middleware('auth');
Route::get('/owner-reports/region/filter', [App\Http\Controllers\ReportController::class, 'filter_ownerReportRegion'])->name('filter.owner.reports.region')->middleware('auth');
Route::get('/towner-reports/type/filter', [App\Http\Controllers\ReportController::class, 'filter_ownerReportType'])->name('filter.owner.reports.age')->middleware('auth');
Route::get('/owner-reports/age/filter', [App\Http\Controllers\ReportController::class, 'filter_ownerReportAge'])->name('filter.owner.reports.type')->middleware('auth');



