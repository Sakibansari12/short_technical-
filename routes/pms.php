<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PMS as PMS;
use App\Http\Controllers\RazorpayController;

use App\Services\RentalsUnitedService;




        



Route::prefix('pms')->group(function () {
    Route::get('/login', [PMS\Auth\LoginController::class, 'showLoginForm'])->name('pms.form');
    Route::post('/login', [PMS\Auth\LoginController::class, 'login'])->name('pms.login');

    Route::get('/forgot/password', [PMS\Auth\LoginController::class, 'forgotPassword'])->name('password.request');
    Route::post('/forgot-password', [PMS\Auth\LoginController::class, 'sendResetLink'])->name('pms.forgot.password.send');
    Route::get('/password/reset/{token}', [PMS\Auth\LoginController::class, 'showResetForm']);
    Route::post('/reset-password', [PMS\Auth\LoginController::class, 'resetPassword'])->name('password.update');



    Route::middleware(['auth:admin', \App\Http\Middleware\SessionTimeout::class])->group(function () {

        Route::get('/dashboard', [PMS\DashboardController::class, 'dashboard'])->name('pms.dashboard');

       

        Route::get('user/list', [PMS\User\UserController::class, 'index'])->name('pms.user.list');
        Route::get('user/form/{id?}', [PMS\User\UserController::class, 'form'])->name('pms.user.form');
        Route::post('user/save', [PMS\User\UserController::class, 'save'])->name('pms.user.save');
        Route::put('user/toggle-status/{id}', [PMS\User\UserController::class, 'toggleStatus'])->name('pms.user.toggle-status');
        Route::delete('user/delete/{id}', [PMS\User\UserController::class, 'delete'])->name('pms.user.delete');
        Route::post('user/multidelete', [PMS\User\UserController::class, 'multiDelete'])->name('pms.user.multidelete');


        Route::get('room/list', [PMS\Room\RoomController::class, 'index'])->name('pms.room.list');
        Route::get('room/form/{id?}', [PMS\Room\RoomController::class, 'form'])->name('pms.room.form');
        Route::post('room/save', [PMS\Room\RoomController::class, 'save'])->name('pms.room.save');
        Route::put('room/toggle-status/{id}', [PMS\Room\RoomController::class, 'toggleStatus'])->name('pms.room.toggle-status');
        Route::delete('room/delete/{id}', [PMS\Room\RoomController::class, 'delete'])->name('pms.room.delete');
        Route::post('room/multidelete', [PMS\Room\RoomController::class, 'multiDelete'])->name('pms.room.multidelete');


        Route::get('/logout', [PMS\Auth\LoginController::class, 'logout'])->name('pms.logout');

        Route::get('/404', function () {
            return view('pms.layouts.404');
        })->name('pms.404');
    });
});
