<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\ProfesorController;

Route::get('/', 'App\Http\Controllers\AlumnoController@vista_alumnos');


//MODULO DE ALUMNOS
//ALUMNOS
Route::get('vista_alumnos', 'App\Http\Controllers\AlumnoController@vista_alumnos'); //vista general de alumnos

Route::get('vista_actualizar_alumno/{alumno}', 'App\Http\Controllers\AlumnoController@vista_actualizar_alumno'); //vista actualizar un Alumno
Route::post('actualizar_alumno', 'App\Http\Controllers\AlumnoController@actualizar_alumno'); //editar Alumnos
Route::post('nuevo_alumno', 'App\Http\Controllers\AlumnoController@nuevo_alumno'); //registrar un Alumno
Route::post('eliminar_alumno/{alumno}', 'App\Http\Controllers\AlumnoController@eliminar_alumno'); //eliminar Alumnos

Route::get('vista_materias_alumno/{alumno}','App\Http\Controllers\AlumnoController@vista_materias_alumno');
Route::post('actualizar_alumno_materia','App\Http\Controllers\AlumnoController@actualizar_alumno_materia');

//MODULO DE MATERIAS
//MATERIAS
Route::get('vista_materias', 'App\Http\Controllers\MateriaController@vista_materias'); //vista general de materias

Route::get('vista_actualizar_materia/{materia}', 'App\Http\Controllers\MateriaController@vista_actualizar_materia'); //vista actualizar una materia
Route::post('actualizar_materia', 'App\Http\Controllers\MateriaController@actualizar_materia'); //editar materia
Route::post('nueva_materia', 'App\Http\Controllers\MateriaController@nueva_materia'); //registrar una materia
Route::post('eliminar_materia/{materia}', 'App\Http\Controllers\MateriaController@eliminar_materia'); //eliminar materia

//MODULO DE PROFESORES
//PROFESORES
Route::get('vista_profesores', 'App\Http\Controllers\ProfesorController@vista_profesores'); //vista general de profesores

Route::get('vista_actualizar_profesor/{profesor}', 'App\Http\Controllers\ProfesorController@vista_actualizar_profesor'); //vista actualizar un Profesor
Route::post('actualizar_profesor', 'App\Http\Controllers\ProfesorController@actualizar_profesor'); //editar Profesor
Route::post('nuevo_profesor', 'App\Http\Controllers\ProfesorController@nuevo_profesor'); //registrar un Profesor
Route::post('eliminar_profesor/{profesor}', 'App\Http\Controllers\ProfesorController@eliminar_profesor'); //elimiar profesor

Route::get('vista_materias_profesor/{profesor}','App\Http\Controllers\ProfesorController@vista_materias_profesor');
Route::post('actualizar_profesor_materia','App\Http\Controllers\ProfesorController@actualizar_profesor_materia');