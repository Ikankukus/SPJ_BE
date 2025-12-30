<?php

use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SDLUserController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ListPesananController;
use App\Http\Controllers\ProfilDesaController;
use App\Http\Controllers\AuthController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'
], function ($router) {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api')->name('logout');
    Route::post('/refresh', [AuthController::class, 'refresh'])->middleware('auth:api')->name('refresh');
    Route::post('/me', [AuthController::class, 'me'])->middleware('auth:api')->name('me');
});

Route::group(
    [
        'middleware' => 'auth:api',

    ],
    function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('auth:api');

        Route::get('/suppliers', [SupplierController::class, 'index']);
        Route::get('/suppliers/{id}', [SupplierController::class, 'show']);
        Route::post('/suppliers', [SupplierController::class, 'store']);
        Route::put('/suppliers/{id}', [SupplierController::class, 'update']);
        Route::delete('/suppliers/{id}', [SupplierController::class, 'destroy']);

        Route::get('/proyeks', [ProyekController::class, 'index']);
        Route::get('/proyeks/{id}', [ProyekController::class, 'show']);
        Route::post('/proyeks', [ProyekController::class, 'store']);
        Route::put('/proyeks/{id}', [ProyekController::class, 'update']);
        Route::delete('/proyeks/{id}', [ProyekController::class, 'destroy']);

        Route::get('/materials', [MaterialController::class, 'index']);
        Route::get('/materials/{id}', [MaterialController::class, 'show']);
        Route::post('/materials', [MaterialController::class, 'store']);
        Route::put('/materials/{id}', [MaterialController::class, 'update']);
        Route::delete('/materials/{id}', [MaterialController::class, 'destroy']);

        Route::get('/pesanans', [PesananController::class, 'index']);
        Route::get('/pesanans/{id}', [PesananController::class, 'show']);
        Route::post('/pesanans', [PesananController::class, 'store']);
        Route::put('/pesanans/{id}', [PesananController::class, 'update']);
        Route::delete('/pesanans/{id}', [PesananController::class, 'destroy']);

        Route::get('/list_pesanans', [ListPesananController::class, 'index']);
        Route::get('/list_pesanans/{id}', [ListPesananController::class, 'show']);
        Route::post('/list_pesanans', [ListPesananController::class, 'store']);
        Route::put('/list_pesanans/{id}', [ListPesananController::class, 'update']);
        Route::delete('/list_pesanans/{id}', [ListPesananController::class, 'destroy']);

        Route::get('/profil_desa', [ProfilDesaController::class, 'index']);
        Route::get('/profil_desa/{id}', [ProfilDesaController::class, 'show']);
        Route::post('/profil_desa', [ProfilDesaController::class, 'store']);
        Route::put('/profil_desa/{id}', [ProfilDesaController::class, 'update']);
        Route::delete('/profil_desa/{id}', [ProfilDesaController::class, 'destroy']);

//        Route::get('/sdl_users', [SDLUserController::class, 'index']);
//
//        Route::get('/sdl_users/{id}', [SDLUserController::class, 'show']);
//
//        Route::post('/sdl_users', [SDLUserController::class, 'store']);
//
//        Route::put('/sdl_users/{id}', [SDLUserController::class, 'update']);
//
//        Route::delete('/sdl_users/{id}', [SDLUserController::class, 'destroy']);
//
//        Route::get('/admin', [AdminController::class, 'index']);
//
//        Route::get('/admin/{id}', [AdminController::class, 'show']);
//
//        Route::get('/admin/profile/get', [AdminController::class, 'profile']);
//
//        Route::post('/admin', [AdminController::class, 'store']);
//
//        Route::put('/admin/{id}', [AdminController::class, 'update']);
//
//        Route::delete('/admin/{id}', [AdminController::class, 'destroy']);
//
//        Route::get('/history_today', [HistoryController::class, 'todayHistoryCount']);
//
//        Route::get('/graph', [HistoryController::class, 'graphData']);
    }
);

//Route::get('/history', [HistoryController::class, 'index']);
//
//Route::post('/history', [HistoryController::class, 'store']);
//
//Route::post('/history/update', [HistoryController::class, 'update']);
