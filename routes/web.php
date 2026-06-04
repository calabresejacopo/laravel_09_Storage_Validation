<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/products/create', [PublicController::class, 'create'])->name('products.create'); 

Route::get('/products/index', [PublicController::class, 'index'])->name('products.index');