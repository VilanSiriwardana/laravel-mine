<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;

Route::get('/', [PostController::class, 'index'])->name('home');

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

// Post Routes
Route::middleware('auth')->group(function () {
    Route::post('/create-post', [PostController::class, 'store']);
    Route::get('/edit-post/{post}', [PostController::class, 'edit']);
    Route::put('/edit-post/{post}', [PostController::class, 'update']);
    Route::delete('/delete-post/{post}', [PostController::class, 'destroy']);
});