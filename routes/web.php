<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;



// ========================================
// ROUTES VISITEURS
// ========================================

//définition de la page d’accueil et envoie une liste d’articles publiés
Route::get('/', function ()  {
    $articles = Article::where('en_ligne', true)
        ->orderByDesc('created_at')
        ->take(6)
        ->get();

    return view('welcome', [
        'articles' => $articles,
    ]);
})->name('accueil');

//Idem mais pour l'url /home
Route::get('/home', function () {
    $articles = Article::where('en_ligne', true)
        ->orderByDesc('created_at')
        ->take(6)
        ->get();

    return view('home', [
        'articles' => $articles,
    ]);
})->name('home');

// route qui permet d'afficher la page de détail d’un article
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->name('articles.show');

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");



