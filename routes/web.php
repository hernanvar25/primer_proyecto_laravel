<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactoController;

// Pagina Principal
Route::get('/', function () {
    return view('principal');
});

// Quienes Somos
Route::get('/quienes-somos', function () {
    return view('quienes-somos');
});

// Comercializacion
Route::get('/comercializacion', function () {
    return view('comercializacion');
});

// Informacion de Contactos
Route::get('/contactos', function () {
    return view('contactos');
});

// Terminos y Usos
Route::get('/terminos', function () {
    return view('terminos');
});

// Catalogo de productos (Todavia Estatico)
Route::get('/catalogo', function () {
    return view('catalogo');
});

// Consultas (Formulario) 
Route::get('/consultas', function () {
    return view('consultas');
});

// formulario de consultas vía POST
Route::post('/consultas', [ContactoController::class, 'procesar']);