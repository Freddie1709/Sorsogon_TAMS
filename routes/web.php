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
    return view('auth.login');
})->name('portal');

Route::get('/dashboard', function () {
    return view('portal.admin.dashboard');
})->name('dashboard');

Route::get('/establishments', function () {
    return view('portal.admin.establishments.index');
})->name('establishments');

Route::get('/tourists', function () {
    return view('portal.admin.tourists.index');
})->name('tourists');

Route::get('/my-hotel', function () {
    return view('portal.owner.hotel.index');
})->name('my-hotel');

Route::get('/arrived-tourists', function () {
    return view('portal.owner.tourist.index');
})->name('arrived-tourists');

