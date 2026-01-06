<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaisController;
use App\Models\Pais;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/paises',[PaisController::class,"mostrar"]);
Route::get('/paises2',[PaisController::class,"mostrar2"]);
Route::get('/paises3',[PaisController::class,"mostrar3"]);