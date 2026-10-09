<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/nosotros', function () {
    return view('nosotros');
});

Route::get('/especialidades', function () {
    return view('especialidades');
});

Route::get('/equipo', function () {
    return view('equipo');
});

Route::get('/locaciones', function () {
    return view('locaciones');
});

Route::get('/recursos', function () {
    return view('recursos');
});

Route::get('/blog', function () {
    return view('blog');
});

Route::get('/contacto', function () {
    return view('contacto');
});

Route::get('/faqs', function () {
    return view('faqs');
});

Route::get('/politicas', function () {
    return view('politicas');
});