<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
Route::resource('libros', LibroController::class);

Route::get('/', function () {
    return view('welcome');
});
