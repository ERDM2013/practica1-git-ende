<?php
 
use Illuminate\Support\Facades\Route;
 
// Página principal: ahora muestra NUESTRA vista
Route::get('/', function () {
    return view('inicio');
});
 
// Conservamos la bienvenida original en otra URL
Route::get('/laravel', function () {
    return view('welcome');
});
