<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PreguntaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/preguntas', [PreguntaController::class, 'index'])
    ->name('preguntas.index');

Route::get('/preguntas/crear', [PreguntaController::class, 'create'])
    ->name('preguntas.create');

Route::post('/preguntas', [PreguntaController::class, 'store'])
    ->name('preguntas.store');