<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('etudiants.index');
});

Route::resource('filieres', App\Http\Controllers\FiliereController::class)->except(['show','edit','update']);
Route::resource('etudiants', App\Http\Controllers\EtudiantController::class)->except(['show','edit','update']);
