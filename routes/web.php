<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrijavaController;

Route::get('/', function () {
    return view('prijava');
})->name('prijava');

Route::post('/prijava', [PrijavaController::class, 'store'])
    ->name('prijava.submit');