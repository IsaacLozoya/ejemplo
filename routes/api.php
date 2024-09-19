<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/estudiantes', function(){
    return 'Obtener todos los estudiantes';
});

Route::post('/estudiantes', function(){
    return 'Crear un estudiante';
});

Route::get('/estudiantes/{id}', function($id){
    return 'Obtener un estudiante por id';
});

Route::put('/estudiantes/{id}', function($id){
    return 'Actualizar un estudiante por id';
});

Route::delete('/estudiantes/{id}', function($id){
    return 'Eliminar un estudiante por id';
});

