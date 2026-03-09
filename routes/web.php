<?php

use App\Http\Controllers\Tenant\ProductController;
use App\Http\Controllers\Tenant\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('tenant')->group(function() {
    Route::get('profiles', [ProfileController::class, 'index']);
    Route::get('products', [ProductController::class, 'index']);
});
