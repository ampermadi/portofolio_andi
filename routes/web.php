<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortofolioController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [PortofolioController::class, 'index'])->name('portofolio.home');
