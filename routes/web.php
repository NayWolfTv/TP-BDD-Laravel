<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PingPongControleur;
use App\Http\Controllers\TestFlashController;
use App\Http\Controllers\ContactController;

// Routes Accueil
Route::get('/', function () {
    return view('welcome', ['titre' => 'Mon premier exemple.']);
});
//Routes Ping Pong
Route::get('/ping', [PingPongControleur::class, 'ping']);
Route::get('/pong', [PingPongControleur::class, 'pong']);

//Routes Test Flash
Route::get('/flash', [TestFlashController::class, 'main']);
Route::post('/traitement', [TestFlashController::class, 'traitement']);

// Routes Contact
Route::get('/contact', [ContactController::class, 'main']);
Route::post('/contact', [ContactController::class, 'ValidationFormulaire']);