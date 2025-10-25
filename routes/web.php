<?php

use Illuminate\Support\Facades\Route;

// La ruta obtiene la direccion que en este caso es / y ejecuta la funcion de devolver la vista welcome.
Route::get('/', function () {
    return view('welcome');
});


Route::get('/about', function () {
    return view('about');
});
