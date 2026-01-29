<?php

use App\Http\Controllers\TripApiController;
use App\Http\Controllers\TripController;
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

Route::resource('trips', TripController::class);
Route::get('/drivers/{id}/trips', [TripController::class, 'tripsByDriver']);
