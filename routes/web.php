<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\TareaController;

Route::get('/', function ()
{
    return redirect('/proyectos');
});

Route::get('/proyectos', [ProyectoController::class, 'index']);

Route::get('/proyectos/{id}', [ProyectoController::class, 'show']);

Route::get('/tareas', [TareaController::class, 'index']);

Route::get('/tareas/{id}', [TareaController::class, 'show']);

