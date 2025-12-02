<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return "Hello, World!";
});

Route::get('/category', function () {
    return "Hello James";
});

Route::get('/about-us', function () {
    return view('page.about-us');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/category', [CategoryController::class, 'category'])->name('category');



