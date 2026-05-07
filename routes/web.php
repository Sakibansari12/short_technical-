<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PMS as PMS;


Route::get('/', function () {
    return view('welcome');
});


Route::post('/room/control', [PMS\Room\RoomController::class, 'videoControl']);
Route::get('/room/watch/{code}', [PMS\Room\RoomController::class, 'watchRoom']);



Route::get('/config/clear', function () {
    Artisan::call("config:clear");
    Artisan::call("cache:clear");
    Artisan::call("route:clear");
    dd('Config cleared successfully.');
});