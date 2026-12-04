<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - MentalHealth & Care Portal
|--------------------------------------------------------------------------
*/

// 1. Inicio
Route::get('/', function () {
    return view('index');
})->name('inicio');

// 2. Servicios y Áreas de Atención
Route::get('/servicios', function () {
    return view('servicios');
})->name('servicios');

Route::get('/especialidades', function () {
    return view('servicios');
});

// 3. Directorio de Especialistas (Terapeutas / Médicos)
Route::get('/terapeutas', function () {
    return view('terapeutas');
})->name('terapeutas');

Route::get('/equipo', function () {
    return view('terapeutas');
});

// 4. Redirecciones de citas/agendar hacia Contacto
Route::get('/citas', function () {
    return redirect('/contacto');
});

Route::get('/agendar', function () {
    return redirect('/contacto');
});

// 5. Guía del Paciente (Primera Sesión y Horarios)
Route::get('/guia-paciente', function () {
    return view('guia-paciente');
})->name('guia.paciente');

Route::get('/primer-paso', function () {
    return redirect('/guia-paciente');
});

Route::get('/nosotros', function () {
    return view('nosotros');
})->name('nosotros');

// 6. Recursos, Ejercicios de Calma y Artículos
Route::get('/recursos', function () {
    return view('recursos');
})->name('recursos');

Route::get('/blog', function () {
    return view('recursos');
});

// 7. Preguntas Frecuentes (FAQ)
Route::get('/preguntas', function () {
    return view('preguntas');
})->name('preguntas');

Route::get('/faqs', function () {
    return view('preguntas');
});

// 8. Contacto, Sedes y Línea de Apoyo
Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');

Route::get('/locaciones', function () {
    return redirect('/contacto');
});

// 9. Políticas de Privacidad y Marco Ético
Route::get('/politicas', function () {
    return view('politicas');
})->name('politicas');

// 10. Términos y Condiciones de Servicio
Route::get('/terminos', function () {
    return view('terminos');
})->name('terminos');

Route::view('/bootstrap', 'bootstrap');