<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/musica', function () { 
    return view('lista-canzoni', ['canzioni' => Canzone::all()]);
});