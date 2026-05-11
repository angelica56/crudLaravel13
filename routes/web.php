<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\productos;

Route::get('/', [productos::class,"index"])->name("producto.index");
Route::get('/create', [productos::class,"create"])->name("producto.create");
Route::post('/store', [productos::class,"store"])->name("producto.store");



