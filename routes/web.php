<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Loads the HTML page
Route::get('/posts', [PostController::class, 'index']);

// Returns JSON for fetchPosts() AJAX call
Route::get('/posts/all', [PostController::class, 'getPosts']);

// CRUD routes
Route::post('/posts',        [PostController::class, 'store']);
Route::put('/posts/{id}',    [PostController::class, 'update']);
Route::delete('/posts/{id}', [PostController::class, 'destroy']);
