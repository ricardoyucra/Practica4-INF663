<?php

use App\Http\Controllers\CursoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Bienvenidos al laboratorio de Laravel';
});

Route::get('/cursos', [CursoController::class, 'index']);
Route::get('/crear-curso', [CursoController::class, 'crear']);
