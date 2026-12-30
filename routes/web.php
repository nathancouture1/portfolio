<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/', [MainController::class, 'index'])->name("index");

Route::get('/mentions', [MainController::class, 'mentions'])->name("mentions");
