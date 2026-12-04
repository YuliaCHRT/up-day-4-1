<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/', fn() => redirect('/login'));

Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/apply',     [ApplicationController::class, 'create'])->name('apply.create');
    Route::post('/apply',    [ApplicationController::class, 'store'])->name('apply.store');
    Route::post('/review',   [ReviewController::class, 'store'])->name('review.store');
    Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::patch('/application/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.update.status');
    });
});
