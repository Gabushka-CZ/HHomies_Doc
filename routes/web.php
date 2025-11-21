<?php

use Illuminate\Support\Facades\Route;   //nastavení zapnutí laravelu
use App\Http\Controllers\AccountController;

// odkaz na úvodní stránka, použití funkce, kde říkáš, na jakém bladu to má najít a jak to má nazvat za lomítkem 'alias'
Route::get( '/', function () {return view('welcome');})->name('home');

// registrace, zobrazí se formulář pro registraci - přes accountcontroller použití metoda showRegister)
Route::get('/register', [AccountController::class, 'showRegister'])->name('register');
Route::post('/register', [AccountController::class, 'register'])->name('create.user');

// login, ukážu login formulář a přihlásím se
Route::get('/login', [AccountController::class, 'showLogin'])->name('login');
Route::post('/login', [AccountController::class, 'login']);

// logout - dohlásí uživatele
Route::post('/logout', [AccountController::class, 'logout'])->name('logout');

// chráněné stránky – jen pro přihlášené
Route::middleware('auth')->group(function ()

    {Route::get('/dokumenty-vydaje', function () {return view('dokumenty-vydaje');})->name('dokumenty.vydaje');

    Route::get('/domacnost-rodina', function () {return view('domacnost-rodina');
    })->name('domacnost.rodina');

    Route::get('/deti-aktivity', function () {return view('deti-aktivity');
    })->name('deti.aktivity');
});

