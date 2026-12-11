<?php

use App\Http\Controllers\AgentAiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CabinetsController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RdvController;
use App\Http\Controllers\TypeUserController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('/about', 'about')->name('about');
Route::view('/pricing', 'pricing')->name('pricing');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.send');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('agent_ais', AgentAiController::class)
        ->parameters(['agent_ais' => 'agentAi']);

    Route::resource('cabinets', CabinetsController::class);
    Route::resource('type_users', TypeUserController::class)
        ->parameters(['type_users' => 'typeUser']);

    Route::resource('users', UserController::class);
});

Route::middleware(['auth', 'role:admin,assistante'])->group(function () {
    Route::resource('clients', ClientController::class);
    Route::resource('rdvs', RdvController::class);
});
