<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\SumaController;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/lola', function () {
    return view('lola');
});

Route::get('/inicio', function () {
    return view('inicio');
});

// Route::get('/suma', function () {
//     return view('suma');
// });

Route::get('/suma', [SumaController::class, 'index']);//llama al controlador SumaController y ejecuta el metodo index

Route::post('/suma', [SumaController::class, 'sumar']);//llama al controlador SumaController y ejecuta el metodo sumar

Route::get('/productos', [ProductoController::class, 'index']);



