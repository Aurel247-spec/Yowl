<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController; 
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\CommentController;

// Route de test
Route::get('/git-branch', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Routes pour les utilisateurs

// Inscription d'un utilisateur
// API : POST http://127.0.0.1:8000/api/utilisateurs
Route::post('/utilisateurs', [
    UserController::class, 'inscriptionUtilisateur'
])->name('utilisateurs.inscription');

// Suppression d'un utilisateur
// API : DELETE http://127.0.0.1:8000/api/utilisateurs/{id}
Route::delete('/utilisateurs/{id}', [
    UserController::class, 'supprimerCompteUtilisateur'
])->name('utilisateurs.suppression');

// Modification 
Route::put('/utilisateurs/{id}',
[UserController::class, 'modifierNomPrenomUtilisateur'])->name('utilisateurs.modification');


// Lecture de la liste des utilisateurs
// API : GET http://127.0.0.1:8000/api/utilisateurs
Route::get('/utilisateurs', [
    UserController::class, 'listeUtilisateurs'
])->name('utilisateurs.liste');




//API/ http://127.0.0.1:8000/api/utilisateurs/ID/photo-profile
Route::put('/utilisateurs/{id}/photo-profile', [UserController::class, 'mettreAJourPhotoProfile']);



// Routes CRUD Posts

// get posts
// API: http://127.0.0.1:8000/api/posts
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

// Créer un nouveau post
// API: http://127.0.0.1:8000/api/posts
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

// Récupérer un post spécifique
// API: http://127.0.0.1:8000/api/posts/{id}
Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');

// Mettre à jour un post
// API: http://127.0.0.1:8000/api/posts/{id}
Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update');

// Supprimer un post
// API: http://127.0.0.1:8000/api/posts/{id}
Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');


// Comment Routes

// Get all comments
// API: http://127.0.0.1:8000/api/comments
Route::get('/comments', [CommentController::class, 'index'])->name('comments.index');

// Create a new comment
// API: http://127.0.0.1:8000/api/comments
Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');

// Get a specific comment
// API: http://127.0.0.1:8000/api/comments/{id}
Route::get('/comments/{id}', [CommentController::class, 'show'])->name('comments.show');

// Update a comment
// API: http://127.0.0.1:8000/api/comments/{id}
Route::put('/comments/{id}', [CommentController::class, 'update'])->name('comments.update');

// Delete a comment
// API: http://127.0.0.1:8000/api/comments/{id}
Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');

// Debug route
Route::get('/git branch', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


