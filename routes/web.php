<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index']);
Route::get('/users', [UserController::class, 'index']);

Route::get('/admin', [PostController::class, 'create'])->name('admin.posts.create');
Route::post('/admin', [PostController::class, 'store'])->name('admin.posts.store');

Route::resource('posts', PostController::class);



