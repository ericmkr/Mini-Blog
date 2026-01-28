<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

/**
 * ROUTES DU BLOG - Définition de toutes les URLs et leurs actions
 * Les routes relient les URLs aux méthodes du contrôleur
 */

// Route GET / - Affiche la liste de tous les articles (Page d'accueil)
Route::get('/', [PostController::class, 'index'])->name('posts.index');

// Route GET /posts/create - Affiche le formulaire pour créer un nouvel article
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');

// Route POST /posts - Enregistre un nouvel article en base de données
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

// Route GET /posts/{post} - Affiche un article spécifique (paramètre dynamique)
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

// Route GET /posts/{post}/edit - Affiche le formulaire d'édition d'un article
Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');

// Route PUT /posts/{post} - Met à jour un article existant en base de données
Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');

// Route DELETE /posts/{post} - Supprime un article de la base de données
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

// Route protégée - Tableau de bord (nécessite d'être connecté et vérifié)
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Charger les routes d'authentification et profil
require __DIR__.'/settings.php';
