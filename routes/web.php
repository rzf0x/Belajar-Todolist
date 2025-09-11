<?php

use App\DashboardPage;
use App\Feautures\TodoCategoriesController;
use App\Feautures\TodolistController as FeauturesTodolistController;
use App\Feautures\ProfileController;
use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Register;
use App\Http\Controllers\TodolistController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/todolist', [TodolistController::class, 'index']);


Route::prefix('auth')->group(function () {
    Route::get('/login', [Login::class, 'index'])->name('login');
    Route::post('/login', [Login::class, 'login'])->name('auth.login.action');
    Route::get('/register', [Register::class, 'index'])->name('auth.register');
    Route::post('/register', [Register::class, 'register']);
    // Route::get('/logout', [AuthController::class, 'logout']);
});

Route::prefix('app')->middleware('auth')->group(function () {
    Route::get('/', [DashboardPage::class, 'index'])->name('app.dashboard');
    Route::get('/todolist', [FeauturesTodolistController::class, 'index'])->name('app.todolist');
    Route::get('/todolist-category', [TodoCategoriesController::class, 'index']);
    Route::get('/profile', [ProfileController::class, 'index']);
});
