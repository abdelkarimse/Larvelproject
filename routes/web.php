<?php

use App\Http\Controllers\LoanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BookController;

Route::view('/', 'Accueil.index')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login/keycloak', [LoginController::class, 'redirectToKeycloak'])->name('login.keycloak');
    Route::get('login/keycloak/callback', [LoginController::class, 'handleKeycloakCallback']);
});

Route::middleware('auth')->group(function () {
    Route::match(['get', 'post'], 'logout', [LoginController::class, 'logout'])->name('logout');

    Route::redirect('/dashboard', '/dashboard/books');

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::resource('books', BookController::class);
        Route::resource('users', UserController::class);
        Route::resource('loans', LoanController::class)->only(['index', 'create', 'store']);
        Route::put('/loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');

    });

});
