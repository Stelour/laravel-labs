<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\KonkursController;
use App\Http\Controllers\KriteriyController;
use App\Http\Controllers\PersonaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return view('hello', ['title' => 'Hello!']);
});

Route::get('/konkurs', [KonkursController::class, 'index']);
Route::get('/konkurs/{id}', [KonkursController::class, 'show']);

Route::get('/kriteriy', [KriteriyController::class, 'index']);

Route::get('/kriteriy/create', [KriteriyController::class, 'create']);
Route::post('/kriteriy', [KriteriyController::class, 'store']);
Route::get('/kriteriy/edit/{id}', [KriteriyController::class, 'edit']);
Route::post('/kriteriy/update/{id}', [KriteriyController::class, 'update']);
Route::get('/kriteriy/destroy/{id}', [KriteriyController::class, 'destroy']);

Route::get('/kriteriy/{id}', [KriteriyController::class, 'show']);

Route::get('/persona/{id}', [PersonaController::class, 'show']);