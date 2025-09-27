<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\FacultadController;
use App\Http\Controllers\PDFController;

Route::get('/estudiantes/pdf', [PDFController::class, 'export'])->name('estudiantes.pdf');

Route::get('/estudiantes', [EstudianteController::class, 'index'])->name('estudiantes.index');
Route::get('/solicitud', [EstudianteController::class, 'create']);
Route::post('/solicitud', [EstudianteController::class, 'store'])->name('estudiantes.store');

Route::get('/facultades/crear', [FacultadController::class, 'create'])->name('facultades.create');
Route::post('/facultades', [FacultadController::class, 'store'])->name('facultades.store');

Route::get('/', function () {
    return view('welcome');
});