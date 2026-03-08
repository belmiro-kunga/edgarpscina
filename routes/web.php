<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/loja', function () {
    return view('loja');
});

Route::get('/sobre', function () {
    return view('sobre');
});

Route::get('/galeria', function () {
    return view('galeria');
});

Route::get('/servicos', function () {
    return view('index'); // Redirecionando temporariamente para seções na home
});
