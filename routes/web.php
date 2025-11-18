<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminPostController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/blog', [PostController::class, 'index'])->name('blog');
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/categories', [PostController::class, 'categories'])->name('categories.index');
Route::get('/categories/{slug}', [PostController::class, 'categoryPosts'])->name('categories.show');

// About Page
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Contact Page
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');













use App\Http\Controllers\AuthController;

// Admin Login Routes
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');

// Protected admin dashboard
Route::get('/admin/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
Route::get('/admin/posts', [AuthController::class, 'posts']);
Route::get('/admin/categories', [AuthController::class, 'categories']);
// In routes/web.php
Route::prefix('admin')->group(function () {
    // Categories CRUD routes
    // Route::get('/categories', [CategoryController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});
// Posts CRUD routes
Route::prefix('admin')->group(function () {
    // Route::get('/posts', [PostController::class, 'posts'])->name('posts.index');
    Route::get('/posts/data', [AdminPostController::class, 'getPostsData'])->name('posts.data');
    Route::post('/posts', [AdminPostController::class, 'store'])->name('posts.store');
    Route::put('/posts/{id}', [AdminPostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{id}', [AdminPostController::class, 'destroy'])->name('posts.destroy');
});