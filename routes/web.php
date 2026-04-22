<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil');
});

Route::get('/nosperspectives', function () {
    return view('perspectives');
});

Route::get('/apropos', function () {
    return view('apropos');
});

Route::get('/nosactions', function () {
    return view('action');
});

Route::get('/noussoutenir', function () {
    return view('soutenir');
});

