<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;


## ==============================
## ROUTE VISITOR
## ==============================

Route::get('/', function () {
    return view('welcome');
})->name("accueil");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('home');
})->name("home");



Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');