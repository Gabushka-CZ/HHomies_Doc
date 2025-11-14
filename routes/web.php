<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// veřejná úvodní stránka
Route::get('/', function () {
    return view('welcome');
})->name('home');

// registrace
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// chráněné stránky – jen pro přihlášené
Route::middleware('auth')->group(function () {
    Route::get('/dokumenty-vydaje', function () {
        return view('dokumenty-vydaje');
    })->name('dokumenty.vydaje');

    Route::get('/domacnost-rodina', function () {
        return view('domacnost-rodina');
    })->name('domacnost.rodina');

    Route::get('/deti-aktivity', function () {
        return view('deti-aktivity');
    })->name('deti.aktivity');
});

