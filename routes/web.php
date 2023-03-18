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

Route::get('/', function () {
    return view('landing');
});

Auth::routes();

Route::get('/portal', function () {

    if(Auth::check()) {
        return redirect()->route('overview');
    } else {
        return view('auth.login');
    }
    
})->name('portal');

// Dashboard
Route::get('/overview', [App\Http\Controllers\DashboardController::class, 'dashboard'])->name('overview')->middleware('auth');

// Establishments
Route::get('/establishments', [App\Http\Controllers\EstablishmentController::class, 'establishments'])->name('establishments')->middleware('auth');
Route::get('/establishments/get-tourists/{id}', [App\Http\Controllers\EstablishmentController::class, 'getTourists'])->name('establishments.getTourists')->middleware('auth');
Route::get('/my-hotel', [App\Http\Controllers\EstablishmentController::class, 'myHotel'])->name('my-hotel')->middleware('auth');
Route::post('/my-hotel/add', [App\Http\Controllers\EstablishmentController::class, 'add'])->name('add.my-hotel')->middleware('auth');

// Tourist
Route::get('/tourists', [App\Http\Controllers\TouristController::class, 'tourists'])->name('tourists')->middleware('auth');
Route::get('/arrived-tourists', [App\Http\Controllers\TouristController::class, 'arrived'])->name('arrived-tourists')->middleware('auth');
Route::post('/tourists/add', [App\Http\Controllers\TouristController::class, 'add'])->name('add.tourists')->middleware('auth');

// Events
Route::get('/events', [App\Http\Controllers\EventController::class, 'index'])->name('events')->middleware('auth');
Route::post('/events/add', [App\Http\Controllers\EventController::class, 'add'])->name('add.events')->middleware('auth');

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
Route::get('/reports/monthly', [App\Http\Controllers\ReportController::class, 'monthly'])->name('monthly')->middleware('auth');
Route::get('/reports/monthly/region', [App\Http\Controllers\ReportController::class, 'monthly_region'])->name('monthly.region')->middleware('auth');

Route::get('/reports/filter', [App\Http\Controllers\ReportController::class, 'filter_reports'])->name('filter.reports')->middleware('auth');
Route::get('/reports/region/filter', [App\Http\Controllers\ReportController::class, 'filter_region'])->name('filter.region')->middleware('auth');
Route::get('/reports/type/filter', [App\Http\Controllers\ReportController::class, 'filter_type'])->name('filter.type')->middleware('auth');

