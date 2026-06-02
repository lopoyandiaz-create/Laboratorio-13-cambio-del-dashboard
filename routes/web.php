<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\FotoController;

Auth::routes();

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/usuario/actualizar', [UsuarioController::class, 'getActualizar'])->middleware('auth');
Route::post('/usuario/actualizar', [UsuarioController::class, 'postActualizar'])->middleware('auth');

Route::get('/album', [AlbumController::class, 'index'])->middleware('auth');

Route::get('/album/fotos', [FotoController::class, 'index'])->middleware('auth');