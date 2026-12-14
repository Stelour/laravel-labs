<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\KonkursController;
use App\Http\Controllers\KriteriyController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return redirect('/kriteriy');
});

Route::get('/hello', function () {
    return view('hello', ['title' => 'Hello!']);
});

Route::get('/konkurs', [KonkursController::class, 'index']);
Route::get('/konkurs/{id}', [KonkursController::class, 'show']);

Route::get('/kriteriy', [KriteriyController::class, 'index']);

Route::get('/kriteriy/create', [KriteriyController::class, 'create'])->middleware('auth');
Route::post('/kriteriy', [KriteriyController::class, 'store'])->middleware('auth');
Route::get('/kriteriy/edit/{id}', [KriteriyController::class, 'edit'])->middleware('auth');
Route::post('/kriteriy/update/{id}', [KriteriyController::class, 'update'])->middleware('auth');
Route::get('/kriteriy/destroy/{id}', [KriteriyController::class, 'destroy'])->middleware('auth');

Route::get('/kriteriy/{id}', [KriteriyController::class, 'show']);

Route::get('/persona/{id}', [PersonaController::class, 'show']);

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::get('/logout', [LoginController::class, 'logout']);
Route::post('/auth', [LoginController::class, 'authenticate']);

Route::get('/error', function () {
    return view('error_page', ['message' => session('message')]);
});